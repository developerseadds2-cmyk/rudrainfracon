/**
 * Rudra Infracon & Designs — Main Frontend Script
 * Handles: Architectural project slider, mobile navigation, and enquiry modal.
 */

(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", function () {
    initSlider();
    initStatCounters();
    initScrollReveal();
    initReviewsSlider();
    initMobileNav();
    initEnquiryModal();
    initBackToTop();
    initLightbox();
  });

  function initLightbox() {
    var modal = document.getElementById("lightbox-modal");
    var imgEl = document.getElementById("lightbox-img");
    var images = Array.prototype.slice.call(document.querySelectorAll(".work-gallery-grid .project-card img"));
    if (!modal || !imgEl || images.length === 0) return;

    var current = 0;

    function show(idx) {
      current = (idx + images.length) % images.length;
      imgEl.src = images[current].src;
      imgEl.alt = images[current].alt || "Project image";
      modal.hidden = false;
      document.body.style.overflow = "hidden";
    }

    function close() {
      modal.hidden = true;
      document.body.style.overflow = "";
    }

    images.forEach(function (img, idx) {
      img.addEventListener("click", function () { show(idx); });
    });

    modal.querySelector(".lightbox-close").addEventListener("click", close);
    modal.querySelector(".lightbox-prev").addEventListener("click", function () { show(current - 1); });
    modal.querySelector(".lightbox-next").addEventListener("click", function () { show(current + 1); });
    modal.addEventListener("click", function (e) { if (e.target === modal) close(); });
    document.addEventListener("keydown", function (e) {
      if (modal.hidden) return;
      if (e.key === "Escape") close();
      if (e.key === "ArrowLeft") show(current - 1);
      if (e.key === "ArrowRight") show(current + 1);
    });
  }

  function initBackToTop() {
    var btn = document.getElementById("back-to-top");
    if (!btn) return;

    window.addEventListener("scroll", function () {
      if (window.scrollY > 300) {
        btn.classList.add("is-visible");
      } else {
        btn.classList.remove("is-visible");
      }
    }, { passive: true });

    btn.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  function initScrollReveal() {
    var selectors = [
      ".stats-intro-strip",
      ".split-intro-col",
      ".feature-card",
      ".project-card",
      ".vision-top-header",
      ".vision-left",
      ".vision-center",
      ".vision-hex-item",
      ".vision-bottom-bar",
      ".trust-copy",
      ".trust-pillar",
      ".reviews-summary-col",
      ".reviews-slider-viewport",
      ".cta-band-inner",
      ".footer-col"
    ];

    var targets = Array.prototype.slice.call(document.querySelectorAll(selectors.join(", ")));
    if (targets.length === 0) return;

    targets.forEach(function (el, idx) {
      el.classList.add("reveal");
      if (el.classList.contains("feature-card") || el.classList.contains("project-card") || el.classList.contains("trust-pillar") || el.classList.contains("vision-hex-item")) {
        var delayClass = "reveal-delay-" + ((idx % 3) + 1);
        el.classList.add(delayClass);
      }
    });

    if (!("IntersectionObserver" in window)) {
      targets.forEach(function (el) { el.classList.add("is-visible"); });
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
        } else {
          entry.target.classList.remove("is-visible");
        }
      });
    }, { threshold: 0.12 });

    targets.forEach(function (el) {
      observer.observe(el);
    });
  }

  function initStatCounters() {
    var counters = Array.prototype.slice.call(document.querySelectorAll(".stat-number[data-target]"));
    if (counters.length === 0) return;

    function animateCounter(el) {
      var target = parseInt(el.getAttribute("data-target"), 10);
      var suffix = el.getAttribute("data-suffix") || "";
      if (isNaN(target)) return;

      var duration = 1400;
      var startTime = null;

      function step(timestamp) {
        if (!startTime) startTime = timestamp;
        var progress = Math.min((timestamp - startTime) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.floor(eased * target) + suffix;
        if (progress < 1) {
          window.requestAnimationFrame(step);
        } else {
          el.textContent = target + suffix;
        }
      }

      window.requestAnimationFrame(step);
    }

    if ("IntersectionObserver" in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.35 });

      counters.forEach(function (counter) {
        observer.observe(counter);
      });
    } else {
      counters.forEach(animateCounter);
    }
  }

  function initReviewsSlider() {
    var section = document.getElementById("google-reviews");
    if (!section) return;

    var track = section.querySelector(".reviews-track");
    var cards = Array.prototype.slice.call(section.querySelectorAll(".review-card"));
    var prevBtn = section.querySelector(".reviews-prev");
    var nextBtn = section.querySelector(".reviews-next");

    if (!track || cards.length === 0) return;

    var index = 0;
    var autoTimer = null;

    function getVisibleCount() {
      return window.innerWidth <= 860 ? 1 : 3;
    }

    function updatePosition() {
      var visible = getVisibleCount();
      var maxIndex = Math.max(0, cards.length - visible);
      if (index > maxIndex) index = 0;
      if (index < 0) index = maxIndex;

      var cardWidth = cards[0].getBoundingClientRect().width;
      var gap = 24;
      track.style.transform = "translateX(-" + index * (cardWidth + gap) + "px)";
    }

    function startAuto() {
      stopAuto();
      autoTimer = window.setInterval(function () {
        var visible = getVisibleCount();
        var maxIndex = Math.max(0, cards.length - visible);
        index = index >= maxIndex ? 0 : index + 1;
        updatePosition();
      }, 4000);
    }

    function stopAuto() {
      if (autoTimer !== null) {
        window.clearInterval(autoTimer);
        autoTimer = null;
      }
    }

    if (prevBtn) {
      prevBtn.addEventListener("click", function () {
        var visible = getVisibleCount();
        var maxIndex = Math.max(0, cards.length - visible);
        index = index <= 0 ? maxIndex : index - 1;
        updatePosition();
        startAuto();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener("click", function () {
        var visible = getVisibleCount();
        var maxIndex = Math.max(0, cards.length - visible);
        index = index >= maxIndex ? 0 : index + 1;
        updatePosition();
        startAuto();
      });
    }

    section.addEventListener("mouseenter", stopAuto);
    section.addEventListener("mouseleave", startAuto);
    window.addEventListener("resize", updatePosition);

    startAuto();
  }

  function initSlider() {
    var slider = document.querySelector(".hero-slider");
    if (!slider) return;

    var slides = Array.prototype.slice.call(slider.querySelectorAll(".slide"));
    var dots = Array.prototype.slice.call(slider.querySelectorAll(".slider-dot"));
    var prevBtn = slider.querySelector(".slider-prev");
    var nextBtn = slider.querySelector(".slider-next");

    if (slides.length === 0) return;

    var currentIndex = 0;
    var autoPlayInterval = 5500;
    var timer = null;

    function goToSlide(index) {
      var target = (index + slides.length) % slides.length;
      slides[currentIndex].classList.remove("is-active");
      if (dots[currentIndex]) {
        dots[currentIndex].classList.remove("is-active");
        dots[currentIndex].setAttribute("aria-selected", "false");
      }

      currentIndex = target;

      slides[currentIndex].classList.add("is-active");
      if (dots[currentIndex]) {
        dots[currentIndex].classList.add("is-active");
        dots[currentIndex].setAttribute("aria-selected", "true");
      }
    }

    function startAutoPlay() {
      stopAutoPlay();
      timer = window.setInterval(function () {
        goToSlide(currentIndex + 1);
      }, autoPlayInterval);
    }

    function stopAutoPlay() {
      if (timer !== null) {
        window.clearInterval(timer);
        timer = null;
      }
    }

    if (prevBtn) {
      prevBtn.addEventListener("click", function () {
        goToSlide(currentIndex - 1);
        startAutoPlay();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener("click", function () {
        goToSlide(currentIndex + 1);
        startAutoPlay();
      });
    }

    dots.forEach(function (dot) {
      dot.addEventListener("click", function () {
        var idx = parseInt(dot.getAttribute("data-slide-to"), 10);
        if (!isNaN(idx)) {
          goToSlide(idx);
          startAutoPlay();
        }
      });
    });

    slider.addEventListener("mouseenter", stopAutoPlay);
    slider.addEventListener("mouseleave", startAutoPlay);

    startAutoPlay();
  }

  function initMobileNav() {
    var toggle = document.querySelector(".nav-toggle");
    var nav = document.getElementById("primary-navigation");
    if (!toggle || !nav) return;

    function closeNav() {
      if (nav.classList.contains("is-open")) {
        nav.classList.remove("is-open");
        toggle.setAttribute("aria-expanded", "false");
        document.documentElement.classList.remove("nav-open");
        document.body.classList.remove("nav-open");
      }
    }

    toggle.addEventListener("click", function (event) {
      event.stopPropagation();
      var isOpen = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", String(isOpen));
      document.documentElement.classList.toggle("nav-open", isOpen);
      document.body.classList.toggle("nav-open", isOpen);
    });

    var links = nav.querySelectorAll(".nav-link");
    links.forEach(function (link) {
      link.addEventListener("click", closeNav);
    });

    document.addEventListener("click", function (event) {
      if (nav.classList.contains("is-open") && !nav.contains(event.target) && !toggle.contains(event.target)) {
        closeNav();
      }
    });
  }

  function initEnquiryModal() {
    var modal = document.getElementById("enquiry-modal");
    if (!modal) return;

    var openButtons = document.querySelectorAll("[data-open-enquiry]");
    var closeButtons = modal.querySelectorAll("[data-close-enquiry]");
    var form = document.getElementById("enquiry-form");
    var statusEl = document.getElementById("enquiry-status");

    function openModal() {
      modal.hidden = false;
      document.body.style.overflow = "hidden";
      var firstInput = modal.querySelector("input");
      if (firstInput) firstInput.focus();
    }

    function closeModal() {
      modal.hidden = true;
      document.body.style.overflow = "";
    }

    openButtons.forEach(function (btn) {
      btn.addEventListener("click", openModal);
    });

    closeButtons.forEach(function (btn) {
      btn.addEventListener("click", closeModal);
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && !modal.hidden) {
        closeModal();
      }
    });

    if (form) {
      form.addEventListener("submit", function (event) {
        event.preventDefault();
        var name = form.querySelector("#enquiry-name").value.trim();
        var phone = form.querySelector("#enquiry-phone").value.trim();
        var message = form.querySelector("#enquiry-message").value.trim();

        if (!phone || !message) {
          statusEl.textContent = "Please fill in your phone number and project details.";
          return;
        }

        statusEl.textContent = "Thank you" + (name ? ", " + name : "") + ". Your enquiry has been received. You can also reach us directly at 7986865095.";
        form.reset();
      });
    }
  }
})();
