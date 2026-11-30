<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$hero = site_config('hero');
$logos = marquee_logos(get_client_logos());
$marqueeSeconds = marquee_duration((int) ceil(count($logos) / 2));
$services = get_services();

render_header(
    'Početna',
    (string) ($hero['text'] ?? ''),
    'home',
    true
);
?>
<main id="sadrzaj">
    <section class="hero" aria-label="Uvod">
        <model-viewer
            id="hero-model"
            src="STR_kotlovnica_export/result.gltf"
            alt="Trodimenzionalni prikaz kotlovnice"
            camera-controls
            interaction-prompt="none"
            tone-mapping="aces"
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
                    <span class="hero-lead"><?= e((string) ($hero['title_lead'] ?? '')) ?></span>
                    <span class="hero-mark"><?= e((string) ($hero['title_mark'] ?? '')) ?></span>
                </h1>
                <p><?= e((string) ($hero['text'] ?? '')) ?></p>
            </div>
        </div>
        <div class="hero-scroll" aria-hidden="true"></div>
        <div class="hero-loader" id="hero-loader">
            <p id="hero-loader-label" role="status">Učitavanje 3D modela kotlovnice</p>
        </div>
    </section>

    <section class="facts" aria-label="U brojkama">
        <ul>
            <li>
                <span class="facts-value">10</span>
                <span class="facts-name">Stručnjaka</span>
            </li>
            <li>
                <span class="facts-value">400+</span>
                <span class="facts-name">Projekata</span>
            </li>
            <li>
                <span class="facts-value">100+</span>
                <span class="facts-name">Klijenata</span>
            </li>
        </ul>
    </section>

    <section class="work" aria-labelledby="work-title">
        <div class="work-head">
            <div>
                <p class="eyebrow">Djelatnosti</p>
                <h2 id="work-title">Osnovna područja rada</h2>
            </div>
            <a class="text-link" href="djelatnosti.php">Otvorite djelatnosti</a>
        </div>
        <div class="card-grid">
            <?php foreach ($services as $index => $service): ?>
                <?php $slug = slug_id((string) $service['slug']); ?>
                <a class="flip-card" href="djelatnosti.php#<?= e($slug) ?>">
                    <span class="flip-inner">
                        <span class="flip-face flip-front">
                            <span class="card-title"><?= e((string) $service['title']) ?></span>
                        </span>
                        <span class="flip-face flip-back" aria-hidden="true">
                            <img src="<?= e((string) $service['image']) ?>" alt="">
                            <span class="card-caption"><?= e((string) $service['title']) ?></span>
                        </span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="years" aria-label="70 godina uspješnog rada i tradicije">
        <svg class="years-badge" viewBox="0 0 560 360" role="img" aria-labelledby="years-title" focusable="false">
            <title id="years-title">70 godina uspješnog rada i tradicije</title>
            <defs>
                <!-- Blurs the photo and recolours it in shades of the site's orange. -->
                <filter id="years-tint" x="0" y="0" width="100%" height="100%" color-interpolation-filters="sRGB">
                    <feGaussianBlur stdDeviation="2.2"></feGaussianBlur>
                    <feColorMatrix type="saturate" values="0"></feColorMatrix>
                    <feComponentTransfer>
                        <feFuncR type="table" tableValues="0.86 0.996 1"></feFuncR>
                        <feFuncG type="table" tableValues="0.6 0.761 0.95"></feFuncG>
                        <feFuncB type="table" tableValues="0.3 0.455 0.86"></feFuncB>
                    </feComponentTransfer>
                </filter>
                <!-- The figures 7 and 0; the white stroke rounds their corners. -->
                <mask id="years-digits">
                    <g fill="#fff" stroke="#fff" stroke-width="14" stroke-linejoin="round">
                        <polygon points="48,28 208,28 208,76 146,326 92,326 150,84 48,84"></polygon>
                        <path d="M 232 196 V 116 A 84 84 0 0 1 400 116 V 196 H 346 V 122 A 30 30 0 0 0 286 122 V 196 Z"></path>
                    </g>
                </mask>
            </defs>

            <g class="years-map" aria-hidden="true">
                <?php
                // Dotted outline of Croatia behind the figures (a simplified shape).
                $croatia = [
                    [40, 168], [70, 128], [118, 112], [150, 74], [205, 52], [262, 66], [330, 80], [420, 88],
                    [520, 104], [514, 142], [424, 146], [332, 138], [266, 146], [238, 184], [270, 228],
                    [340, 276], [414, 314], [402, 334], [326, 306], [244, 260], [182, 214], [150, 188],
                    [118, 194], [94, 220], [68, 204], [56, 184],
                ];
                $inside = static function (float $x, float $y) use ($croatia): bool {
                    $hit = false;
                    for ($i = 0, $j = count($croatia) - 1; $i < count($croatia); $j = $i++) {
                        [$xi, $yi] = $croatia[$i];
                        [$xj, $yj] = $croatia[$j];
                        if ((($yi > $y) !== ($yj > $y)) && ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi)) {
                            $hit = !$hit;
                        }
                    }
                    return $hit;
                };
                for ($y = 10; $y < 356; $y += 11):
                    for ($x = 10; $x < 556; $x += 11):
                        if ($inside($x, $y)):
                ?><circle cx="<?= $x ?>" cy="<?= $y ?>" r="3.3"></circle><?php
                        endif;
                    endfor;
                endfor;
                ?>
            </g>

            <g mask="url(#years-digits)" aria-hidden="true">
                <rect class="years-fill" x="30" y="10" width="390" height="330"></rect>
                <image href="assets/images/services/strojarski-projekt.jpg" x="30" y="10" width="390" height="330" preserveAspectRatio="xMidYMid slice" filter="url(#years-tint)"></image>
            </g>

            <text class="years-label" x="236" y="240">godina</text>
            <text class="years-text" x="236" y="282">uspješnog rada</text>
            <text class="years-text" x="236" y="322">i tradicije</text>
        </svg>
    </section>

    <?php if ($logos !== []): ?>
    <section class="clients" aria-labelledby="clients-title">
        <div class="clients-label">
            <h2 id="clients-title">Klijenti</h2>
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
