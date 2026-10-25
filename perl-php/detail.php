<?php
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/posts.php';
require_once __DIR__ . '/../lib/Parsedown.php';

// Keep in sync with index.php.
define('POSTS_DIR', __DIR__ . '/posts');

const SERIES_TITLE = 'From Perl to PHP: Tracing the Roots';
const SERIES_URL   = 'https://puhirek.com/perl-php/';

$slug = isset($_GET['slug']) ? (string) $_GET['slug'] : '';
$post = load_post(POSTS_DIR, $slug);

if ($post === null) {
    http_response_code(404);
    $page_title   = 'Article not found';
    $page_desc    = 'The article you are looking for does not exist.';
    $html_content = '<p>The article you are looking for does not exist. '
        . '<a href="/perl-php/">Return to the series index</a>.</p>';
    $canonical    = SERIES_URL;
    $neighbours   = ['prev' => null, 'next' => null];
} else {
    $Parsedown    = new Parsedown();
    $page_title   = $post['title'];
    $page_desc    = $post['excerpt'] !== '' ? $post['excerpt'] : $page_title;
    $html_content = $Parsedown->text($post['body']);
    $canonical    = SERIES_URL . 'detail.php?slug=' . urlencode($post['slug']);
    $neighbours   = post_neighbours(get_posts(POSTS_DIR), $post['slug']);
}

