<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

start_contact_session();
$errors = handle_contact_post();
$status = take_contact_status();
// Marks a field the server rejected, so it gets the red edge and is read out as invalid.
$invalid = static fn (string $field): string => isset($errors[$field]) ? ' class="is-invalid" aria-invalid="true"' : '';
$mapLat = sprintf('%.6f', (float) site_config('map_lat'));
$mapLon = sprintf('%.6f', (float) site_config('map_lon'));
$mapBbox = implode(',', [
    sprintf('%.6f', (float) $mapLon - 0.018),
    sprintf('%.6f', (float) $mapLat - 0.005),
    sprintf('%.6f', (float) $mapLon + 0.018),
    sprintf('%.6f', (float) $mapLat + 0.005),
]);
$mapEmbed = 'https://www.openstreetmap.org/export/embed.html?bbox='
    . rawurlencode($mapBbox)
    . '&layer=mapnik&marker='
    . rawurlencode($mapLat . ',' . $mapLon);
$mapLink = 'https://www.google.com/maps/search/?api=1&query='
    . rawurlencode('Ulica Moše Albaharija 10a, 51000 Rijeka');
$company = company_vars();

render_header(
    (string) t('contact.title'),
    (string) t('contact.description', [
        '{legal_name}' => $company['legal_name'],
        '{address}' => $company['address'],
        '{city}' => $company['city'],
        '{phone}' => $company['phone'],
    ]),
    'contact'
);
?>
<main id="sadrzaj" class="page-main">
    <header class="page-intro">
        <p class="eyebrow"><?= e(t('contact.eyebrow')) ?></p>
        <h1><?= e(t('contact.heading')) ?></h1>
    </header>

    <div class="contact-layout">
        <div class="contact-form-wrap">
            <?php if ($status === 'sent'): ?>
                <p class="form-success" role="status"><?= e(t('contact.sent')) ?></p>
            <?php elseif ($status === 'call'): ?>
                <p class="form-errors" role="alert"><?= t_html('contact.call', ['phone_link' => $company['phone_link'], 'email_link' => $company['email_link']]) ?></p>
            <?php endif; ?>

            <?php if ($errors !== []): ?>
                <div class="form-errors" role="alert">
                    <p><?= e(t('contact.check_form')) ?></p>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form id="kontakt-obrazac" class="contact-form" method="post" action="<?= e(url('kontakt.php')) ?>" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <div class="hp" aria-hidden="true">
                    <label for="web_stranica"><?= e(t('contact.honeypot')) ?></label>
                    <input id="web_stranica" name="web_stranica" type="text" tabindex="-1" autocomplete="off">
                </div>

                <label for="ime"><?= e(t('contact.name')) ?></label>
                <input id="ime" name="ime" type="text" required minlength="2" maxlength="80" value="<?= old('ime') ?>" autocomplete="name" placeholder="<?= e(t('contact.name')) ?>"<?= $invalid('ime') ?>>

                <label for="usluga"><?= e(t('contact.topic')) ?></label>
                <select id="usluga" name="usluga">
                    <option value=""><?= e(t('contact.topic')) ?></option>
                    <?php foreach (contact_topics() as $topicKey => $topic): ?>
                        <option value="<?= e((string) $topicKey) ?>"<?= old('usluga') === e((string) $topicKey) ? ' selected' : '' ?>><?= e((string) $topic) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="email"><?= e(t('contact.email')) ?></label>
                <input id="email" name="email" type="email" required maxlength="254" value="<?= old('email') ?>" autocomplete="email" inputmode="email" aria-describedby="email-error" placeholder="<?= e(t('contact.email')) ?>"<?= $invalid('email') ?>>
                <p id="email-error" class="field-error" data-required="<?= e(t('contact.email_required')) ?>" data-invalid="<?= e(t('contact.email_invalid')) ?>" hidden></p>

                <label for="telefon"><?= e(t('contact.phone')) ?></label>
                <input id="telefon" name="telefon" type="tel" required maxlength="30" value="<?= old('telefon') ?>" autocomplete="tel" placeholder="<?= e(t('contact.phone')) ?>"<?= $invalid('telefon') ?>>

                <label for="poruka"><?= e(t('contact.message')) ?></label>
                <textarea id="poruka" name="poruka" required rows="8" maxlength="4000" placeholder="<?= e(t('contact.message')) ?>"<?= $invalid('poruka') ?>><?= old('poruka') ?></textarea>

                <p class="form-privacy"><?= t_html('contact.privacy_note', ['privacy_url' => url('izjava-o-privatnosti.php')]) ?></p>

                <button class="button" type="submit"><?= e(t('contact.submit')) ?></button>
            </form>
        </div>

        <aside class="contact-aside">
            <p class="contact-name"><?= e((string) site_config('legal_name')) ?></p>
            <p class="contact-note"><?= e(t('site.legal_note')) ?></p>
            <address>
                <?= e((string) site_config('address')) ?><br>
                <?= e((string) site_config('city')) ?>
            </address>
            <!-- The office phone, fax and e-mail are in the "Ured" card under Kontakt osobe. -->
            <ul class="contact-lines">
                <li><?= e(t('site.hours')) ?></li>
            </ul>
        </aside>
    </div>

    <?php render_contact_people(); ?>

    <section class="contact-map" aria-label="<?= e(t('contact.map_label')) ?>">
        <div class="office-map-frame">
            <iframe
                class="office-map"
                title="<?= e(t('contact.map_title', ['{address}' => $company['address']])) ?>"
                src="<?= e($mapEmbed) ?>"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
            <!-- Replaces the attribution drawn inside the embedded map (cut off by the frame):
                 links clicked inside the frame try to open openstreetmap.org in the frame,
                 which the site refuses. -->
            <p class="map-credit">&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap contributors</a></p>
        </div>
        <div class="map-card">
            <p class="map-card-name"><?= e((string) site_config('legal_name')) ?></p>
            <p><?= e((string) site_config('address')) ?>, <?= e((string) site_config('city')) ?></p>
            <a class="button map-card-link" href="<?= e($mapLink) ?>" target="_blank" rel="noopener noreferrer"><?= e(t('contact.map_open')) ?></a>
        </div>
    </section>
</main>
<?php render_footer(); ?>
