<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

render_header(
    (string) t('about.title'),
    (string) t('about.description'),
    'about'
);
?>
<main id="sadrzaj" class="page-main">
    <header class="page-intro">
        <p class="eyebrow"><?= e(t('about.eyebrow')) ?></p>
        <h1><?= e(t('about.heading')) ?></h1>
    </header>

    <section class="about-grid">
        <div class="about-copy">
            <p><?= e(t('about.intro')) ?></p>
            <p><?= e(t('about.list_intro')) ?></p>
            <ul>
                <?php foreach ((array) t('about.list') as $item): ?>
                    <li><?= e((string) $item) ?></li>
                <?php endforeach; ?>
            </ul>
            <p><?= e(t('about.outro')) ?></p>
        </div>
    </section>

    <ol class="timeline">
        <?php foreach ((array) t('about.timeline') as $step): ?>
        <li>
            <span><?= e((string) $step['year']) ?></span>
            <?php // The title may hold a span that keeps "d.o.o." in small letters. ?>
            <h2><?= (string) $step['title'] ?></h2>
            <p><?= e((string) $step['text']) ?></p>
        </li>
        <?php endforeach; ?>
    </ol>

    <section class="about-close">
        <h2><?= e(t('about.practice_title')) ?></h2>
        <p><?= e(t('about.practice_text')) ?></p>
        <a class="button" href="<?= e(url('djelatnosti.php')) ?>"><?= e(t('about.practice_link')) ?></a>
    </section>
</main>
<?php render_footer(); ?>
