/* Exvia — home page motion. Uses the local GSAP, ScrollTrigger and Lenis files. */
(function () {
  "use strict";

  var root = document.documentElement;
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var hasGsap = typeof window.gsap !== "undefined" && typeof window.ScrollTrigger !== "undefined";
  var animate = hasGsap && !reduceMotion;
  var isRtl = root.getAttribute("dir") === "rtl";
  var lenis = null;

  /* ---------- Navigation: hide on scroll down, show on scroll up ---------- */
  var nav = document.getElementById("site-nav");
  var toggle = document.querySelector("[data-nav-toggle]");
  var lastY = window.scrollY || 0;

  function setMenu(open) {
    if (!nav || !toggle) return;
    nav.classList.toggle("is-open", open);
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
  }

  function onScroll() {
    if (!nav) return;
    var y = window.scrollY || 0;
    nav.classList.toggle("is-scrolled", y > 24);

    var delta = y - lastY;
    if (Math.abs(delta) < 6) return;
    var menuOpen = nav.classList.contains("is-open");
    nav.classList.toggle("is-hidden", delta > 0 && y > 160 && !menuOpen);
    lastY = y;
  }

  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  if (toggle) {
    toggle.addEventListener("click", function () {
      setMenu(!nav.classList.contains("is-open"));
    });
  }

  /* In-page links: close the menu, and scroll with Lenis when it is running. */
  document.addEventListener("click", function (event) {
    var link = event.target.closest ? event.target.closest('a[href^="#"]') : null;
    if (!link) return;
    var target = document.getElementById(link.getAttribute("href").slice(1));
    if (!target) return;
    setMenu(false);
    if (lenis) {
      event.preventDefault();
      lenis.scrollTo(target);
    }
  });

  /* Without animation the page is fully usable as plain HTML and CSS. */
  if (!animate) {
    root.classList.remove("motion");
    window.exviaReady = true;
    return;
  }

  var gsap = window.gsap;
  var ScrollTrigger = window.ScrollTrigger;

  gsap.registerPlugin(ScrollTrigger);
  gsap.defaults({ ease: "power3.out", duration: 0.9 });
  ScrollTrigger.config({ ignoreMobileResize: true });

  /* ---------- Smooth scrolling (mouse / trackpad only; touch keeps native scrolling) ---------- */
  var finePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  if (finePointer && typeof window.Lenis === "function") {
    lenis = new window.Lenis();
    lenis.on("scroll", ScrollTrigger.update);
    gsap.ticker.add(function (time) {
      lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);
  }

  /* ---------- Helpers ---------- */

  /* Wrap every word of an element in <span class="{outer}"><span class="{inner}">. Returns the inner spans. */
  function wrapWords(el, outerClass, innerClass) {
    var words = el.textContent.trim().split(/\s+/);
    var spans = [];
    el.textContent = "";
    words.forEach(function (word, index) {
      if (index) el.appendChild(document.createTextNode(" "));
      var outer = document.createElement("span");
      outer.className = outerClass;
      var target = outer;
      if (innerClass) {
        target = document.createElement("span");
        target.className = innerClass;
        outer.appendChild(target);
      }
      target.textContent = word;
      el.appendChild(outer);
      spans.push(target);
    });
    return spans;
  }

  /* After a reveal, hand the element back to CSS so hover transforms keep working. */
  function settle() {
    var targets = this.targets();
    targets.forEach(function (el) {
      el.classList.add("is-in");
    });
    gsap.set(targets, { clearProps: "opacity,transform,clipPath" });
  }

  /* Split headlines now so the page never shows them unmasked. */
  var maskedHeadlines = gsap.utils.toArray("[data-mask]").map(function (el) {
    var words = wrapWords(el, "mask", "mask-in");
    gsap.set(words, { y: 0, yPercent: 115 });
    el.classList.add("is-split");
    return { el: el, words: words };
  });

  /* ---------- Hero: slow zoom on the photo, masked headline, then the rest ---------- */
  var intro = gsap.timeline();
  intro.to(".hero-img", { scale: 1, duration: 6, ease: "power1.out" }, 0);
  maskedHeadlines.forEach(function (item) {
    if (item.el.closest(".hero")) {
      intro.to(item.words, { yPercent: 0, duration: 1, stagger: 0.07 }, 0.2);
    }
  });
  intro.to(".hero [data-fade]", { opacity: 1, y: 0, stagger: 0.12, onComplete: settle }, 0.8);

  /* soft parallax as the hero scrolls away */
  gsap.to(".hero-media", {
    yPercent: 12,
    ease: "none",
    scrollTrigger: { trigger: ".hero", start: "top top", end: "bottom top", scrub: true },
  });

  /* ---------- Marquee (runs only while on screen) ---------- */
  gsap.utils.toArray("[data-marquee]").forEach(function (track) {
    gsap.to(track, {
      xPercent: -50,
      ease: "none",
      duration: 40,
      repeat: -1,
      scrollTrigger: {
        trigger: track,
        start: "top bottom",
        end: "bottom top",
        toggleActions: "play pause resume pause",
      },
    });
  });

  /* ---------- Statement: words light up with scroll ---------- */
  var statement = document.querySelector("[data-statement]");
  if (statement) {
    gsap.to(wrapWords(statement, "word"), {
      opacity: 1,
      ease: "none",
      duration: 0.3,
      stagger: 0.1,
      scrollTrigger: { trigger: statement, start: "top 78%", end: "bottom 42%", scrub: 0.5 },
    });
  }

  /* ---------- Headline masks and fade-ups on scroll ---------- */
  maskedHeadlines.forEach(function (item) {
    if (item.el.closest(".hero")) return;
    gsap.to(item.words, {
      yPercent: 0,
      duration: 1,
      stagger: 0.07,
      scrollTrigger: { trigger: item.el, start: "top 86%", once: true },
    });
  });

  gsap.utils.toArray(".reveal").forEach(function (el) {
    gsap.to(el, {
      opacity: 1,
      y: 0,
      onComplete: settle,
      scrollTrigger: { trigger: el, start: "top 90%", once: true },
    });
  });

  /* ---------- Photo reveal: clip-path wipe + the photo easing back from a slight zoom ---------- */
  function revealMedia(frames, trigger, stagger) {
    if (!frames.length) return;
    var photos = frames
      .map(function (frame) {
        return frame.querySelector(".media-img, .media-empty");
      })
      .filter(Boolean);

    var tl = gsap.timeline({ scrollTrigger: { trigger: trigger, start: "top 86%", once: true } });
    tl.fromTo(
      frames,
      { clipPath: "inset(100% 0% 0% 0%)" },
      { clipPath: "inset(0% 0% 0% 0%)", duration: 1.3, ease: "power3.inOut", stagger: stagger, onComplete: settle },
      0
    );
    tl.fromTo(photos, { scale: 1.2 }, { scale: 1, duration: 1.7, stagger: stagger }, 0);
  }

  gsap.utils.toArray(".process-media").forEach(function (frame) {
    revealMedia([frame], frame, 0);
  });
  revealMedia(gsap.utils.toArray(".project-card"), "[data-projects-viewport]", 0.08);

  /* ---------- Count-up numbers ---------- */
  gsap.utils.toArray("[data-count]").forEach(function (el) {
    var target = parseFloat(el.getAttribute("data-count")) || 0;
    var suffix = el.getAttribute("data-suffix") || "";
    var counter = { value: 0 };

    function render() {
      el.textContent = Math.round(counter.value).toLocaleString("fa-IR") + suffix;
    }

    render();
    gsap.to(counter, {
      value: target,
      duration: 1.6,
      onUpdate: render,
      scrollTrigger: { trigger: el, start: "top 90%", once: true },
    });
  });

  /* ---------- CTA: slow drift on the blueprint lines ---------- */
  gsap.utils.toArray("[data-grid]").forEach(function (grid) {
    gsap.fromTo(
      grid,
      { yPercent: -5 },
      {
        yPercent: 5,
        ease: "none",
        scrollTrigger: { trigger: grid.parentNode, start: "top bottom", end: "bottom top", scrub: true },
      }
    );
  });

  /* ---------- Layout-dependent motion ---------- */
  var mm = gsap.matchMedia();
  var scrub = lenis ? true : 0.6;

  /* Desktop: pinned process steps and pinned horizontal project gallery. */
  mm.add("(min-width: 992px)", function () {
    root.classList.add("has-pin");

    var steps = gsap.utils.toArray(".process-item");
    var progressBar = document.querySelector("[data-process-progress]");
    var current = -1;

    function showStep(index) {
      if (index === current) return;
      current = index;
      steps.forEach(function (step, i) {
        step.classList.toggle("is-active", i === index);
      });
    }

    if (steps.length) {
      showStep(0);
      var processTl = gsap.timeline({ defaults: { ease: "none" } });
      if (progressBar) processTl.fromTo(progressBar, { scaleX: 0 }, { scaleX: 1 }, 0);
      processTl.fromTo("[data-parallax]", { yPercent: -4 }, { yPercent: 4 }, 0);

      ScrollTrigger.create({
        animation: processTl,
        trigger: ".process-pin",
        start: "top top",
        end: function () {
          return "+=" + Math.round(window.innerHeight * 3);
        },
        pin: true,
        scrub: scrub,
        anticipatePin: 1,
        invalidateOnRefresh: true,
        refreshPriority: 2,
        onUpdate: function (self) {
          showStep(Math.min(steps.length - 1, Math.floor(self.progress * steps.length)));
        },
      });
    }

    var viewport = document.querySelector("[data-projects-viewport]");
    var track = document.querySelector("[data-projects-track]");
    if (viewport && track) {
      viewport.scrollLeft = 0;

      /* how far the track must travel so the last card lines up with the page gutter */
      var travel = function () {
        var style = window.getComputedStyle(viewport);
        var visible = viewport.clientWidth - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight);
        return Math.max(0, track.offsetWidth - visible);
      };

      gsap.to(track, {
        x: function () {
          return (isRtl ? 1 : -1) * travel();
        },
        ease: "none",
        scrollTrigger: {
          trigger: ".projects-pin",
          start: "top top",
          end: function () {
            return "+=" + travel();
          },
          pin: true,
          scrub: scrub,
          anticipatePin: 1,
          invalidateOnRefresh: true,
          refreshPriority: 1,
        },
      });
    }

    return function () {
      root.classList.remove("has-pin");
      showStep(0);
    };
  });

  /* Mobile / tablet: no pinning; photos just drift a little as they pass. */
  mm.add("(max-width: 991.98px)", function () {
    gsap.utils.toArray("[data-parallax]").forEach(function (layer) {
      gsap.fromTo(
        layer,
        { yPercent: -5 },
        {
          yPercent: 5,
          ease: "none",
          scrollTrigger: { trigger: layer.closest(".media"), start: "top bottom", end: "bottom top", scrub: true },
        }
      );
    });
  });

  /* ---------- Keep scroll positions correct once photos and fonts have loaded ---------- */
  var refreshTimer = 0;
  function queueRefresh() {
    window.clearTimeout(refreshTimer);
    refreshTimer = window.setTimeout(function () {
      ScrollTrigger.refresh();
    }, 150);
  }

  gsap.utils.toArray("img").forEach(function (img) {
    if (!img.complete) img.addEventListener("load", queueRefresh, { once: true });
  });
  window.addEventListener("load", queueRefresh);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(queueRefresh);

  window.exviaReady = true;
})();
