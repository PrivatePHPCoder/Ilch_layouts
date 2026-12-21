<?php
/** @var \Ilch\Layout\Frontend $this */
$siteConfig = $this->get('config');
$pageTitle = $siteConfig ? $siteConfig->get('page_title') : 'Vice City Portal';
$footerText = $this->getLayoutSetting('footerText') ?: 'POWERED BY ILCH CMS // VICE CITY EDITION';

$logoUrl = $this->getLayoutUrl('img/logo.png');
$heroBgUrl = $this->getLayoutUrl('img/hero-bg.jpeg');
$pageBgUrl = $this->getLayoutUrl('img/page-bg.jpg');
$newsThumbUrl = $this->getLayoutUrl('img/news-thumb.jpg');

// Menü 2 inkl. Boxen fürs Slide-Panel. Der Inhalt ist zu diesem Zeitpunkt schon gerendert,
// daher kann das Menü hier vorab erzeugt werden; ist es leer, entfallen Panel und Schalter.
$slideMenu = trim($this->getMenu(2, '
    <section class="vc-panel vc-slide-box">
        <h3 class="vc-panel-title">%s</h3>
        <div class="vc-panel-body">%c</div>
    </section>', [
        'menus' => [
                'ul-class-root' => 'vc-slide-links',
                'ul-class-child' => 'vc-slide-links vc-slide-links--child',
                'li-class-active' => 'active',
                'allow-nesting' => true,
        ],
        'boxes' => [
                'render' => true,
        ],
]));

// Menü 3 als linke Link-Navigation, bewusst ohne Boxen und ohne Menütitel. Ilch fällt bei einer nicht
// vorhandenen Menüposition sonst auf Menü 1 zurück, daher erst die Position prüfen.
$sideMenu = '';
if ((new \Modules\Admin\Mappers\Menu())->getMenuIdForPosition(3)) {
    $sideMenu = trim($this->getMenu(3, '
        <div class="vc-route-group">%c</div>', [
            'menus' => [
                    'ul-class-root' => 'vc-route-list',
                    'ul-class-child' => 'vc-route-list vc-route-list--child',
                    'li-class-root-nesting' => 'vc-route-has-child',
                    'li-class-active' => 'active',
                    'allow-nesting' => true,
            ],
            'boxes' => [
                    'render' => false,
            ],
    ]));
}
?>
<!DOCTYPE html>
<html lang="<?=substr($this->getTranslator()->getLocale(), 0, 2) ?>" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?=$this->getHeader() ?>
    <link href="<?=$this->getLayoutUrl('style.css') ?>?v=<?=filemtime(__DIR__ . '/style.css') ?>" rel="stylesheet">
    <?=$this->getCustomCSS() ?>
    <script src="<?=$this->getVendorUrl('twbs/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
</head>
<body class="vc-body vc-style-sunset" style="--vc-page-bg: url('<?=$this->escape($pageBgUrl) ?>');">
<div class="vc-scroll-progress" id="vcScrollProgress" aria-hidden="true"></div>
<div class="vc-film-grain" aria-hidden="true"></div>

<header class="vc-header">
    <div class="vc-container vc-header-inner">
        <a class="vc-brand" href="<?=$this->getBaseUrl() ?>">
            <img class="vc-logo" src="<?=$this->escape($logoUrl) ?>" alt="<?=$this->escape($pageTitle) ?>">
            <span class="vc-brand-text"><?=$this->escape($pageTitle) ?></span>
        </a>

        <nav class="vc-nav" aria-label="Hauptnavigation">
            <?=$this->getMenu(1, '%c', [
                    'menus' => [
                            'ul-class-root' => 'vc-menu',
                            'ul-class-child' => 'vc-dropdown',
                            'li-class-root-nesting' => 'vc-has-dropdown',
                            'li-class-active' => 'active',
                            'allow-nesting' => true,
                    ],
                    'boxes' => [
                            'render' => false,
                    ],
            ]) ?>
        </nav>

        <?php if ($slideMenu !== ''): ?>
            <button type="button" class="vc-slide-toggle" data-bs-toggle="offcanvas" data-bs-target="#vcSlideMenu" aria-controls="vcSlideMenu" aria-expanded="false">
                <span class="vc-slide-toggle-icon" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="vc-slide-toggle-label"><?=$this->getTrans('slideMenuToggle') ?></span>
            </button>
        <?php endif; ?>
    </div>
</header>

<section class="vc-hero">
    <div class="vc-container">
        <div class="vc-hero-card" id="vcHeroCard" style="--vc-hero-bg: url('<?=$this->escape($heroBgUrl) ?>');">
            <div class="vc-hero-top">
                <span class="vc-badge">LEONIDA // KEY ART EDITION</span>

                <div class="vc-style-bar" role="group" aria-label="GTA 6 Style Variante">
                    <button type="button" class="vc-style-chip is-active" data-style="vc-style-sunset">Sunset</button>
                    <button type="button" class="vc-style-chip" data-style="vc-style-ocean">Ocean</button>
                    <button type="button" class="vc-style-chip" data-style="vc-style-midnight">Midnight</button>
                </div>
            </div>

            <h1 class="vc-hero-title" data-text="<?=$this->escape($pageTitle) ?>"><?=$this->escape($pageTitle) ?></h1>
            <p class="vc-hero-sub">Vice City &bull; Neon Horizon &bull; Powered by Ilch CMS</p>

            <div class="vc-hero-actions">
                <a class="vc-btn vc-btn-pink" href="<?=$this->getUrl(['module' => 'forum']) ?>">Forum &ouml;ffnen</a>
                <a class="vc-btn vc-btn-cyan" href="<?=$this->getUrl(['module' => 'article', 'controller' => 'index', 'action' => 'index']) ?>">Aktuelle News</a>
            </div>
        </div>
    </div>
