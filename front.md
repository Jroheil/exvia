# Exvia (اکسویا) — Home Page, Phase 1 (Frontend only) — v2

## Business
Exvia is an **exhibition booth design & construction company (غرفه‌سازی نمایشگاهی)**. The site must make a visitor feel: "these people turn an empty floor into a stunning stand."

## Core concept: "From empty floor to finished booth"
The whole page is one scroll story. A minimal **isometric booth drawn in inline SVG** is built step by step as the user scrolls:
floor outline → walls rise → logo panel → lighting → people/products appear.
Everything else on the page supports this story. Make it feel like an Apple product page, but about stands.

## Scope (strict)
- Home page only: `GET /` → Blade view. No backend, no forms, no DB, no extra pages or packages.
- CTA buttons only scroll to an anchor or use `mailto:` / `tel:` placeholders.
- **This is a revision of the existing app. Edit the current project, don't recreate it.** Remove the previous generic hero/sections and replace them with the sections below.

## Stack and rules
- Laravel (Blade only), HTML, CSS, Bootstrap 5.3 RTL (grid/utilities only), vanilla JS, GSAP + ScrollTrigger.
- No Docker, no Vite, no npm. Plain files in `public/assets/{css,js,fonts,img}`.
- Everything local: no CDN, no Google Fonts. Font: Vazirmatn (local woff2).
- Persian, RTL.

## Visual direction
- Palette: near-black `#0b0b0c`, off-white `#f5f5f3`, mid-gray, and ONE accent (`--accent`, default warm orange `#ff5a1f`) used sparingly (lines, highlights, buttons).
- Huge Persian headlines, generous whitespace, thin 1px lines, blueprint/technical-drawing feel (fine grid lines, dimension marks, small labels like "۶×۳ m").
- Alternate dark and light sections for rhythm.
- Graphics are real SVG illustrations (isometric booths, blueprint lines, wireframes), NOT plain gradients or empty boxes.

## Sections (in order)
1. **Hero (dark)** — headline like «فضای خالی را به غرفه‌ای فراموش‌نشدنی تبدیل می‌کنیم»; below it the isometric booth SVG draws itself on load (stroke-dashoffset line drawing, then fills in). Subtle floating dimension labels. One CTA.
2. **Statement (light)** — one big sentence revealing word by word on scroll.
3. **Process (dark, pinned)** — pinned section with 4 steps: طرح اولیه (blueprint) → طراحی سه‌بعدی (wireframe/render) → ساخت (construction) → نصب و اجرا (finished booth). The same SVG booth morphs/changes style per step as the user scrolls (scrub). Step number and title change on the side.
4. **Services (light)** — 5 items in a clean list/grid with line icons (inline SVG): طراحی غرفه، ساخت و اجرا، چاپ و گرافیک نمایشگاهی، نورپردازی و دکور، نصب و جمع‌آوری. Hover reveals a short description.
5. **Projects (dark, horizontal scroll)** — pinned horizontal scroll gallery of 6 project cards. Each card has an image slot. **Use `public/assets/img/projects/p1.jpg … p6.jpg` if present; otherwise render a different SVG isometric booth variation (different shape/accent) as fallback.** Card shows project name, exhibition name (placeholder), size in m².
6. **Numbers (light)** — 4 big stats with count-up (e.g. پروژه، نمایشگاه، متر مربع، سال تجربه) with placeholder values.
7. **CTA (dark)** — huge headline «غرفه بعدی‌تان را با هم بسازیم», one button.
8. **Footer** — minimal: logo "EXVIA", links, placeholder phone/email, copyright.

## Navigation
Sticky, translucent with backdrop blur: text logo "EXVIA", 4 anchor links, one CTA. Hides on scroll down, shows on scroll up.

## Motion (GSAP + ScrollTrigger only)
- SVG line-drawing for the hero booth, scrub-based build-up in Process, pinned horizontal scroll for Projects.
- Word/line mask reveals for big headlines, count-up numbers, soft parallax on background grid lines, marquee-style slow moving text strip between sections (e.g. "DESIGN · BUILD · INSTALL").
- Smooth easing (`power3.out`), short durations. Respect `prefers-reduced-motion`.
- No video, no WebGL, no heavy libraries.

## Responsive
- Mobile: disable pinned horizontal scroll (use normal swipeable cards), keep the hero SVG and simpler reveals.

## Definition of done
- `php artisan serve` shows the full page, no console errors, no external requests.
- It looks like a premium booth-builder brand, not a generic template.