<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

// The hero shows result-opt-ploca-logo-izbocen.glb (first tried on pocetna3): the model on a
// 20 cm grey concrete slab without the lone grey box at the left edge, with darker light
// parts, the red and blue parts in the site's accent colours (#fec274, #8cb5c1) and grey pipe
// elbows. On top of that: a soft contact shadow baked into the slab's vertex colours,
// solid light grey matte pipe insulation instead of see-through, the boiler casings
// stretched down to stand on the slab, and the company logo mark standing 6 cm (30% of the
// slab) out of the slab's underside, about 70% of the slab's size, in darker greys so it
// shows when the model is turned by hand to look from below. Neutral tone mapping keeps the
// colours as they are on the rest of the site. The frame box is centred on the model and is
// 9.04 m wide.

$logos = marquee_logos(get_client_logos());
$marqueeSeconds = marquee_duration((int) ceil(count($logos) / 2));
$services = get_services();

render_header(
    (string) t('home.title'),
    (string) t('home.hero_text'),
    'home',
    true
);
$facts = (array) t('home.facts');
?>
<main id="sadrzaj">
    <section class="hero" aria-label="<?= e(t('home.hero_label')) ?>">
        <model-viewer
            id="hero-model"
            src="STR_kotlovnica_export/result-opt-ploca-logo-izbocen.glb"
            data-frame-box="1.302,-0.124,0.97,9.0404,3.622,7.04"
            data-adaptive-quality
            data-pause-offscreen
            alt="<?= e(t('home.model_alt')) ?>"
            camera-controls
            interaction-prompt="none"
            tone-mapping="neutral"
            exposure="1.02"
            shadow-intensity="0"
            environment-image="neutral"
            field-of-view="32deg"
        ></model-viewer>
        <div class="hero-scramble" id="hero-scramble" aria-hidden="true"></div>
        <div class="hero-scrim" aria-hidden="true"></div>
        <div class="hero-copy">
            <div class="hero-copy-inner">
                <h1>
                    <span class="hero-lead"><?= e(t('home.hero_title_lead')) ?></span>
                    <span class="hero-mark"><?= e(t('home.hero_title_mark')) ?></span>
                </h1>
                <p><?= e(t('home.hero_text')) ?></p>
            </div>
        </div>
        <div class="hero-scroll" aria-hidden="true"></div>
        <div class="hero-loader" id="hero-loader">
            <p id="hero-loader-label" role="status" data-loaded="<?= e(t('home.model_loaded')) ?>" data-failed="<?= e(t('home.model_failed')) ?>"><?= e(t('home.model_loading')) ?></p>
        </div>
    </section>

    <section class="facts" aria-label="<?= e(t('home.facts_label')) ?>">
        <ul>
            <li>
                <span class="facts-value">10</span>
                <span class="facts-name"><?= e((string) ($facts[0] ?? '')) ?></span>
            </li>
            <li>
                <span class="facts-value">1000+</span>
                <span class="facts-name"><?= e((string) ($facts[1] ?? '')) ?></span>
            </li>
            <li>
                <span class="facts-value">500+</span>
                <span class="facts-name"><?= e((string) ($facts[2] ?? '')) ?></span>
            </li>
            <li>
                <span class="facts-value">600+</span>
                <span class="facts-name"><?= e((string) ($facts[3] ?? '')) ?></span>
            </li>
        </ul>
    </section>

    <section class="work" aria-labelledby="work-title">
        <div class="work-head">
            <div>
                <p class="eyebrow"><?= e(t('home.work_eyebrow')) ?></p>
                <h2 id="work-title"><?= e(t('home.work_title')) ?></h2>
            </div>
            <a class="text-link" href="<?= e(url('djelatnosti.php')) ?>"><?= e(t('home.work_link')) ?></a>
        </div>
        <div class="card-grid">
            <?php foreach ($services as $index => $service): ?>
                <?php $slug = slug_id((string) $service['slug']); ?>
                <a class="flip-card" href="<?= e(url('djelatnosti.php#' . $slug)) ?>">
                    <span class="flip-inner">
                        <span class="flip-face flip-front">
                            <span class="card-title"><?= e((string) $service['title']) ?></span>
                        </span>
                        <span class="flip-face flip-back" aria-hidden="true">
                            <img src="<?= e((string) $service['image']) ?>" alt="">
                            <span class="card-caption"><span class="card-caption-photo" style="background-image: url('<?= e((string) $service['image']) ?>')"></span><span class="card-title"><?= e((string) $service['title']) ?></span></span>
                        </span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="years" aria-label="<?= e(t('home.years_title')) ?>">
        <svg class="years-badge" viewBox="60 40 560 525" role="img" aria-labelledby="years-title" focusable="false">
            <title id="years-title"><?= e(t('home.years_title')) ?></title>
            <defs>
                <!-- Softly blurs the photo and recolours it in shades of the site's light blue. -->
                <filter id="years-tint" x="0" y="0" width="100%" height="100%" color-interpolation-filters="sRGB">
                    <feGaussianBlur stdDeviation="1.4"></feGaussianBlur>
                    <feColorMatrix type="saturate" values="0"></feColorMatrix>
                    <feComponentTransfer>
                        <feFuncR type="table" tableValues="0.3 0.6 0.95"></feFuncR>
                        <feFuncG type="table" tableValues="0.44 0.725 0.97"></feFuncG>
                        <feFuncB type="table" tableValues="0.5 0.769 0.98"></feFuncB>
                    </feComponentTransfer>
                </filter>
                <!-- The figures 7 and 0, drawn 6 units inside their edge; the white stroke
                     brings them back out to full size with softly rounded corners. -->
                <mask id="years-digits">
                    <g fill="#fff" stroke="#fff" stroke-width="12" stroke-linejoin="round">
                        <polygon points="160,162 320,162 320,214 248,448 188,448 259,212 204,212 204,236 160,236"></polygon>
                        <path d="M 345 308 V 241 A 81 81 0 0 1 507 241 V 308 H 449 V 234 A 22 22 0 0 0 405 234 V 308 Z"></path>
                    </g>
                </mask>
            </defs>

            <g class="years-map" aria-hidden="true">
                <?php
                // Dotted map of Croatia, one row of the dot grid per entry.
                foreach (require __DIR__ . '/includes/karta-tocke.php' as $row => $columns):
                    foreach (explode(' ', $columns) as $column):
                ?><circle cx="<?= round(71 + (int) $column * 10.85, 1) ?>" cy="<?= round(51 + (int) $row * 10.9, 1) ?>" r="4"></circle><?php
                    endforeach;
                endforeach;
                ?>
            </g>

            <g mask="url(#years-digits)" aria-hidden="true">
                <rect class="years-fill" x="150" y="150" width="370" height="310"></rect>
                <image href="assets/images/services/nadzor.jpg" x="150" y="150" width="370" height="310" preserveAspectRatio="xMidYMid slice" filter="url(#years-tint)"></image>
            </g>

            <text class="years-label" x="343" y="359"><?= e(t('home.years_label')) ?></text>
            <text class="years-text" x="343" y="403"><?= e(t('home.years_line1')) ?></text>
            <text class="years-text" x="343" y="447"><?= e(t('home.years_line2')) ?></text>
        </svg>
    </section>

    <?php if ($logos !== []): ?>
    <section class="clients" aria-labelledby="clients-title">
        <div class="clients-label">
            <h2 id="clients-title"><?= e(t('home.clients_title')) ?></h2>
        </div>
        <div class="marquee">
            <div class="marquee-track" style="animation-duration: <?= (int) $marqueeSeconds ?>s">
                <?php foreach ($logos as $logo): ?>
                    <div class="logo-item" <?= (int) $logo['copy'] === 2 ? 'aria-hidden="true"' : '' ?> data-copy="<?= (int) $logo['copy'] ?>">
                        <img src="<?= e($logo['src']) ?>"<?= (float) $logo['scale'] !== 1.0 ? ' style="--logo-scale: ' . e((string) $logo['scale']) . '"' : '' ?> alt="<?= (int) $logo['copy'] === 1 ? e($logo['alt']) : '' ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>
<?php render_footer(); ?>
