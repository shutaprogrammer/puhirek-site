<?php
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/posts.php';

// Article sources. Direct access to the raw .md files is denied by posts/.htaccess.
define('POSTS_DIR', __DIR__ . '/posts');

const SERIES_TITLE = 'From Perl to PHP: Tracing the Roots';
const SERIES_LEAD  = 'Where PHP came from, read through the language it borrowed from. A documentary series on Perl, sigils, regular expressions, and the design decisions still visible in PHP today.';
const SERIES_URL   = 'https://puhirek.com/perl-php/';
const SITE_URL     = 'https://puhirek.com/';

$posts = get_posts(POSTS_DIR);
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

    <title><?php echo SERIES_TITLE; ?> | Puhirek</title>
    <meta name="description" content="<?php echo htmlspecialchars(SERIES_LEAD, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta name="author" content="Shuta Saito" />
    <link rel="canonical" href="<?php echo SERIES_URL; ?>" />

    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Puhirek" />
    <meta property="og:title" content="<?php echo htmlspecialchars(SERIES_TITLE, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars(SERIES_LEAD, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta property="og:url" content="<?php echo SERIES_URL; ?>" />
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
                "@type": "CollectionPage",
                "@id": "<?php echo SERIES_URL; ?>#webpage",
                "url": "<?php echo SERIES_URL; ?>",
                "name": <?php echo json_encode(SERIES_TITLE, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
                "description": <?php echo json_encode(SERIES_LEAD, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
                "isPartOf": { "@id": "https://puhirek.com/#website" }
            },
            {
                "@type": "BreadcrumbList",
                "itemListElement": [
                    { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://puhirek.com/" },
                    { "@type": "ListItem", "position": 2, "name": <?php echo json_encode(SERIES_TITLE, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>, "item": "<?php echo SERIES_URL; ?>" }
                ]
            }
        ]
    }
    </script>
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
                <li class="breadcrumb-item active" aria-current="page"><?php echo SERIES_TITLE; ?></li>
            </ol>
        </div>
    </nav>

    <!-- Series header -->
    <header class="bg-light border-bottom py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="mb-3"><?php echo SERIES_TITLE; ?></h1>
                    <p class="lead mb-0"><?php echo SERIES_LEAD; ?></p>
                </div>
            </div>
        </div>
    </header>

    <!-- Article list -->
    <main class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <?php if (empty($posts)): ?>
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center text-muted py-5">
                                <p class="mb-0">No articles have been published yet.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-4">
                            <?php echo count($posts); ?> article<?php echo count($posts) === 1 ? '' : 's'; ?> in this series
                        </p>

                        <?php foreach ($posts as $i => $post): ?>
                            <article class="card border-0 shadow-sm mb-3">
                                <a class="card-body text-decoration-none stretched-link text-reset"
                                    href="/perl-php/detail.php?slug=<?php echo urlencode($post['slug']); ?>">
                                    <div class="d-flex justify-content-between align-items-baseline mb-2">
                                        <span class="badge bg-secondary"><?php echo str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
                                        <time class="text-muted small" datetime="<?php echo $post['published']; ?>">
                                            <?php echo date('F j, Y', strtotime($post['published'])); ?>
                                        </time>
                                    </div>
                                    <h2 class="h5 mb-2">
                                        <?php echo format_article_title($post['title'], 'fw-semibold'); ?>
                                    </h2>
                                    <?php if ($post['excerpt'] !== ''): ?>
                                        <p class="text-muted mb-2 small"><?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <?php endif; ?>
                                    <span class="small fw-bold text-primary">Read article &rarr;</span>
                                </a>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
