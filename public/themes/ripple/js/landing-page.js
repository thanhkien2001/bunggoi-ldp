(() => {
  // platform/themes/ripple/assets/js/sections/common.js
  function initScrollReveal() {
    const elements = document.querySelectorAll(".js-reveal");
    if (!elements.length) return;
    if (!("IntersectionObserver" in window)) {
      elements.forEach((el) => el.classList.add("is-revealed"));
      return;
    }
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-revealed");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: "0px 0px -30px 0px" }
    );
    elements.forEach((el) => observer.observe(el));
  }
  function openLightbox(src, alt = "") {
    const modal = document.getElementById("js-ldp-lightbox");
    const img = document.getElementById("js-ldp-lightbox-img");
    if (!modal || !img || !src) return;
    img.src = src;
    img.alt = alt;
    modal.classList.add("is-open");
    document.body.style.overflow = "hidden";
  }
  function closeLightbox() {
    const modal = document.getElementById("js-ldp-lightbox");
    if (!modal) return;
    modal.classList.remove("is-open");
    document.body.style.overflow = "";
  }
  function initLightbox() {
    const modal = document.getElementById("js-ldp-lightbox");
    const closeBtn = document.getElementById("js-ldp-lightbox-close");
    if (!modal) return;
    document.addEventListener("click", (e) => {
      const trigger = e.target.closest(".js-lightbox-trigger");
      if (!trigger) return;
      const src = trigger.getAttribute("data-lightbox-src") || trigger.getAttribute("src");
      const alt = trigger.getAttribute("data-lightbox-alt") || trigger.getAttribute("alt") || "";
      if (src) {
        e.preventDefault();
        openLightbox(src, alt);
      }
    });
    if (closeBtn) {
      closeBtn.addEventListener("click", closeLightbox);
    }
    modal.addEventListener("click", (e) => {
      if (e.target === modal) {
        closeLightbox();
      }
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && modal.classList.contains("is-open")) {
        closeLightbox();
      }
    });
  }

  // platform/themes/ripple/assets/js/sections/header.js
  function initHeader() {
    const header = document.getElementById("ldp-header");
    const burger = document.getElementById("js-mobile-menu-toggle");
    const drawer = document.getElementById("js-mobile-menu-drawer");
    const navLinks = document.querySelectorAll(".ldp-header__link");
    if (!header) return;
    const onScroll = () => {
      if (window.scrollY > 40) {
        header.classList.add("is-scrolled");
      } else {
        header.classList.remove("is-scrolled");
      }
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
    const closeDrawer = () => {
      if (!burger || !drawer) return;
      burger.classList.remove("is-open");
      drawer.classList.remove("is-open");
      burger.setAttribute("aria-expanded", "false");
      document.body.style.overflow = "";
    };
    if (burger && drawer) {
      burger.addEventListener("click", () => {
        const isOpen = burger.classList.toggle("is-open");
        drawer.classList.toggle("is-open", isOpen);
        burger.setAttribute("aria-expanded", String(isOpen));
        document.body.style.overflow = isOpen ? "hidden" : "";
      });
      drawer.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", closeDrawer);
      });
    }
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
      anchor.addEventListener("click", (e) => {
        const href = anchor.getAttribute("href");
        if (!href || href === "#") return;
        const target = document.querySelector(href);
        if (!target) return;
        e.preventDefault();
        closeDrawer();
        const headerOffset = header.offsetHeight || 72;
        const top = target.getBoundingClientRect().top + window.pageYOffset - headerOffset;
        window.scrollTo({ top: Math.max(0, top), behavior: "smooth" });
      });
    });
    const sectionIds = Array.from(navLinks).map((link) => link.getAttribute("href")).filter((href) => href && href.startsWith("#"));
    const sections = sectionIds.map((id) => document.querySelector(id)).filter(Boolean);
    if (sections.length && "IntersectionObserver" in window) {
      const spy = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const activeHref = `#${entry.target.id}`;
            navLinks.forEach((link) => {
              link.classList.toggle("is-active", link.getAttribute("href") === activeHref);
            });
          });
        },
        { rootMargin: "-30% 0px -60% 0px" }
      );
      sections.forEach((sec) => spy.observe(sec));
    }
  }

  // platform/themes/ripple/assets/js/sections/section-hero.js
  function initSectionHero() {
    const hero = document.querySelector(".s-hero");
    if (!hero) return;
    hero.classList.add("is-ready");
  }

  // platform/themes/ripple/assets/js/sections/section-register.js
  function initSectionRegister() {
    const form = document.getElementById("js-lead-form");
    if (!form) return;
    const demandInput = document.getElementById("js-lead-demand");
    const demandButtons = form.querySelectorAll(".s-lead__demand-btn");
    const statusEl = document.getElementById("js-lead-status");
    const submitBtn = form.querySelector('button[type="submit"]');
    const fields = form.querySelectorAll(".s-lead__field");
    const syncFieldStates = () => {
      fields.forEach((field) => {
        const input = field.querySelector(".s-lead__input");
        if (!input) return;
        field.classList.toggle("has-value", input.value.trim().length > 0);
      });
    };
    fields.forEach((field) => {
      const input = field.querySelector(".s-lead__input");
      if (!input) return;
      input.addEventListener("input", syncFieldStates);
      input.addEventListener("change", syncFieldStates);
      field.addEventListener("click", (e) => {
        if (e.target !== input) {
          input.focus();
        }
      });
    });
    syncFieldStates();
    demandButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        demandButtons.forEach((b) => b.classList.remove("is-active"));
        btn.classList.add("is-active");
        if (demandInput) {
          demandInput.value = btn.getAttribute("data-demand") || "\u0110\u1EC3 \u1EDF";
        }
      });
    });
    const setStatus = (msg, type = "") => {
      if (!statusEl) return;
      statusEl.textContent = msg;
      statusEl.classList.remove("is-success", "is-error");
      if (type) statusEl.classList.add(type);
    };
    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      setStatus("");
      const name = (form.querySelector("#lead-name")?.value || "").trim();
      const phone = (form.querySelector("#lead-phone")?.value || "").trim();
      const email = (form.querySelector("#lead-email")?.value || "").trim();
      const product = (form.querySelector("#lead-product")?.value || "").trim();
      const demand = (demandInput?.value || "\u0110\u1EC3 \u1EDF").trim();
      const contactTime = (form.querySelector("#lead-time")?.value || "").trim();
      const consent = form.querySelector("#lead-consent")?.checked;
      if (!name) {
        setStatus("Vui l\xF2ng nh\u1EADp H\u1ECD v\xE0 t\xEAn.", "is-error");
        form.querySelector("#lead-name")?.focus();
        return;
      }
      if (!phone || !/^[0-9+\s.-]{8,15}$/.test(phone)) {
        setStatus("Vui l\xF2ng nh\u1EADp S\u1ED1 \u0111i\u1EC7n tho\u1EA1i h\u1EE3p l\u1EC7.", "is-error");
        form.querySelector("#lead-phone")?.focus();
        return;
      }
      if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        setStatus("Vui l\xF2ng nh\u1EADp \u0111\u1ECBa ch\u1EC9 Email h\u1EE3p l\u1EC7.", "is-error");
        form.querySelector("#lead-email")?.focus();
        return;
      }
      if (!consent) {
        setStatus("Vui l\xF2ng \u0111\u1ED3ng \xFD nh\u1EADn t\u01B0 v\u1EA5n v\xE0 ch\u1EA5p thu\u1EADn Ch\xEDnh s\xE1ch b\u1EA3o m\u1EADt.", "is-error");
        return;
      }
      const actionUrl = form.getAttribute("action");
      const originalText = submitBtn ? submitBtn.textContent : "";
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = "\u0110ANG G\u1EECI...";
      }
      try {
        if (actionUrl && actionUrl !== "#") {
          const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
          const payload = new FormData();
          payload.append("name", name);
          payload.append("phone", phone);
          payload.append("email", email || "khachhang@bunggoiverdura.vn");
          payload.append("subject", "\u0110\u0103ng k\xFD nh\u1EADn b\u1EA3ng gi\xE1 B\xFAng G\u1ED9i Verdura Estate");
          payload.append(
            "content",
            [
              `Nhu c\u1EA7u: ${demand}`,
              product ? `D\xF2ng s\u1EA3n ph\u1EA9m quan t\xE2m: ${product}` : null,
              contactTime ? `Khung gi\u1EDD ti\u1EC7n li\xEAn h\u1EC7: ${contactTime}` : null
            ].filter(Boolean).join(" | ")
          );
          const res = await fetch(actionUrl, {
            method: "POST",
            headers: {
              "X-Requested-With": "XMLHttpRequest",
              "X-CSRF-TOKEN": csrfToken,
              Accept: "application/json"
            },
            body: payload
          });
          const data = await res.json().catch(() => ({}));
          if (res.ok && !data.error) {
            setStatus("\u0110\u0103ng k\xFD th\xE0nh c\xF4ng! Chuy\xEAn vi\xEAn s\u1EBD li\xEAn h\u1EC7 v\u1EDBi Qu\xFD kh\xE1ch trong th\u1EDDi gian s\u1EDBm nh\u1EA5t.", "is-success");
            form.reset();
            syncFieldStates();
            demandButtons.forEach((b, idx) => b.classList.toggle("is-active", idx === 0));
            if (demandInput) demandInput.value = "\u0110\u1EC3 \u1EDF";
          } else {
            setStatus(data.message || "G\u1EEDi th\xF4ng tin ch\u01B0a th\xE0nh c\xF4ng, vui l\xF2ng th\u1EED l\u1EA1i sau.", "is-error");
          }
        } else {
          setStatus("\u0110\u0103ng k\xFD th\xE0nh c\xF4ng! Chuy\xEAn vi\xEAn s\u1EBD li\xEAn h\u1EC7 v\u1EDBi Qu\xFD kh\xE1ch trong th\u1EDDi gian s\u1EDBm nh\u1EA5t.", "is-success");
          form.reset();
          syncFieldStates();
        }
      } catch {
        setStatus("C\xF3 l\u1ED7i k\u1EBFt n\u1ED1i, vui l\xF2ng li\xEAn h\u1EC7 tr\u1EF1c ti\u1EBFp Hotline 0903.40.61.86.", "is-error");
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }
      }
    });
  }

  // platform/themes/ripple/assets/js/sections/section-retreat.js
  function initSectionRetreat() {
    const cta = document.getElementById("js-retreat-cta");
    if (!cta) return;
    cta.addEventListener("click", () => {
      const nameInput = document.getElementById("lead-name");
      if (nameInput) {
        window.setTimeout(() => nameInput.focus({ preventScroll: true }), 650);
      }
    });
  }

  // platform/themes/ripple/assets/js/sections/section-overview.js
  function initSectionOverview() {
    const counters = document.querySelectorAll("#tong-quan .js-overview-counter");
    if (!counters.length || !("IntersectionObserver" in window)) return;
    const animateCounter = (el) => {
      const target = parseInt(el.getAttribute("data-target") || "0", 10);
      if (!target) return;
      const duration = 850;
      const startTime = performance.now();
      const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = String(Math.round(eased * target));
        if (progress < 1) {
          window.requestAnimationFrame(step);
        } else {
          el.textContent = String(target);
        }
      };
      window.requestAnimationFrame(step);
    };
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.35 }
    );
    counters.forEach((counter) => observer.observe(counter));
  }

  // platform/themes/ripple/assets/js/sections/section-location.js
  function initSectionLocation() {
    const section = document.getElementById("vi-tri");
    if (!section) return;
    section.classList.add("is-ready");
  }

  // platform/themes/ripple/assets/js/sections/section-products.js
  function initSectionProducts() {
    const section = document.getElementById("san-pham");
    if (!section) return;
    let productsData = {};
    try {
      productsData = JSON.parse(section.getAttribute("data-products") || "{}");
    } catch {
      return;
    }
    const tabs = section.querySelectorAll("[data-product-key]");
    const showcase = document.getElementById("js-product-showcase");
    const titleEl = document.getElementById("js-product-title");
    const floorsEl = document.getElementById("js-product-floors");
    const locationEl = document.getElementById("js-product-location");
    const areaEl = document.getElementById("js-product-area");
    const unitsEl = document.getElementById("js-product-units");
    const extEl = document.getElementById("js-product-ext");
    const int1El = document.getElementById("js-product-int1");
    const int2El = document.getElementById("js-product-int2");
    const fpStage = document.getElementById("js-fp-stage");
    const fpPrev = document.getElementById("js-fp-prev");
    const fpNext = document.getElementById("js-fp-next");
    const fpDotsWrap = document.getElementById("js-fp-dots");
    let currentFpIndex = 0;
    const showFloorplan = (index) => {
      if (!fpStage) return;
      const slides = fpStage.querySelectorAll(".s-products__fp-slide");
      const dots = fpDotsWrap ? fpDotsWrap.querySelectorAll(".s-products__fp-dot") : [];
      if (!slides.length) return;
      currentFpIndex = (index + slides.length) % slides.length;
      slides.forEach((slide, idx) => {
        slide.classList.toggle("is-active", idx === currentFpIndex);
      });
      dots.forEach((dot, idx) => {
        dot.classList.toggle("is-active", idx === currentFpIndex);
      });
    };
    const bindDotClicks = () => {
      if (!fpDotsWrap) return;
      fpDotsWrap.querySelectorAll(".s-products__fp-dot").forEach((dot) => {
        dot.addEventListener("click", () => {
          const idx = parseInt(dot.getAttribute("data-fp-dot") || "0", 10);
          showFloorplan(idx);
        });
      });
    };
    bindDotClicks();
    if (fpPrev) {
      fpPrev.addEventListener("click", () => showFloorplan(currentFpIndex - 1));
    }
    if (fpNext) {
      fpNext.addEventListener("click", () => showFloorplan(currentFpIndex + 1));
    }
    if (fpStage) {
      let touchStartX = 0;
      fpStage.addEventListener(
        "touchstart",
        (e) => {
          touchStartX = e.changedTouches[0].clientX;
        },
        { passive: true }
      );
      fpStage.addEventListener(
        "touchend",
        (e) => {
          const delta = e.changedTouches[0].clientX - touchStartX;
          if (Math.abs(delta) > 40) {
            showFloorplan(delta > 0 ? currentFpIndex - 1 : currentFpIndex + 1);
          }
        },
        { passive: true }
      );
    }
    const renderProduct = (key) => {
      const item = productsData[key];
      if (!item) return;
      if (showcase) showcase.classList.add("is-switching");
      window.setTimeout(() => {
        if (titleEl) titleEl.textContent = item.title;
        if (floorsEl) floorsEl.textContent = item.floors;
        if (areaEl) areaEl.textContent = item.area;
        if (unitsEl) unitsEl.textContent = item.units;
        if (locationEl && Array.isArray(item.location)) {
          locationEl.innerHTML = item.location.map((line) => `<div>${line}</div>`).join("");
        }
        if (extEl && item.exterior) {
          extEl.src = item.exterior;
          extEl.setAttribute("data-lightbox-src", item.exterior);
        }
        if (int1El && item.interior1) {
          int1El.src = item.interior1;
          int1El.setAttribute("data-lightbox-src", item.interior1);
        }
        if (int2El && item.interior2) {
          int2El.src = item.interior2;
          int2El.setAttribute("data-lightbox-src", item.interior2);
        }
        if (fpStage && Array.isArray(item.floorplans)) {
          fpStage.innerHTML = item.floorplans.map(
            (src, idx) => `
                        <div class="s-products__fp-slide ${idx === 0 ? "is-active" : ""}" data-fp-index="${idx}">
                            <img src="${src}" alt="M\u1EB7t b\u1EB1ng t\u1EA7ng ${idx + 1} - ${item.title}" class="js-lightbox-trigger" data-lightbox-src="${src}" data-lightbox-alt="M\u1EB7t b\u1EB1ng t\u1EA7ng ${idx + 1}">
                        </div>`
          ).join("");
          if (fpDotsWrap) {
            fpDotsWrap.innerHTML = item.floorplans.map(
              (_, idx) => `<button type="button" class="s-products__fp-dot ${idx === 0 ? "is-active" : ""}" data-fp-dot="${idx}" aria-label="T\u1EA7ng ${idx + 1}"></button>`
            ).join("");
            bindDotClicks();
          }
          currentFpIndex = 0;
        }
        if (showcase) showcase.classList.remove("is-switching");
      }, 150);
    };
    tabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        const key = tab.getAttribute("data-product-key");
        if (!key || tab.classList.contains("is-active")) return;
        tabs.forEach((t) => {
          t.classList.remove("is-active");
          t.setAttribute("aria-selected", "false");
        });
        tab.classList.add("is-active");
        tab.setAttribute("aria-selected", "true");
        renderProduct(key);
      });
    });
  }

  // platform/themes/ripple/assets/js/sections/section-masterplan.js
  function initSectionMasterplan() {
    const zoomBtn = document.querySelector(".js-masterplan-zoom");
    if (!zoomBtn) return;
    zoomBtn.addEventListener("click", () => {
      const src = zoomBtn.getAttribute("data-lightbox-src");
      const alt = zoomBtn.getAttribute("data-lightbox-alt") || "M\u1EB7t b\u1EB1ng t\u1ED5ng th\u1EC3 B\xFAng G\u1ED9i Verdura Estate";
      if (src) {
        openLightbox(src, alt);
      }
    });
  }

  // platform/themes/ripple/assets/js/sections/section-living-packages.js
  function initSectionLivingPackages() {
    const section = document.getElementById("khong-gian-song");
    if (!section) return;
    section.classList.add("is-ready");
  }

  // platform/themes/ripple/assets/js/sections/section-amenities.js
  function initSectionAmenities() {
    const section = document.getElementById("tien-ich");
    if (!section) return;
    let amenityGroups = {};
    try {
      amenityGroups = JSON.parse(section.getAttribute("data-amenities") || "{}");
    } catch {
      return;
    }
    const tabs = section.querySelectorAll("[data-amenity-group]");
    const viewport = document.getElementById("js-amenity-viewport");
    const track = document.getElementById("js-amenity-track");
    const prevBtn = document.getElementById("js-amenity-prev");
    const nextBtn = document.getElementById("js-amenity-next");
    if (!viewport || !track) return;
    let currentOffset = 0;
    const getStepWidth = () => {
      const card = track.querySelector(".s-amenities__card");
      if (!card) return 340;
      const style = window.getComputedStyle(track);
      const gap = parseFloat(style.gap || "22") || 22;
      return card.getBoundingClientRect().width + gap;
    };
    const getMaxOffset = () => {
      const max = track.scrollWidth - viewport.clientWidth;
      return Math.max(0, max);
    };
    const applyOffset = (offset) => {
      const max = getMaxOffset();
      currentOffset = Math.max(0, Math.min(offset, max));
      track.style.transform = `translateX(-${currentOffset}px)`;
    };
    if (prevBtn) {
      prevBtn.addEventListener("click", () => {
        if (currentOffset <= 4) {
          applyOffset(getMaxOffset());
        } else {
          applyOffset(currentOffset - getStepWidth());
        }
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener("click", () => {
        const max = getMaxOffset();
        if (currentOffset >= max - 4) {
          applyOffset(0);
        } else {
          applyOffset(currentOffset + getStepWidth());
        }
      });
    }
    let startX = 0;
    viewport.addEventListener(
      "touchstart",
      (e) => {
        startX = e.changedTouches[0].clientX;
      },
      { passive: true }
    );
    viewport.addEventListener(
      "touchend",
      (e) => {
        const delta = e.changedTouches[0].clientX - startX;
        if (Math.abs(delta) > 40) {
          applyOffset(delta > 0 ? currentOffset - getStepWidth() : currentOffset + getStepWidth());
        }
      },
      { passive: true }
    );
    window.addEventListener("resize", () => applyOffset(currentOffset), { passive: true });
    tabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        const groupKey = tab.getAttribute("data-amenity-group");
        const items = amenityGroups[groupKey];
        if (!items || tab.classList.contains("is-active")) return;
        tabs.forEach((t) => {
          t.classList.remove("is-active");
          t.setAttribute("aria-selected", "false");
        });
        tab.classList.add("is-active");
        tab.setAttribute("aria-selected", "true");
        track.innerHTML = items.map(
          (item) => `
                    <article class="s-amenities__card js-lightbox-trigger" data-lightbox-src="${item.img}" data-lightbox-alt="${item.title}">
                        <img src="${item.img}" alt="${item.title}" loading="lazy">
                        <h3 class="s-amenities__card-caption font-body fs-caption text-white text-uppercase">
                            ${item.title}
                        </h3>
                    </article>`
        ).join("");
        applyOffset(0);
      });
    });
  }

  // platform/themes/ripple/assets/js/sections/section-operation.js
  function initSectionOperation() {
    const section = document.getElementById("luu-tru-dai-ngay");
    if (!section) return;
  }

  // platform/themes/ripple/assets/js/sections/section-policy.js
  function initSectionPolicy() {
    const section = document.getElementById("chinh-sach");
    if (!section) return;
    const cta = section.querySelector(".s-policy__cta a");
    if (cta) {
      cta.addEventListener("click", () => {
        const nameInput = document.getElementById("lead-name");
        if (nameInput) {
          setTimeout(() => nameInput.focus({ preventScroll: true }), 650);
        }
      });
    }
  }

  // platform/themes/ripple/assets/js/sections/section-developer.js
  function initSectionDeveloper() {
    const section = document.getElementById("chu-dau-tu");
    if (!section) return;
  }

  // platform/themes/ripple/assets/js/sections/section-footer.js
  function initSectionFooter() {
    const cta = document.querySelector(".s-footer__cta");
    if (!cta) return;
    cta.addEventListener("click", () => {
      const nameInput = document.getElementById("lead-name");
      if (nameInput) {
        setTimeout(() => nameInput.focus({ preventScroll: true }), 650);
      }
    });
  }

  // platform/themes/ripple/assets/js/landing-page.js
  document.addEventListener("DOMContentLoaded", () => {
    initScrollReveal();
    initLightbox();
    initHeader();
    initSectionHero();
    initSectionRegister();
    initSectionRetreat();
    initSectionOverview();
    initSectionLocation();
    initSectionProducts();
    initSectionMasterplan();
    initSectionLivingPackages();
    initSectionAmenities();
    initSectionOperation();
    initSectionPolicy();
    initSectionDeveloper();
    initSectionFooter();
  });
})();
