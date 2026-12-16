#!/usr/bin/env python3
"""
Export the Búng Gội Verdura Estate landing page from Laravel into a standalone
static bundle (dist-demo/) ready for Cloudflare Workers / Pages deployment.
"""

import os
import re
import shutil
import subprocess
import time
import urllib.request

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, 'dist-demo')
PORT = 8099


def main() -> None:
    print('1/4 Compiling minified CSS & JS...')
    subprocess.run(
        [
            'npx', '--yes', 'sass',
            'platform/themes/ripple/assets/sass/landing-page.scss',
            'public/themes/ripple/css/landing-page.css',
            '--no-source-map', '--style=compressed', '--silence-deprecation=import',
        ],
        cwd=ROOT,
        check=True,
    )
    subprocess.run(
        [
            'npx', '--yes', 'esbuild',
            'platform/themes/ripple/assets/js/landing-page.js',
            '--bundle', '--minify',
            '--outfile=public/themes/ripple/js/landing-page.js',
            '--format=iife',
        ],
        cwd=ROOT,
        check=True,
    )
    subprocess.run(['php', 'artisan', 'view:clear'], cwd=ROOT, check=True)

    print('2/4 Rendering HTML from temporary Laravel server...')
    srv = subprocess.Popen(
        ['php', 'artisan', 'serve', '--host=127.0.0.1', f'--port={PORT}'],
        cwd=ROOT,
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    try:
        html = None
        for _ in range(25):
            try:
                html = urllib.request.urlopen(f'http://127.0.0.1:{PORT}/', timeout=2).read().decode('utf-8')
                break
            except Exception:
                time.sleep(0.3)
        if not html:
            raise RuntimeError('Failed to fetch rendered HTML from temporary Laravel server.')
    finally:
        srv.terminate()
        srv.wait()

    print('3/4 Rewriting URLs & form action for standalone static hosting...')
    html = html.replace(f'http://127.0.0.1:{PORT}/', './')
    html = html.replace(f'http://127.0.0.1:{PORT}', '.')
    html = html.replace(f'http:\\/\\/127.0.0.1:{PORT}\\/', './')
    html = html.replace(f'http:\\/\\/127.0.0.1:{PORT}', '.')
    html = html.replace('<title>Just another Botble CMS site</title>',
                        '<title>Búng Gội Verdura Estate - Urban Retreat in Phu Quoc</title>')
    html = re.sub(r'action="[^"]*contact/send"', 'action="#"', html)
    html = re.sub(r'<input[^>]*name="_token"[^>]*>\s*', '', html)
    html = re.sub(r'<meta name="csrf-token"[^>]*>\s*', '', html)
    html = re.sub(r'\s*<!-- Debug size -->.*?</script>\s*', '\n', html, flags=re.S)

    assert f'127.0.0.1:{PORT}' not in html, 'Found un-rewritten temporary local URL in static HTML!'

    if os.path.exists(OUT):
        shutil.rmtree(OUT)
    os.makedirs(OUT, exist_ok=True)
    with open(os.path.join(OUT, 'index.html'), 'w', encoding='utf-8') as f:
        f.write(html)

    print('4/4 Copying static theme assets...')
    for sub in ['css/landing-page.css', 'js/landing-page.js']:
        src = os.path.join(ROOT, 'public/themes/ripple', sub)
        dst = os.path.join(OUT, 'themes/ripple', sub)
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        shutil.copy2(src, dst)

    for folder in ['fonts', 'images']:
        shutil.copytree(
            os.path.join(ROOT, 'public/themes/ripple', folder),
            os.path.join(OUT, 'themes/ripple', folder),
        )

    # Include any uploaded local /storage/ assets (e.g. CMS images or masterplan PDF) referenced by rendered HTML
    for rel_storage in set(re.findall(r'(?:\./|/)?(storage/[^\s"\'<>)]+)', html)):
        src_storage = os.path.join(ROOT, 'public', rel_storage)
        dst_storage = os.path.join(OUT, rel_storage)
        if os.path.isfile(src_storage):
            os.makedirs(os.path.dirname(dst_storage), exist_ok=True)
            shutil.copy2(src_storage, dst_storage)

    total_files = sum(len(files) for _, _, files in os.walk(OUT))
    total_bytes = sum(
        os.path.getsize(os.path.join(r, fn))
        for r, _, files in os.walk(OUT)
        for fn in files
    )
    print(f'Done: {OUT} ({total_files} files, {total_bytes / 1024 / 1024:.2f} MB)')


if __name__ == '__main__':
    main()
