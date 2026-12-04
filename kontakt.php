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

render_header(
    'Kontakt',
    'RIJEKAPROJEKT - ENERGETIKA d.o.o., Moše Albaharija 10a, 51000 Rijeka. Telefon 051 344 262.',
    'contact'
);
?>
<main id="sadrzaj" class="page-main">
    <header class="page-intro">
        <p class="eyebrow">Kontakt</p>
        <h1>Za sve upite i dodatne informacije ispunite obrazac u nastavku</h1>
    </header>

    <div class="contact-layout">
        <div class="contact-form-wrap">
            <?php if ($status === 'sent'): ?>
                <p class="form-success" role="status">Poruka je poslana. Javit ćemo se u radnom vremenu.</p>
            <?php elseif ($status === 'call'): ?>
                <p class="form-errors" role="alert">Poruku trenutačno nije moguće poslati e-poštom. Nazovite nas na <a href="tel:<?= e((string) site_config('phone_href')) ?>"><?= e((string) site_config('phone')) ?></a> ili pišite na <a href="mailto:<?= e((string) site_config('email')) ?>"><?= e((string) site_config('email')) ?></a>.</p>
            <?php endif; ?>

            <?php if ($errors !== []): ?>
                <div class="form-errors" role="alert">
                    <p>Provjerite obrazac.</p>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form id="kontakt-obrazac" class="contact-form" method="post" action="kontakt.php" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <div class="hp" aria-hidden="true">
                    <label for="web_stranica">Web stranica</label>
                    <input id="web_stranica" name="web_stranica" type="text" tabindex="-1" autocomplete="off">
                </div>

                <label for="ime">Ime i prezime / Tvrtka</label>
                <input id="ime" name="ime" type="text" required minlength="2" maxlength="80" value="<?= old('ime') ?>" autocomplete="name" placeholder="Ime i prezime / Tvrtka"<?= $invalid('ime') ?>>

                <label for="usluga">Područje upita (nije obavezno)</label>
                <select id="usluga" name="usluga">
                    <option value="">Područje upita (nije obavezno)</option>
                    <?php foreach (contact_topics() as $topic): ?>
                        <option value="<?= e($topic) ?>"<?= old('usluga') === e($topic) ? ' selected' : '' ?>><?= e($topic) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="email">E-pošta</label>
                <input id="email" name="email" type="email" required maxlength="254" value="<?= old('email') ?>" autocomplete="email" inputmode="email" aria-describedby="email-error" placeholder="E-pošta"<?= $invalid('email') ?>>
                <p id="email-error" class="field-error" hidden></p>

                <label for="telefon">Broj telefona</label>
                <input id="telefon" name="telefon" type="tel" required maxlength="30" value="<?= old('telefon') ?>" autocomplete="tel" placeholder="Broj telefona"<?= $invalid('telefon') ?>>

                <label for="poruka">Vaš upit</label>
                <textarea id="poruka" name="poruka" required rows="8" maxlength="4000" placeholder="Vaš upit"<?= $invalid('poruka') ?>><?= old('poruka') ?></textarea>

                <p class="form-privacy">Podatke iz obrasca koristimo samo za odgovor na vaš upit. Više o tome pročitajte u <a href="izjava-o-privatnosti.php">Izjavi o privatnosti</a>.</p>

                <button class="button" type="submit">Pošaljite poruku</button>
            </form>
        </div>

        <aside class="contact-aside">
            <p class="contact-name"><?= e((string) site_config('legal_name')) ?></p>
            <p class="contact-note"><?= e((string) site_config('legal_note')) ?></p>
            <address>
                <?= e((string) site_config('address')) ?><br>
                <?= e((string) site_config('city')) ?>
            </address>
            <!-- The office phone, fax and e-mail are in the "Ured" card under Kontakt osobe. -->
            <ul class="contact-lines">
                <li><?= e((string) site_config('hours')) ?></li>
            </ul>
        </aside>
    </div>

    <?php render_contact_people(); ?>

    <section class="contact-map" aria-label="Karta">
        <div class="office-map-frame">
            <iframe
                class="office-map"
                title="Karta ureda, Moše Albaharija 10a, Rijeka"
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
            <a class="button map-card-link" href="<?= e($mapLink) ?>" target="_blank" rel="noopener noreferrer">Otvorite u Google kartama</a>
        </div>
    </section>
</main>
<?php render_footer(); ?>
