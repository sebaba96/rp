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
        <div class="years-card">
        <svg class="years-gauge" viewBox="0 0 320 200" role="img" aria-hidden="true" focusable="false">
            <path class="years-arc" d="M 24 176 A 136 136 0 0 1 296 176" pathLength="100"></path>
            <g class="years-ticks">
                <?php for ($i = 0; $i <= 20; $i++): ?>
                    <?php
                    $angle = M_PI - $i * M_PI / 20;
                    $long = $i % 5 === 0;
                    $outer = 124;
                    $inner = $long ? 104 : 114;
                    ?>
                    <line
                        x1="<?= round(160 + $outer * cos($angle), 2) ?>" y1="<?= round(176 - $outer * sin($angle), 2) ?>"
                        x2="<?= round(160 + $inner * cos($angle), 2) ?>" y2="<?= round(176 - $inner * sin($angle), 2) ?>"
                        class="<?= $long ? 'is-long' : '' ?>"
                    ></line>
                <?php endfor; ?>
            </g>
            <?php
            // Pointer on the dial, near the top of the scale: tip inside the ring, base outside it.
            $markerAngle = deg2rad(27);
            $point = static fn (float $r, float $a): string => round(160 + $r * cos($a), 2) . ',' . round(176 - $r * sin($a), 2);
            ?>
            <polygon class="years-marker" points="<?= $point(128, $markerAngle) ?> <?= $point(150, $markerAngle + 0.06) ?> <?= $point(150, $markerAngle - 0.06) ?>"></polygon>
            <text class="years-number" x="160" y="172" text-anchor="middle">70</text>
        </svg>
        <p class="years-copy">
            <span class="years-label">godina</span>
            <span>uspješnog rada<br>i tradicije</span>
        </p>
        </div>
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
