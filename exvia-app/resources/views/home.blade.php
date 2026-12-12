@php
    // Cache-busted URL for our own files, so edits show up without a hard refresh.
    $versioned = fn (string $path) => asset($path).'?v='.(@filemtime(public_path($path)) ?: 1);
    $heroFile = public_path('assets/img/hero.webp');

    $steps = [
        ['num' => '۰۱', 'title' => 'طرح اولیه', 'text' => 'نقشه و ابعاد روی کاغذ — خط‌کشی دقیق فضای غرفه.', 'file' => 'detail1.webp'],
        ['num' => '۰۲', 'title' => 'طراحی سه‌بعدی', 'text' => 'وایرفریم و حجم؛ ساختار دیوارها و دید مخاطب.', 'file' => 'detail2.webp'],
        ['num' => '۰۳', 'title' => 'ساخت', 'text' => 'اجرای سازه، پنل‌ها و جزئیات در کارگاه.', 'file' => 'detail3.webp'],
        ['num' => '۰۴', 'title' => 'نصب و اجرا', 'text' => 'غرفهٔ تمام‌شده روی کف سالن — نور، گرافیک، حضور.', 'file' => 'hero.webp'],
    ];

    $services = [
        ['title' => 'طراحی غرفه', 'text' => 'کانسپت، پلان و دید سه‌بعدی متناسب با برند و فضای سالن.', 'icon' => '<path d="M8 28 L20 8 L32 28 Z"/><path d="M14 28h12"/>'],
        ['title' => 'ساخت و اجرا', 'text' => 'تولید سازه و پنل در کارگاه، با کنترل کیفیت قبل از ارسال.', 'icon' => '<rect x="8" y="10" width="24" height="20"/><path d="M8 16h24M16 10v20"/>'],
        ['title' => 'چاپ و گرافیک نمایشگاهی', 'text' => 'دیوارگرافیک، لایت‌باکس و هویت بصری روی سطح غرفه.', 'icon' => '<rect x="6" y="10" width="28" height="20" rx="2"/><circle cx="20" cy="20" r="5"/>'],
        ['title' => 'نورپردازی و دکور', 'text' => 'نور تاکیدی، اسپات و المان‌های دکوراتیو برای جذب نگاه.', 'icon' => '<path d="M20 6v8M12 28h16"/><path d="M14 18 L20 14 L26 18 L24 28 H16 Z"/>'],
        ['title' => 'نصب و جمع‌آوری', 'text' => 'تیم نصب در محل نمایشگاه و جمع‌آوری تمیز پس از رویداد.', 'icon' => '<path d="M10 28 V12 h20 v16"/><path d="M6 28h28M14 20h12"/>'],
    ];

    $projects = [
        ['name' => 'غرفهٔ نوا', 'fair' => 'نمایشگاه صنعت تهران', 'size' => '۳۶ m²', 'file' => 'projects/p1.webp'],
        ['name' => 'غرفهٔ پارس‌تک', 'fair' => 'ایران‌هلث', 'size' => '۴۸ m²', 'file' => 'projects/p2.webp'],
        ['name' => 'غرفهٔ زرین', 'fair' => 'اگروفود', 'size' => '۲۴ m²', 'file' => 'projects/p3.webp'],
        ['name' => 'غرفهٔ آتیه', 'fair' => 'خودرو تهران', 'size' => '۶۰ m²', 'file' => 'projects/p4.webp'],
        ['name' => 'غرفهٔ سپهر', 'fair' => 'الکامپ', 'size' => '۳۰ m²', 'file' => 'projects/p5.webp'],
        ['name' => 'غرفهٔ رایان', 'fair' => 'نفت و گاز', 'size' => '۴۲ m²', 'file' => 'projects/p6.webp'],
    ];

    $stats = [
        ['count' => 180, 'suffix' => '+', 'text' => '۱۸۰+', 'label' => 'پروژه'],
        ['count' => 45, 'suffix' => '+', 'text' => '۴۵+', 'label' => 'نمایشگاه'],
        ['count' => 12000, 'suffix' => '+', 'text' => '۱۲٬۰۰۰+', 'label' => 'متر مربع'],
        ['count' => 12, 'suffix' => '', 'text' => '۱۲', 'label' => 'سال تجربه'],
    ];
@endphp
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="اکسویا — غرفه‌سازی نمایشگاهی؛ از کف خالی تا غرفهٔ فراموش‌نشدنی">
    <title>EXVIA — اکسویا | غرفه‌سازی نمایشگاهی</title>

    {{-- Hidden-before-reveal states only apply while this class is set; it is dropped if the scripts never start. --}}
    <script>
        (function (root) {
            if (window.matchMedia && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                root.classList.add('motion');
                setTimeout(function () {
                    if (!window.exviaReady) root.classList.remove('motion');
                }, 4000);
            }
        })(document.documentElement);
    </script>

    <link rel="preload" as="font" type="font/woff2" href="{{ asset('assets/fonts/Vazirmatn-Variable.woff2') }}" crossorigin>
    @if (is_file($heroFile))
        <link rel="preload" as="image" type="image/webp" href="{{ asset('assets/img/hero.webp') }}?v={{ filemtime($heroFile) }}" fetchpriority="high">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ $versioned('assets/css/app.css') }}">

    <script defer src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script defer src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script defer src="{{ asset('assets/js/lenis.min.js') }}"></script>
    <script defer src="{{ $versioned('assets/js/app.js') }}"></script>