</section>

<main class="vc-container vc-grid<?=$sideMenu !== '' ? ' vc-grid--routes' : '' ?>" style="--vc-news-thumb: url('<?=$this->escape($newsThumbUrl) ?>');">
    <?php if ($sideMenu !== ''): ?>
        <nav class="vc-routes" aria-label="<?=$this->getTrans('routesLabel') ?>">
            <span class="vc-routes-badge"><?=$this->getTrans('routesBadge') ?></span>
            <?=$sideMenu ?>
        </nav>
    <?php endif; ?>

    <section class="vc-content">
        <div class="vc-breadcrumb">
            <?=$this->getHmenu() ?>
        </div>
        <div class="vc-module-output">
            <?=$this->getContent() ?>
        </div>
    </section>
</main>

<?php if ($slideMenu !== ''): ?>
    <button type="button" class="vc-slide-handle" data-bs-toggle="offcanvas" data-bs-target="#vcSlideMenu" aria-controls="vcSlideMenu" aria-label="<?=$this->getTrans('slideMenuToggle') ?>">
        <span><?=$this->getTrans('slideMenuHandle') ?></span>
    </button>

    <aside class="offcanvas offcanvas-end vc-slide" id="vcSlideMenu" tabindex="-1" aria-labelledby="vcSlideMenuTitle">
        <div class="offcanvas-header vc-slide-header">
            <div>
                <span class="vc-badge"><?=$this->getTrans('slideMenuBadge') ?></span>
                <h2 class="vc-slide-title" id="vcSlideMenuTitle"><?=$this->getTrans('slideMenuTitle') ?></h2>
            </div>
            <button type="button" class="vc-slide-close" data-bs-dismiss="offcanvas" aria-label="<?=$this->getTrans('slideMenuClose') ?>">&times;</button>
        </div>
        <div class="offcanvas-body vc-slide-body">
            <?=$slideMenu ?>
        </div>
    </aside>
<?php endif; ?>

<footer class="vc-footer">
    <div class="vc-container vc-footer-inner">
        <div class="vc-footer-brand">
            <img class="vc-footer-logo" src="<?=$this->escape($logoUrl) ?>" alt="">
            <span><?=$this->escape($footerText) ?></span>
        </div>
        <span class="vc-footer-meta">LEONIDA // ILCH 2.0</span>
    </div>
</footer>

<button type="button" class="vc-to-top" id="vcToTop" aria-label="Nach oben">&#8679;</button>

<?=$this->getFooter() ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const progress = document.getElementById('vcScrollProgress');
        const toTop = document.getElementById('vcToTop');
        const heroCard = document.getElementById('vcHeroCard');

        const onScroll = () => {
            const y = window.scrollY;
            const h = document.documentElement.scrollHeight - window.innerHeight;
            if (progress && h > 0) progress.style.width = `${Math.min(100, (y / h) * 100)}%`;
            if (toTop) toTop.classList.toggle('is-visible', y > 320);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (toTop) toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));

        if (heroCard && !reduceMotion) {
            heroCard.addEventListener('pointermove', (e) => {
                const r = heroCard.getBoundingClientRect();
                const px = (e.clientX - r.left) / r.width;
                const py = (e.clientY - r.top) / r.height;
                heroCard.style.setProperty('--mx', `${(px * 100).toFixed(1)}%`);
                heroCard.style.setProperty('--my', `${(py * 100).toFixed(1)}%`);
                heroCard.style.setProperty('--rx', `${((0.5 - py) * 4).toFixed(2)}deg`);
                heroCard.style.setProperty('--ry', `${((px - 0.5) * 5).toFixed(2)}deg`);
            });
            heroCard.addEventListener('pointerleave', () => {
                heroCard.style.setProperty('--rx', '0deg');
                heroCard.style.setProperty('--ry', '0deg');
            });
        }

        const slide = document.getElementById('vcSlideMenu');
        if (slide) {
            const toggles = document.querySelectorAll('[data-bs-target="#vcSlideMenu"]');
            const setState = (open) => {
                document.body.classList.toggle('vc-slide-open', open);
                toggles.forEach((t) => t.setAttribute('aria-expanded', open ? 'true' : 'false'));
            };
            slide.addEventListener('show.bs.offcanvas', () => setState(true));
            slide.addEventListener('hide.bs.offcanvas', () => setState(false));
        }

        const chips = Array.from(document.querySelectorAll('.vc-style-chip'));
        const styles = chips.map((c) => c.dataset.style);
        const applyStyle = (name) => {
            if (!styles.includes(name)) return;
            document.body.classList.remove(...styles);
            document.body.classList.add(name);
            chips.forEach((c) => c.classList.toggle('is-active', c.dataset.style === name));
            try { localStorage.setItem('vc_gta_style', name); } catch (e) {}
        };
        const saved = (() => { try { return localStorage.getItem('vc_gta_style'); } catch (e) { return null; } })();
        applyStyle(saved && styles.includes(saved) ? saved : 'vc-style-sunset');
        chips.forEach((c) => c.addEventListener('click', () => applyStyle(c.dataset.style)));
    });
</script>
</body>
</html>