/** Shorthand for escaping output. */
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3ZRGNE3RV3"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-3ZRGNE3RV3');
    </script>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <title><?php echo e($page_title); ?> | <?php echo SERIES_TITLE; ?></title>
    <meta name="description" content="<?php echo e($page_desc); ?>" />
    <meta name="author" content="Shuta Saito" />
    <link rel="canonical" href="<?php echo e($canonical); ?>" />
    <?php if ($post === null): ?>
        <meta name="robots" content="noindex" />
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Puhirek" />
    <meta property="og:title" content="<?php echo e($page_title); ?>" />
    <meta property="og:description" content="<?php echo e($page_desc); ?>" />
    <meta property="og:url" content="<?php echo e($canonical); ?>" />
    <meta property="og:image" content="https://puhirek.com/assets/puhirek-mark-1024.png" />
    <meta name="twitter:card" content="summary" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/favicon.ico" />
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png" />
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png" />

    <!-- Bootstrap icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" type="text/css" />
    <!-- Google fonts -->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css" />
    <!-- Core theme CSS (includes Bootstrap) -->
    <link href="/css/styles.css" rel="stylesheet" />

    <?php if ($post !== null): ?>
        <!-- Structured data -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@graph": [
                {
                    "@type": "WebSite",
                    "@id": "https://puhirek.com/#website",
                    "url": "https://puhirek.com/",
                    "name": "Puhirek",
                    "publisher": { "@id": "https://puhirek.com/#person" }
                },
                {
                    "@type": "Person",
                    "@id": "https://puhirek.com/#person",
                    "name": "Shuta Saito",
                    "url": "https://puhirek.com/",
                    "jobTitle": "Backend and Infrastructure Engineer",
                    "sameAs": ["https://www.linkedin.com/in/shutasaito"]
                },
                {
                    "@type": "Article",
                    "@id": <?php echo json_encode($canonical . '#article', JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
                    "headline": <?php echo json_encode($page_title, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
                    "description": <?php echo json_encode($page_desc, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
                    "datePublished": "<?php echo $post['published']; ?>",
                    "dateModified": "<?php echo $post['published']; ?>",
                    "inLanguage": "en",
                    "mainEntityOfPage": <?php echo json_encode($canonical, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
                    "author": { "@id": "https://puhirek.com/#person" },
                    "publisher": { "@id": "https://puhirek.com/#person" },
                    "isPartOf": {
                        "@type": "CollectionPage",
                        "@id": "<?php echo SERIES_URL; ?>#webpage",
                        "name": <?php echo json_encode(SERIES_TITLE, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
                    }
                },
                {
                    "@type": "BreadcrumbList",
                    "itemListElement": [
                        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://puhirek.com/" },
                        { "@type": "ListItem", "position": 2, "name": <?php echo json_encode(SERIES_TITLE, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>, "item": "<?php echo SERIES_URL; ?>" },
                        { "@type": "ListItem", "position": 3, "name": <?php echo json_encode($page_title, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>, "item": <?php echo json_encode($canonical, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?> }
                    ]
                }
            ]
        }
        </script>
    <?php endif; ?>

    <style>
        /* Markdown body styling — framework independent, safe to reuse as-is. */
        .markdown-preview h1 {
            font-size: 1.875rem;
            font-weight: 800;
            margin-top: 0;
            margin-bottom: 1.25rem;
            color: #0f172a;
            line-height: 1.3;
        }

        .markdown-preview h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #1e293b;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 0.3rem;
        }

        .markdown-preview h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            color: #334155;
        }

        .markdown-preview p {
            margin-bottom: 1rem;
            line-height: 1.75;
            color: #334155;
        }

        .markdown-preview ul,
        .markdown-preview ol {
            padding-left: 1.5rem;
            margin-bottom: 1rem;
            color: #334155;
        }

        .markdown-preview ul {
            list-style-type: disc;
        }

        .markdown-preview li {
            margin-bottom: 0.375rem;
            line-height: 1.6;
        }

        .markdown-preview strong {
            font-weight: 700;
            color: #0f172a;
        }

        .markdown-preview a {
            text-decoration: underline;
        }

        .markdown-preview blockquote {
            border-left: 4px solid #6366f1;
            background-color: #f8fafc;
            padding: 1rem;
            margin: 1.5rem 0;
            border-radius: 0.25rem;
            color: #475569;
        }

        .markdown-preview blockquote:has(pre) {
            border: 1px solid #e2e8f0;
            border-left: 4px solid #64748b;
            background-color: #ffffff;
        }

        .markdown-preview blockquote p:last-child {
            margin-bottom: 0;
        }

        .markdown-preview pre {
            background-color: #0f172a;
            color: #e2e8f0;
            padding: 1.25rem;
            border-radius: 0.5rem;
            margin: 1.5rem 0;
            overflow-x: auto;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .markdown-preview pre code {
            background-color: transparent;
            color: inherit;
            padding: 0;
            border-radius: 0;
            font-size: inherit;
        }

        .markdown-preview p code,
        .markdown-preview li code {
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 0.2rem 0.4rem;
            border-radius: 0.25rem;
            font-size: 0.875em;
            border: 1px solid #e2e8f0;
        }

        .markdown-preview table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
        }

        .markdown-preview th,
        .markdown-preview td {
            border: 1px solid #cbd5e1;
            padding: 0.75rem 1rem;
            text-align: left;
        }

        .markdown-preview th {
            background-color: #f1f5f9;
            font-weight: 600;
            color: #1e293b;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-dark navbar-custom static-top">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom fw-bold d-flex align-items-center" href="/">
                <img src="/assets/puhirek-mark-1024.png" alt="" width="32" height="32" class="me-2" />
                Puhirek
            </a>
            <a class="btn btn-outline-light btn-nav-custom"
                href="https://www.upwork.com/freelancers/~011ee6853f6a7b73c7?mp_source=share"
                target="_blank" rel="noopener noreferrer">
                Contact on Upwork
            </a>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="bg-light border-bottom py-2">
        <div class="container">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="/perl-php/"><?php echo SERIES_TITLE; ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?php echo format_article_title($page_title, 'fw-semibold'); ?>
                </li>
            </ol>
        </div>
    </nav>

    <!-- Article -->
    <main class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <?php if ($post !== null): ?>
                        <p class="text-muted small mb-3">
                            <time datetime="<?php echo $post['published']; ?>">
                                <?php echo date('F j, Y', strtotime($post['published'])); ?>
                            </time>
                            &middot; Shuta Saito
                        </p>
                    <?php endif; ?>

                    <article class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5 markdown-preview">
                            <?php echo $html_content; ?>
                        </div>
                    </article>

                    <?php if ($neighbours['prev'] || $neighbours['next']): ?>
                        <nav class="d-flex justify-content-between gap-3 mt-4" aria-label="Series navigation">
                            <?php if ($neighbours['prev']): ?>
                                <a class="btn btn-outline-primary text-start flex-fill"
                                    href="/perl-php/detail.php?slug=<?php echo urlencode($neighbours['prev']['slug']); ?>">
                                    <span class="d-block small text-muted">&larr; Previous</span>
                                    <span class="d-block"><?php echo e($neighbours['prev']['title']); ?></span>
                                </a>
                            <?php endif; ?>
                            <?php if ($neighbours['next']): ?>
                                <a class="btn btn-outline-primary text-end flex-fill"
                                    href="/perl-php/detail.php?slug=<?php echo urlencode($neighbours['next']['slug']); ?>">
                                    <span class="d-block small text-muted">Next &rarr;</span>
                                    <span class="d-block"><?php echo e($neighbours['next']['title']); ?></span>
                                </a>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>

                    <p class="mt-4 mb-0">
                        <a href="/perl-php/" class="small">&larr; Back to the series index</a>
                    </p>
                </div>
            </div>
        </div>
    </main>

    <!-- Call to Action -->
    <section class="call-to-action text-white text-center">
        <div class="container position-relative">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <h2 class="mb-4">Need this kind of depth on your own stack?</h2>
                    <p class="mb-4">
                        I work on Zabbix monitoring, Linux server configuration, and PHP development. Small, well-scoped tasks are welcome.
                    </p>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a class="btn btn-outline-light btn-lg px-5"
                            href="https://www.upwork.com/freelancers/~011ee6853f6a7b73c7?mp_source=share"
                            target="_blank" rel="noopener noreferrer">
                            Contact on Upwork
                        </a>
                        <a class="btn btn-outline-light btn-lg px-5" href="mailto:info@puhirek.com">
                            Email
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 h-100 text-center text-lg-start my-auto">
                    <p class="text-muted small mb-4 mb-lg-0">
                        &copy; 2026 Puhirek / Shuta Saito. All Rights Reserved.
                    </p>
                </div>
                <div class="col-lg-6 h-100 text-center text-lg-end my-auto">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item me-4">
                            <a href="mailto:info@puhirek.com" aria-label="Email"><i class="bi-envelope-fill fs-3"></i></a>
                        </li>
                        <li class="list-inline-item me-4">
                            <a href="https://www.upwork.com/freelancers/~011ee6853f6a7b73c7?mp_source=share"
                                target="_blank" rel="noopener noreferrer" aria-label="Upwork"><i class="bi-briefcase-fill fs-3"></i></a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://www.linkedin.com/in/shutasaito"
                                target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="bi-linkedin fs-3"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/scripts.js"></script>
</body>

</html>