</head>
<body>
    @include('partials.nav')

    <main>
        {{-- 1. Hero (dark) --}}
        <section class="hero" id="hero">
            <div class="hero-media">
                @include('partials.media', ['file' => 'hero.webp', 'alt' => '', 'class' => 'hero-img', 'eager' => true])
            </div>
            <div class="hero-shade" aria-hidden="true"></div>
            <div class="container-xxl hero-inner">
                <h1 class="hero-title" data-mask>فضای خالی را به غرفه‌ای فراموش‌نشدنی تبدیل می‌کنیم</h1>
                <p class="hero-sub" data-fade>از طرح اولیه تا نصب در سالن — طراحی، ساخت و اجرای غرفهٔ نمایشگاهی.</p>
                <a class="btn-accent" href="#cta" data-fade>درخواست مشاوره</a>
            </div>
        </section>

        <div class="marquee section-dark" aria-hidden="true">
            <div class="marquee-track" data-marquee>
                <span>DESIGN · BUILD · INSTALL · DESIGN · BUILD · INSTALL · DESIGN · BUILD · INSTALL · </span>
                <span>DESIGN · BUILD · INSTALL · DESIGN · BUILD · INSTALL · DESIGN · BUILD · INSTALL · </span>
            </div>
        </div>

        {{-- 2. Statement (light) --}}
        <section class="section statement section-light" id="statement">
            <div class="container-xxl">
                <p class="statement-text" data-statement>کف خالی سالن را می‌گیریم و به غرفه‌ای تبدیل می‌کنیم که مخاطب همان‌جا می‌ایستد.</p>
            </div>
        </section>

        {{-- 3. Process (dark, pinned on desktop) --}}
        <section class="process section-dark" id="process">
            <div class="process-pin">
                <div class="container-xxl">
                    <div class="process-head">
                        <h2 class="eyebrow">فرآیند</h2>
                        <div class="process-progress" aria-hidden="true"><span data-process-progress></span></div>
                    </div>
                    <ol class="process-list">
                        @foreach ($steps as $step)
                            <li class="process-item @if ($loop->first) is-active @endif">
                                <div class="process-text">
                                    <span class="step-num">{{ $step['num'] }}</span>
                                    <h3>{{ $step['title'] }}</h3>
                                    <p>{{ $step['text'] }}</p>
                                </div>
                                <div class="media process-media" data-reveal-img>
                                    <div class="media-zoom">
                                        <div class="media-shift" data-parallax>
                                            @include('partials.media', ['file' => $step['file'], 'alt' => $step['title']])
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        {{-- 4. Services (light) --}}
        <section class="section services section-light" id="services">
            <div class="container-xxl">
                <div class="section-head">
                    <h2 data-mask>خدمات</h2>
                    <p class="reveal">همه‌چیز برای یک غرفهٔ کامل در نمایشگاه.</p>
                </div>
                <ul class="service-list">
                    @foreach ($services as $service)
                        <li class="service-item reveal" tabindex="0">
                            <span class="service-icon" aria-hidden="true">
                                <svg viewBox="0 0 40 40" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">{!! $service['icon'] !!}</svg>
                            </span>
                            <h3>{{ $service['title'] }}</h3>
                            <p class="service-desc">{{ $service['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- 5. Projects (dark, horizontal scroll on desktop, swipe on mobile) --}}
        <section class="projects section-dark" id="projects">
            <div class="projects-pin">
                <div class="container-xxl section-head">
                    <h2 data-mask>پروژه‌ها</h2>
                    <p class="reveal">نمونه‌هایی از غرفه‌هایی که از کف خالی ساخته شدند.</p>
                </div>
                <div class="projects-viewport" data-projects-viewport>
                    <div class="projects-track" data-projects-track>
                        @foreach ($projects as $project)
                            <article class="project-card" data-reveal-img>
                                <div class="media-zoom">
                                    @include('partials.media', ['file' => $project['file'], 'alt' => $project['name']])
                                </div>
                                <div class="project-meta">
                                    <h3>{{ $project['name'] }}</h3>
                                    <p>{{ $project['fair'] }}</p>
                                    <span class="project-size">{{ $project['size'] }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- 6. Numbers (light) --}}
        <section class="section numbers section-light" id="numbers">
            <div class="container-xxl">
                <div class="row g-4 gy-5">
                    @foreach ($stats as $stat)
                        <div class="col-6 col-md-3">
                            <div class="stat reveal">
                                <span class="stat-value" data-count="{{ $stat['count'] }}" data-suffix="{{ $stat['suffix'] }}">{{ $stat['text'] }}</span>
                                <span class="stat-label">{{ $stat['label'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 7. CTA (dark) --}}
        <section class="section cta-section section-dark" id="cta">
            <div class="blueprint-grid" aria-hidden="true" data-grid></div>
            <div class="container-xxl cta-inner">
                <h2 data-mask>غرفه بعدی‌تان را با هم بسازیم</h2>
                <a class="btn-accent reveal" href="mailto:hello@exvia.ir">hello@exvia.ir</a>
            </div>
        </section>
    </main>

    @include('partials.footer')

    {{-- Mobile only: one-tap call --}}
    <a class="call-fab" href="tel:+982100000000" aria-label="تماس تلفنی با اکسویا">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>
        <span>تماس</span>
    </a>
</body>
</html>
