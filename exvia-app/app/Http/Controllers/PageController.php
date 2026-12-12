<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PageController extends Controller
{
    /**
     * Clean URL slug → theme HTML file.
     * Home (/) uses index-2.html from resources/theme.
     */
    private const PAGES = [
        'home' => 'index-2.html',
        'index-3' => 'index-3.html',
        'index-3-light' => 'index-3-light.html',
        'index-4' => 'index-4.html',
        'index-5' => 'index-5.html',
        'index-light' => 'index-light.html',
        'about-us' => 'about-us.html',
        'contact-us' => 'contact-us.html',
        'services' => 'services-2.html',
        'services-details' => 'services-details.html',
        'project' => 'project.html',
        'virtual-tour' => 'virtual-tour.html',
        'team' => 'team.html',
        'team-details' => 'team-details.html',
        'blog' => 'blog-with-sidebar.html',
        '404' => '404.html',
    ];

    /**
     * Old theme filenames / alternate slugs → canonical clean path.
     */
    private const REDIRECTS = [
        'services-2' => 'services',
        'services.html' => 'services',
        'blog-with-sidebar' => 'blog',
        'blog-standard' => 'blog',
        'blog-2-colum' => 'blog',
        'blog-3-colum' => 'blog',
        'blog-single' => null, // handled as first post
        'blog-single-with-sidebar' => null,
        'project-details' => null, // handled as first project
        'project-details-2' => null,
    ];

    /**
     * Blog posts: Persian slug → meta. Template is blog-single.html.
     *
     * @var array<string, array{title: string, image?: string}>
     */
    private const POSTS = [
        'نکات-طراحی-غرفه-نمایشگاهی' => [
            'title' => 'نکات طراحی غرفه نمایشگاهی',
            'image' => 'assets/img/blog/v1.jpg',
        ],
        'تفاوت-سازه-نئوپان-و-مکسیما' => [
            'title' => 'تفاوت سازه نئوپان و مکسیما',
            'image' => 'assets/img/blog/v2.jpg',
        ],
        'چگونه-حضور-نمایشگاهی-موثرتری-داشته-باشیم' => [
            'title' => 'چگونه حضور نمایشگاهی مؤثرتری داشته باشیم',
            'image' => 'assets/img/blog/v3.jpg',
        ],
    ];

    /**
     * Projects: Persian slug → meta. Template is project-details.html.
     *
     * @var array<string, array{title: string, image?: string}>
     */
    private const PROJECTS = [
        'دیدگاه' => [
            'title' => 'دیدگاه',
            'image' => 'assets/img/projects/1.jpg',
        ],
        'جهان-با-ما' => [
            'title' => 'جهان با ما',
            'image' => 'assets/img/projects/2.jpg',
        ],
        'هومان' => [
            'title' => 'هومان',
            'image' => 'assets/img/projects/3.jpg',
        ],
        'سرداری' => [
            'title' => 'سرداری',
            'image' => 'assets/img/projects/4.jpg',
        ],
    ];

    private const HOME_ALIASES = [
        'index',
        'index-2',
        'index.html',
        'index-2.html',
    ];

    public function home(): Response
    {
        return $this->renderPage('home');
    }

    public function show(string $page): Response|RedirectResponse
    {
        $slug = trim($page, '/');

        if (in_array($slug, self::HOME_ALIASES, true) || $slug === '') {
            return $this->home();
        }

        if (array_key_exists($slug, self::REDIRECTS)) {
            $target = self::REDIRECTS[$slug];
            if ($target !== null) {
                return redirect()->route('page', ['page' => $target], 301);
            }

            if (in_array($slug, ['project-details', 'project-details-2'], true)) {
                return redirect()->route('project.show', ['slug' => array_key_first(self::PROJECTS)], 301);
            }

            if (in_array($slug, ['blog-single', 'blog-single-with-sidebar'], true)) {
                return redirect()->route('blog.post', ['slug' => array_key_first(self::POSTS)], 301);
            }
        }

        if (! isset(self::PAGES[$slug])) {
            throw new NotFoundHttpException();
        }

        return $this->renderPage($slug);
    }

    public function blogPost(string $slug): Response
    {
        $slug = rawurldecode(trim($slug, '/'));

        if (! isset(self::POSTS[$slug])) {
            throw new NotFoundHttpException();
        }

        return $this->renderPost($slug);
    }

    public function projectDetail(string $slug): Response
    {
        $slug = rawurldecode(trim($slug, '/'));

        if (! isset(self::PROJECTS[$slug])) {
            throw new NotFoundHttpException();
        }

        return $this->renderProject($slug);
    }

    public function legacyHtml(string $file): RedirectResponse
    {
        $name = pathinfo($file, PATHINFO_FILENAME);

        if (in_array($name, ['index', 'index-2'], true)) {
            return redirect()->route('home', [], 301);
        }

        if ($name === 'services-2' || $name === 'services') {
            return redirect()->route('page', ['page' => 'services'], 301);
        }

        if (in_array($name, ['blog-with-sidebar', 'blog-standard', 'blog-2-colum', 'blog-3-colum'], true)) {
            return redirect()->route('page', ['page' => 'blog'], 301);
        }

        if (in_array($name, ['blog-single', 'blog-single-with-sidebar'], true)) {
            $first = array_key_first(self::POSTS);

            return redirect()->route('blog.post', ['slug' => $first], 301);
        }

        if (in_array($name, ['project-details', 'project-details-2'], true)) {
            $first = array_key_first(self::PROJECTS);

            return redirect()->route('project.show', ['slug' => $first], 301);
        }

        if ($name === 'service-details') {
            return redirect()->route('page', ['page' => 'services-details'], 301);
        }

        if (isset(self::PAGES[$name])) {
            return redirect()->route('page', ['page' => $name], 301);
        }

        if (isset(self::REDIRECTS[$name]) && self::REDIRECTS[$name] !== null) {
            return redirect()->route('page', ['page' => self::REDIRECTS[$name]], 301);
        }

        abort(404);
    }

    public function notFound(): Response
    {
        return $this->renderPage('404', 404);
    }

    private function renderPage(string $slug, int $status = 200): Response
    {
        $filename = self::PAGES[$slug] ?? null;
        if (! $filename) {
            throw new NotFoundHttpException();
        }

        $path = resource_path('theme/'.$filename);
        if (! is_file($path)) {
            throw new NotFoundHttpException();
        }

        $html = file_get_contents($path) ?: '';
        $html = $this->applySiteChrome($html);

        if ($slug === 'blog') {
            $html = $this->rewriteBlogListingLinks($html);
        }

        if ($slug === 'project') {
            $html = $this->rewriteProjectListingLinks($html);
        }

        $html = $this->rewrite($html);

        return response($html, $status, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    private function renderPost(string $slug): Response
    {
        $post = self::POSTS[$slug];
        $path = resource_path('theme/blog-single.html');
        if (! is_file($path)) {
            throw new NotFoundHttpException();
        }

        $html = file_get_contents($path) ?: '';
        $html = $this->applySiteChrome($html);
        $html = $this->applyPostContent($html, $post);
        $html = $this->rewrite($html);

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    private function renderProject(string $slug): Response
    {
        $project = self::PROJECTS[$slug];
        $path = resource_path('theme/project-details.html');
        if (! is_file($path)) {
            throw new NotFoundHttpException();
        }

        $html = file_get_contents($path) ?: '';
        $html = $this->applySiteChrome($html);
        $html = $this->applyProjectContent($html, $project);
        $html = $this->rewriteProjectListingLinks($html);
        $html = $this->rewrite($html);

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    /**
     * Use the home page header & footer on every theme page.
     */
    private function applySiteChrome(string $html): string
    {
        $headerPath = resource_path('theme/partials/header.html');
        $footerPath = resource_path('theme/partials/footer.html');

        if (is_file($headerPath)) {
            $header = trim(file_get_contents($headerPath) ?: '');
            if ($header !== '') {
                $replaced = preg_replace('/<header\b[\s\S]*?<\/header>/i', $header, $html, 1);
                if (is_string($replaced)) {
                    $html = $replaced;
                }
            }
        }

        if (is_file($footerPath)) {
            $footer = trim(file_get_contents($footerPath) ?: '');
            if ($footer !== '') {
                $replaced = preg_replace('/<footer\b[\s\S]*?<\/footer>/i', $footer, $html, 1);
                if (is_string($replaced)) {
                    $html = $replaced;
                }
            }
        }

        $html = $this->ensureDarkBody($html);

        return $html;
    }

    /**
     * Force the Exvia dark shell on every page (home already has bg-dark).
     */
    private function ensureDarkBody(string $html): string
    {
        if (preg_match('/<body([^>]*)class=["\']([^"\']*)["\']/i', $html, $m)) {
            $classes = preg_split('/\s+/', trim($m[2])) ?: [];
            foreach (['bg-dark', 'text-light'] as $need) {
                if (! in_array($need, $classes, true)) {
                    $classes[] = $need;
                }
            }
            $classAttr = trim(implode(' ', array_filter($classes)));

            return preg_replace(
                '/<body([^>]*)class=["\'][^"\']*["\']/i',
                '<body$1class="'.$classAttr.'"',
                $html,
                1
            ) ?? $html;
        }

        if (preg_match('/<body\b[^>]*>/i', $html)) {
            return preg_replace(
                '/<body(\b[^>]*)>/i',
                '<body$1 class="bg-dark text-light">',
                $html,
                1
            ) ?? $html;
        }

        // Some theme pages (e.g. 404) omit <body>; inject a dark shell.
        if (preg_match('/<\/head>/i', $html)) {
            $html = preg_replace('/<\/head>/i', '</head><body class="bg-dark text-light">', $html, 1) ?? $html;
        } else {
            $html = preg_replace(
                '/(<link[^>]+style\.css[^>]*>)/i',
                '$1'."\n<body class=\"bg-dark text-light\">",
                $html,
                1
            ) ?? $html;
        }

        if (! preg_match('/<\/body>/i', $html)) {
            if (preg_match('/<\/html>/i', $html)) {
                $html = preg_replace('/<\/html>/i', '</body></html>', $html, 1) ?? $html;
            } else {
                $html .= '</body>';
            }
        }

        return $html;
    }

    /**
     * @param  array{title: string, image?: string}  $post
     */
    private function applyPostContent(string $html, array $post): string
    {
        $title = $post['title'];

        // <title>...</title>
        $html = preg_replace(
            '#<title>.*?</title>#s',
            '<title>'.e($title).' | اکسویا</title>',
            $html,
            1
        ) ?? $html;

        // Breadcrumb / page H1 in theme single (legacy + page-head)
        $html = preg_replace(
            '#(<div class="breadcrumb-area[\s\S]*?<h1>)(.*?)(</h1>)#u',
            '$1'.e($title).'$3',
            $html,
            1
        ) ?? $html;
        $html = preg_replace(
            '#(<h1[^>]*id="exvia-ph-title"[^>]*>)(.*?)(</h1>)#u',
            '$1'.e($title).'$3',
            $html,
            1
        ) ?? $html;

        // Main article heading (first content h1/h2 after blog area if present)
        $html = preg_replace(
            '#(<div class="blog-area[\s\S]*?<h[12][^>]*>)(.*?)(</h[12]>)#u',
            '$1'.e($title).'$3',
            $html,
            1
        ) ?? $html;

        if (! empty($post['image'])) {
            $html = preg_replace(
                '#(src=["\'])assets/img/blog/[^"\']+(["\'])#',
                '$1'.$post['image'].'$2',
                $html,
                1
            ) ?? $html;
        }

        return $html;
    }

    private function rewriteBlogListingLinks(string $html): string
    {
        $slugs = array_keys(self::POSTS);
        $i = 0;

        // Each blog card has several links to blog-single-with-sidebar.html → map in order per card
        return preg_replace_callback(
            '~href=["\']blog-single(?:-with-sidebar)?\.html["\']~',
            function () use (&$i, $slugs) {
                // Advance only for each full card (3 links each: thumb, title, read-more)
                $linkIndex = $i;
                $i++;
                $slug = $slugs[(int) floor($linkIndex / 3)] ?? $slugs[count($slugs) - 1];

                return 'href="'.e(url('/blog/'.$slug)).'"';
            },
            $html
        ) ?? $html;
    }

    /**
     * @param  array{title: string, image?: string}  $project
     */
    private function applyProjectContent(string $html, array $project): string
    {
        $title = $project['title'];

        $html = preg_replace(
            '#<title>.*?</title>#s',
            '<title>'.e($title).' | اکسویا</title>',
            $html,
            1
        ) ?? $html;

        $html = preg_replace(
            '#(<div class="breadcrumb-area[\s\S]*?<h1>)(.*?)(</h1>)#u',
            '$1'.e($title).'$3',
            $html,
            1
        ) ?? $html;
        $html = preg_replace(
            '#(<h1[^>]*id="exvia-ph-title"[^>]*>)(.*?)(</h1>)#u',
            '$1'.e($title).'$3',
            $html,
            1
        ) ?? $html;

        if (! empty($project['image'])) {
            $html = preg_replace(
                '#(src=["\'])assets/img/projects/[^"\']+(["\'])#',
                '$1'.$project['image'].'$2',
                $html,
                1
            ) ?? $html;
        }

        return $html;
    }

    private function rewriteProjectListingLinks(string $html): string
    {
        $slugs = array_keys(self::PROJECTS);
        $i = 0;

        // Each portfolio card has 2 links to project-details.html (title + button)
        return preg_replace_callback(
            '~href=["\']project-details(?:-2)?\.html["\']~',
            function () use (&$i, $slugs) {
                $linkIndex = $i;
                $i++;
                $slug = $slugs[(int) floor($linkIndex / 2)] ?? $slugs[count($slugs) - 1];

                return 'href="'.e(url('/projects/'.$slug)).'"';
            },
            $html
        ) ?? $html;
    }

    private function transformPageHead(string $html): string
    {
        return preg_replace_callback(
            '#<!--\s*Start Breadcrumb[\s\S]*?<!--\s*End Breadcrumb\s*-->#u',
            function (array $m) {
                $block = $m[0];

                if (! preg_match('#<h1[^>]*>(.*?)</h1>#us', $block, $hm)) {
                    return $m[0];
                }

                $title = trim(html_entity_decode(strip_tags($hm[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

                $crumbsHtml = '';
                if (preg_match('#<ol class="breadcrumb"[^>]*>(.*?)</ol>#us', $block, $om)) {
                    preg_match_all('#<li([^>]*)>(.*?)</li>#us', $om[1], $lis, PREG_SET_ORDER);
                    $count = count($lis);

                    foreach ($lis as $i => $li) {
                        $attrs = $li[1];
                        $inner = $li[2];
                        $isCurrent = str_contains($attrs, 'active') || $i === $count - 1;
                        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');

                        if ($i > 0) {
                            $crumbsHtml .= '<li class="exvia-page-head__sep" aria-hidden="true">/</li>';
                        }

                        if ($isCurrent) {
                            $crumbsHtml .= '<li class="exvia-page-head__crumb exvia-page-head__crumb--current">'
                                .'<span aria-current="page">'.e($text).'</span></li>';
                        } else {
                            $href = '/';
                            $isHome = $i === 0 || str_contains($text, 'خانه');
                            if (! $isHome && preg_match('#href=["\']([^"\']+)["\']#', $inner, $ah)) {
                                $href = $ah[1];
                            }
                            $crumbsHtml .= '<li class="exvia-page-head__crumb">'
                                .'<a href="'.e($href).'"><span>'.e($text).'</span></a></li>';
                        }
                    }
                }

                return '<header class="exvia-page-head" aria-labelledby="exvia-ph-title" dir="rtl">'
                    .'<div class="exvia-page-head__shell">'
                    .'<span class="exvia-page-head__edge" aria-hidden="true"></span>'
                    .'<span class="exvia-page-head__wash" aria-hidden="true"></span>'
                    .'<div class="exvia-page-head__inner">'
                    .'<h1 id="exvia-ph-title" class="exvia-page-head__title">'.e($title).'</h1>'
                    .'<nav class="exvia-page-head__nav" aria-label="مسیر راهنما">'
                    .'<ol class="exvia-page-head__crumbs">'.$crumbsHtml.'</ol>'
                    .'</nav>'
                    .'</div></div></header>';
            },
            $html
        ) ?? $html;
    }

    private function rewrite(string $html): string
    {
        $asset = static fn (string $path) => asset(ltrim($path, '/'));

        $html = $this->transformPageHead($html);

        $html = preg_replace(
            '#(href=["\'])style\.css(["\'])#',
            '$1'.e($asset('style.css')).'?v=exvia-mobile-header-promo$2',
            $html
        ) ?? $html;

        // Prefer Exvia mark for favicon links in theme HTML
        $html = preg_replace(
            '#assets/img/favicon\.png#',
            'assets/img/exvia-mark.png',
            $html
        ) ?? $html;

        $html = preg_replace_callback(
            '#\b(href|src|poster|data-src)=["\'](assets/[^"\']+)["\']#',
            static function (array $m) use ($asset) {
                $url = $asset($m[2]);
                if (str_ends_with($m[2], 'exvia-mark.png') || str_ends_with($m[2], 'exvia-logo.png')) {
                    $url .= '?v=exvia-brand';
                }
                if (str_ends_with($m[2], 'main.js')) {
                    $url .= '?v=exvia-parallax-scope';
                }

                return $m[1].'="'.e($url).'"';
            },
            $html
        ) ?? $html;

        $html = preg_replace_callback(
            '#url\(\s*[\'"]?(assets/[^\'")\s]+)[\'"]?\s*\)#',
            static function (array $m) use ($asset) {
                return 'url('.e($asset($m[1])).')';
            },
            $html
        ) ?? $html;

        // Absolute asset URLs inside JSON-LD (VideoObject etc.)
        $html = preg_replace_callback(
            '#(<script type="application/ld\+json">)(.*?)(</script>)#s',
            static function (array $m) use ($asset) {
                $json = preg_replace_callback(
                    '#"(assets/[^"]+)"#',
                    static fn (array $x) => '"'.e($asset($x[1])).'"',
                    $m[2]
                ) ?? $m[2];

                return $m[1].$json.$m[3];
            },
            $html
        ) ?? $html;

        $html = preg_replace_callback(
            '~\bhref=["\']([^"\']+\.html)(#[^"\']*)?["\']~',
            function (array $m) {
                $file = basename(parse_url($m[1], PHP_URL_PATH) ?: $m[1]);
                $hash = $m[2] ?? '';
                $name = pathinfo($file, PATHINFO_FILENAME);

                if (in_array($name, ['index', 'index-2'], true)) {
                    return 'href="'.e(url('/').$hash).'"';
                }

                if ($name === 'service-details') {
                    $name = 'services-details';
                }

                if ($name === 'services-2' || $name === 'services') {
                    return 'href="'.e(url('/services').$hash).'"';
                }

                if (in_array($name, ['blog-with-sidebar', 'blog-standard', 'blog-2-colum', 'blog-3-colum'], true)) {
                    return 'href="'.e(url('/blog').$hash).'"';
                }

                if (in_array($name, ['blog-single', 'blog-single-with-sidebar'], true)) {
                    $first = array_key_first(self::POSTS);

                    return 'href="'.e(url('/blog/'.$first).$hash).'"';
                }

                if (in_array($name, ['project-details', 'project-details-2'], true)) {
                    $first = array_key_first(self::PROJECTS);

                    return 'href="'.e(url('/projects/'.$first).$hash).'"';
                }

                if (isset(self::PAGES[$name])) {
                    return 'href="'.e(url('/'.$name).$hash).'"';
                }

                return 'href="'.e(url('/').$hash).'"';
            },
            $html
        ) ?? $html;

        return $html;
    }
}
