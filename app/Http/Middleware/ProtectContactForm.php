<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ProtectContactForm
{
    private const MIN_FILL_SECONDS = 2;
    private const MAX_TOKEN_AGE_SECONDS = 86400;

    private const DISPOSABLE_DOMAINS = [
        'mailinator.com',
        'tempmail.com',
        'temp-mail.org',
        '10minutemail.com',
        'guerrillamail.com',
        'yopmail.com',
        'trashmail.com',
        'getnada.com',
        'sharklasers.com',
        'mohmal.com',
        'dispostable.com',
        'maildrop.cc',
    ];

    private const BLOCKED_USER_AGENTS = [
        'curl/',
        'python-requests',
        'python-urllib',
        'wget/',
        'postmanruntime',
        'httpie',
        'go-http-client',
        'axios/',
        'node-fetch',
        'scrapy',
        'libwww-perl',
        'insomnia/',
    ];

    public static function signTimestamp(int $timestamp): string
    {
        return hash_hmac('sha256', 'ldp_contact|' . $timestamp, (string) config('app.key'));
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('POST') || ! ($request->routeIs('public.send.contact') || $request->is('contact/send'))) {
            return $next($request);
        }

        $ip = (string) ($request->ip() ?: 'unknown');

        // 1. Burst limit even on blocked/invalid attempts to stop automated flooding
        $invalidKey = 'contact_invalid_ip:' . sha1($ip);
        if (RateLimiter::tooManyAttempts($invalidKey, 12)) {
            return $this->reject($request, $ip, 'ip_flood_lock', 'Bạn thao tác quá nhanh. Vui lòng thử lại sau ít phút.', 429);
        }

        // 2. Same-host Origin / Referer and non-bot User-Agent verification
        $host = strtolower($request->getHost());
        foreach (['origin', 'referer'] as $header) {
            $value = (string) $request->headers->get($header, '');
            if ($value !== '') {
                $headerHost = strtolower((string) parse_url($value, PHP_URL_HOST));
                if ($headerHost !== '' && $headerHost !== $host) {
                    RateLimiter::hit($invalidKey, 300);

                    return $this->reject($request, $ip, 'foreign_' . $header, 'Yêu cầu gửi từ nguồn không hợp lệ.', 403);
                }
            }
        }

        $ua = strtolower(trim((string) $request->userAgent()));
        if (strlen($ua) < 10 || Str::contains($ua, self::BLOCKED_USER_AGENTS)) {
            RateLimiter::hit($invalidKey, 300);

            return $this->reject($request, $ip, 'blocked_user_agent', 'Trình duyệt không được hỗ trợ gửi biểu mẫu.', 403);
        }

        // 3. Honeypot trap check
        if ($request->filled('website_url')) {
            RateLimiter::hit($invalidKey, 600);

            return $this->reject($request, $ip, 'honeypot_filled', 'Không thể xác thực yêu cầu gửi thông tin.', 422);
        }

        // 4. Signed form-render timestamp check (prevents instant automated POST replay)
        $tsRaw = (string) $request->input('_ldp_ts', '');
        $sigRaw = (string) $request->input('_ldp_sig', '');
        if ($tsRaw === '' || $sigRaw === '' || ! ctype_digit($tsRaw)) {
            RateLimiter::hit($invalidKey, 300);

            return $this->reject($request, $ip, 'missing_form_token', 'Phiên biểu mẫu không hợp lệ, vui lòng tải lại trang và thử lại.', 422);
        }

        $ts = (int) $tsRaw;
        $expectedSig = self::signTimestamp($ts);
        if (! hash_equals($expectedSig, $sigRaw)) {
            RateLimiter::hit($invalidKey, 600);

            return $this->reject($request, $ip, 'invalid_form_sig', 'Mã xác thực biểu mẫu không hợp lệ, vui lòng tải lại trang.', 422);
        }

        $elapsed = time() - $ts;
        if ($elapsed < self::MIN_FILL_SECONDS) {
            RateLimiter::hit($invalidKey, 300);

            return $this->reject($request, $ip, 'too_fast_submit', 'Thao tác quá nhanh, vui lòng kiểm tra lại thông tin và thử lại.', 422);
        }
        if ($elapsed > self::MAX_TOKEN_AGE_SECONDS) {
            return $this->reject($request, $ip, 'expired_form_token', 'Phiên trang đã hết hạn, vui lòng tải lại trang và gửi lại.', 422);
        }

        // 5. Strict consent + phone + anti-link payload checks
        if (! filter_var($request->input('consent'), FILTER_VALIDATE_BOOLEAN)) {
            return $this->reject($request, $ip, 'missing_consent', 'Vui lòng đồng ý nhận tư vấn và chấp thuận Chính sách bảo mật.', 422);
        }

        $rawPhone = (string) $request->input('phone', '');
        $normalizedPhone = preg_replace('/[\s.\-()]+/', '', trim($rawPhone)) ?? '';
        $digitsOnly = preg_replace('/\D+/', '', $normalizedPhone) ?? '';
        $isValidPhone = (bool) preg_match('/^(?:0|\+?84)(?:3|5|7|8|9)[0-9]{8}$/', $normalizedPhone)
            || (bool) preg_match('/^\+[1-9][0-9]{7,14}$/', $normalizedPhone);
        $isDummyPhone = preg_match('/^(\d)\1{7,}$/', $digitsOnly)
            || in_array($digitsOnly, ['0123456789', '1234567890', '0987654321'], true);

        if (! $isValidPhone || $isDummyPhone) {
            return $this->reject($request, $ip, 'invalid_phone', 'Vui lòng nhập Số điện thoại di động hợp lệ.', 422);
        }

        $name = trim((string) $request->input('name', ''));
        $content = trim((string) $request->input('content', ''));
        $email = strtolower(trim((string) $request->input('email', '')));

        if ($name === '' || strip_tags($name) !== $name) {
            return $this->reject($request, $ip, 'invalid_name_html', 'Họ và tên không hợp lệ.', 422);
        }

        foreach ([$name, $content] as $textField) {
            if ($textField !== '' && preg_match('/(https?:\/\/|www\.|<a\s|<script|t\.me\/|bit\.ly\/|\b[a-z0-9-]+\.(?:com|net|org|ru|xyz|top|info|club|icu|cc)\b)/i', $textField)) {
                RateLimiter::hit($invalidKey, 600);

                return $this->reject($request, $ip, 'spam_url_pattern', 'Nội dung chứa liên kết hoặc ký tự không được phép.', 422);
            }
        }

        $emailDomain = Str::after($email, '@');
        if ($emailDomain !== '' && in_array($emailDomain, self::DISPOSABLE_DOMAINS, true)) {
            return $this->reject($request, $ip, 'disposable_email', 'Vui lòng sử dụng địa chỉ Email cá nhân hoặc doanh nghiệp hợp lệ.', 422);
        }

        // 6. Strict 1-minute per-IP cooldown + hourly cap + per-phone duplicate cooldown
        $ipCooldownKey = 'contact_submit_cooldown:' . sha1($ip);
        if (RateLimiter::tooManyAttempts($ipCooldownKey, 1)) {
            $retryAfter = max(1, RateLimiter::availableIn($ipCooldownKey));

            return $this->reject(
                $request,
                $ip,
                'ip_1min_cooldown',
                "Quý khách vừa gửi thông tin. Vui lòng thử lại sau {$retryAfter} giây.",
                429
            );
        }

        $ipHourKey = 'contact_submit_hour:' . sha1($ip);
        if (RateLimiter::tooManyAttempts($ipHourKey, 8)) {
            return $this->reject($request, $ip, 'ip_hour_limit', 'Quý khách đã đạt giới hạn gửi thông tin trong giờ này. Vui lòng liên hệ trực tiếp Hotline 0903.40.61.86.', 429);
        }

        $phoneCooldownKey = 'contact_submit_phone:' . sha1($digitsOnly);
        if (RateLimiter::tooManyAttempts($phoneCooldownKey, 1)) {
            return $this->reject($request, $ip, 'phone_cooldown', 'Số điện thoại này vừa được đăng ký. Chuyên viên sẽ liên hệ với Quý khách trong thời gian sớm nhất.', 429);
        }

        $response = $next($request);

        // Charge submission rate limits once passed through middleware
        if ($response->getStatusCode() < 400) {
            RateLimiter::hit($ipCooldownKey, 60);
            RateLimiter::hit($ipHourKey, 3600);
            RateLimiter::hit($phoneCooldownKey, 600);
        }

        return $response;
    }

    private function reject(Request $request, string $ip, string $reason, string $message, int $status): Response
    {
        Log::warning('Blocked contact form submission', [
            'reason' => $reason,
            'ip' => $ip,
            'ua' => Str::limit((string) $request->userAgent(), 160),
            'phone' => Str::mask((string) $request->input('phone', ''), '*', 3, -2),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'error' => true,
                'message' => $message,
            ], $status);
        }

        return redirect()->back()->withInput()->withErrors(['contact_spam' => $message]);
    }
}
