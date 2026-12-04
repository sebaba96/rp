<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

/*
 * The statement is in lang/tekstovi.json under "privacy.blocks", one entry per heading
 * ("h2"), paragraph ("p") or list ("ul"). The text may hold links and <strong>, and these
 * placeholders: {legal_name}, {address}, {oib}, {phone_link}, {email_link}. Entries with
 * "note" are reminders for the editors and are not shown.
 */
$company = company_vars();
$vars = [
    'legal_name' => $company['legal_name'],
    'address' => $company['address'] . ', ' . $company['city'],
    'oib' => $company['oib'],
    'phone_link' => $company['phone_link'],
    'email_link' => $company['email_link'],
];
// Placeholders as strtr() wants them; the values are escaped except the ready-made links.
$replace = [];
foreach ($vars as $name => $value) {
    $replace['{' . $name . '}'] = str_ends_with($name, '_link') ? $value : e($value);
}

render_header(
    (string) t('privacy.title'),
    (string) t('privacy.description', ['{legal_name}' => $company['legal_name']]),
    'privacy'
);
?>
<main id="sadrzaj" class="page-main">
    <header class="page-intro">
        <p class="eyebrow"><?= e(t('privacy.eyebrow')) ?></p>
        <h1><?= e(t('privacy.heading')) ?></h1>
    </header>

    <div class="policy">
        <p class="policy-date"><?= e(t('privacy.date')) ?></p>

        <?php foreach ((array) t('privacy.blocks') as $block): ?>
            <?php if (isset($block['h2'])): ?>
                <h2><?= strtr((string) $block['h2'], $replace) ?></h2>
            <?php elseif (isset($block['p'])): ?>
                <p><?= strtr((string) $block['p'], $replace) ?></p>
            <?php elseif (isset($block['ul'])): ?>
                <ul>
                    <?php foreach ((array) $block['ul'] as $item): ?>
                        <li><?= strtr((string) $item, $replace) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</main>
<?php render_footer(); ?>
