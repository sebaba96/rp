<?php

declare(strict_types=1);

/**
 * Returns the whole site configuration, or one top-level section when a key is given.
 */
function site_config(?string $key = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/config.php';
    }

    if ($key === null) {
        return $config;
    }

    return $config[$key] ?? null;
}

/**
 * Escapes a value so it can be printed safely in HTML text or attributes.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Counts characters with multibyte support when the mbstring extension exists.
 */
function text_length(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value);
    }

    return strlen($value);
}

/**
 * Remembers which navigation item belongs to the page currently being rendered.
 */
function page_key(?string $key = null): string
{
    static $current = '';

    if ($key !== null) {
        $current = $key;
    }

    return $current;
}

/**
 * Returns every service shown on the home cards and the Djelatnosti page.
 */
function get_services(): array
{
    $services = site_config('services');

    return is_array($services) ? $services : [];
}

/**
 * Finds one service by its URL slug, or null when the slug is unknown.
 */
function get_service(string $slug): ?array
{
    foreach (get_services() as $service) {
        if (($service['slug'] ?? '') === $slug) {
            return $service;
        }
    }

    return null;
}

/**
 * Keeps only characters that are safe inside an HTML id derived from a slug.
 */
function slug_id(string $slug): string
{
    $safe = preg_replace('/[^a-z0-9\-]/', '', strtolower($slug));

    return $safe !== null ? $safe : '';
}

/**
 * Reads the logo name from an SVG title, otherwise tidies the filename.
 */
function client_logo_label(string $path, string $filename): string
{
    if (strtolower(pathinfo($filename, PATHINFO_EXTENSION)) === 'svg') {
        $svg = file_get_contents($path);

        if (is_string($svg) && preg_match('/<title>(.*?)<\/title>/s', $svg, $match) === 1) {
            return trim(html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }
    }

    $name = pathinfo($filename, PATHINFO_FILENAME);
    $name = preg_replace('/^\d+-/', '', $name) ?? $name;

    return ucfirst(trim(str_replace(['-', '_'], ' ', $name)));
}

/**
 * Returns the folder that holds the real client logo files.
 */
function client_logo_directory(): string
{
    return dirname(__DIR__) . DIRECTORY_SEPARATOR . '1_logo klijenata';
}

/**
 * Builds a URL for one logo file, encoding the folder name and the filename.
 */
function client_logo_src(string $filename): string
{
    return rawurlencode('1_logo klijenata') . '/' . rawurlencode($filename);
}

/**
 * Shrinks the logos whose bold, filled shapes stand out next to the others.
 * 1 keeps the normal size; 0.7 shows the logo at 70 %.
 */
function client_logo_scale(string $filename): float
{
    $scales = [
        'HEPdd_RGB.png' => 0.7,
        'rpk design.png' => 0.7,
        'De conte.png' => 0.75,
        'GP Krk.png' => 0.75,
        'Plodine.svg' => 0.75,
        'petrol.png' => 0.8,
        'rožić arhitekti.png' => 0.85,
        'INA.webp' => 0.75,
    ];

    return $scales[$filename] ?? 1.0;
}

/**
 * Logos that should sit in the middle of the strip instead of in filename order.
 */
const CLIENT_LOGOS_IN_MIDDLE = ['INA.webp'];

/**
 * Lists every image in "1_logo klijenata", in filename order.
 * Drop a png, jpg, webp, or svg into that folder and it joins the strip.
 */
function get_client_logos(): array
{
    $directory = client_logo_directory();

    if (!is_dir($directory)) {
        return [];
    }

    $allowed = ['svg', 'png', 'jpg', 'jpeg', 'webp'];
    $logos = [];

    foreach (scandir($directory) ?: [] as $file) {
        $path = $directory . DIRECTORY_SEPARATOR . $file;

        if (!is_file($path)) {
            continue;
        }

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed, true)) {
            continue;
        }

        $logos[] = [
            'src' => client_logo_src($file),
            'alt' => client_logo_label($path, $file),
            'scale' => client_logo_scale($file),
            'file' => $file,
        ];
    }

    usort($logos, static function (array $a, array $b): int {
        return strcmp($a['src'], $b['src']);
    });

    $middle = array_values(array_filter($logos, static fn (array $logo): bool => in_array($logo['file'], CLIENT_LOGOS_IN_MIDDLE, true)));
    $rest = array_values(array_filter($logos, static fn (array $logo): bool => !in_array($logo['file'], CLIENT_LOGOS_IN_MIDDLE, true)));
    array_splice($rest, intdiv(count($rest), 2), 0, $middle);

    return $rest;
}

/**
 * Repeats the logo list into two equal halves so the strip can loop without a gap.
 */
function marquee_logos(array $logos): array
{
    if ($logos === []) {
        return [];
    }

    $half = [];
    $minimum = 10;
    $sets = (int) ceil($minimum / count($logos));

    for ($set = 0; $set < $sets; $set++) {
        foreach ($logos as $logo) {
            $half[] = $logo;
        }
    }

    $track = [];

    foreach ([1, 2] as $copy) {
        foreach ($half as $logo) {
            $logo['copy'] = $copy;
            $track[] = $logo;
        }
    }

    return $track;
}

/**
 * Sets how long one full pass of the logo strip lasts.
 * A longer row gets more time so the logos do not rush past.
 */
function marquee_duration(int $logosInOneHalf): int
{
    return max(120, $logosInOneHalf * 8);
}

/**
 * Returns the contact-form token, creating one for this session when needed.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

/**
 * Checks that a submitted contact form carries the token from this session.
 */
function verify_csrf(): bool
{
    $sent = $_POST['csrf'] ?? '';
    $known = $_SESSION['csrf'] ?? '';

    return is_string($sent)
        && is_string($known)
        && $known !== ''
        && hash_equals($known, $sent);
}

/**
 * Stores a one-time message to show after a redirect.
 */
function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

/**
 * Reads and removes a one-time message.
 */
function take_flash(string $key): string
{
    $message = (string) ($_SESSION['flash'][$key] ?? '');
    unset($_SESSION['flash'][$key]);

    return $message;
}

/**
 * Remembers the contact fields so a failed submit can refill the form.
 */
function set_old(array $input): void
{
    $_SESSION['old'] = $input;
}

/**
 * Forgets the saved contact fields after a successful send.
 */
function clear_old(): void
{
    unset($_SESSION['old']);
}

/**
 * Returns one previously typed contact field, already escaped for HTML.
 */
function old(string $key): string
{
    $value = $_SESSION['old'][$key] ?? '';

    return e(is_string($value) ? $value : '');
}

/**
 * Checks the contact form and returns a list of messages the visitor needs to fix.
 */
function validate_contact(array $input): array
{
    $errors = [];
    $name = trim((string) ($input['ime'] ?? ''));
    $email = trim((string) ($input['email'] ?? ''));
    $phone = trim((string) ($input['telefon'] ?? ''));
    $message = trim((string) ($input['poruka'] ?? ''));

    if ($name === '' || text_length($name) > 120) {
        $errors[] = 'Upišite ime i prezime, najviše 120 znakova.';
    }

    if ($email === '' || text_length($email) > 160) {
        $errors[] = 'Upišite adresu e-pošte.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false || preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/u', $email) !== 1) {
        $errors[] = 'Upišite ispravnu adresu e-pošte.';
    }

    if ($phone !== '' && !preg_match('/^[0-9+().\/\s-]{6,40}$/', $phone)) {
        $errors[] = 'Telefon smije sadržavati znamenke, razmake i znakove + ( ) / -';
    }

    if (text_length($message) < 10 || text_length($message) > 4000) {
        $errors[] = 'Poruka treba imati između 10 i 4000 znakova.';
    }

    return $errors;
}

/**
 * Appends one contact message to the private log outside direct browsing.
 */
function save_contact_message(array $message): bool
{
    $directory = dirname(__DIR__) . '/data';

    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        return false;
    }

    $line = json_encode($message, JSON_UNESCAPED_UNICODE);

    if ($line === false) {
        return false;
    }

    return rewrite_contact_messages($directory . '/poruke.jsonl', $line);
}

/**
 * Deletes stored contact messages older than the retention period, so they go away
 * even when no new message arrives. Runs on every visit to the contact page.
 */
function purge_contact_messages(): void
{
    $file = dirname(__DIR__) . '/data/poruke.jsonl';

    if (is_file($file)) {
        rewrite_contact_messages($file, null);
    }
}

/**
 * Rewrites the message file without expired messages, adding $newLine when given.
 */
function rewrite_contact_messages(string $file, ?string $newLine): bool
{
    $handle = fopen($file, 'c+');

    if ($handle === false) {
        return false;
    }

    try {
        if (!flock($handle, LOCK_EX)) {
            return false;
        }

        // Keeps only messages younger than the retention period promised in the
        // privacy statement, then adds the new one.
        $kept = array_values(array_filter(
            explode("\n", (string) stream_get_contents($handle)),
            static fn (string $stored): bool => !contact_message_expired($stored)
        ));

        if ($newLine !== null) {
            $kept[] = $newLine;
        }

        return ftruncate($handle, 0)
            && rewind($handle)
            && fwrite($handle, $kept === [] ? '' : implode("\n", $kept) . "\n") !== false
            && fflush($handle);
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

/**
 * How long contact messages are kept, as stated in the privacy statement.
 */
const CONTACT_MESSAGE_RETENTION = '-2 years';

/**
 * Tells whether one stored line is empty or a message older than the retention period.
 * A line whose date cannot be read is kept, so nothing is lost by mistake.
 */
function contact_message_expired(string $stored): bool
{
    if (trim($stored) === '') {
        return true;
    }

    $record = json_decode($stored, true);
    $sent = is_array($record) ? strtotime((string) ($record['vrijeme'] ?? '')) : false;

    return $sent !== false && $sent < strtotime(CONTACT_MESSAGE_RETENTION);
}

/**
 * Turns raw contact input into the plain-text record that gets stored.
 */
function contact_record(array $input): array
{
    return [
        'ime' => trim(strip_tags((string) ($input['ime'] ?? ''))),
        'email' => trim((string) ($input['email'] ?? '')),
        'telefon' => trim(strip_tags((string) ($input['telefon'] ?? ''))),
        'poruka' => trim(strip_tags((string) ($input['poruka'] ?? ''))),
        'vrijeme' => date('c'),
    ];
}

/**
 * Handles a contact POST: validates, stores the message, then redirects.
 * Returns validation messages when the form needs to be shown again.
 * A normal visit forgets any previously typed values so the form starts empty.
 */
function handle_contact_post(): array
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        purge_contact_messages();
        clear_old();

        return [];
    }

    if (!verify_csrf()) {
        return ['Obrada obrasca nije uspjela. Osvježite stranicu i pokušajte ponovno.'];
    }

    if (trim((string) ($_POST['website'] ?? '')) !== '') {
        set_flash('contact', 'Poruka je zaprimljena. Javit ćemo se u radnom vremenu.');
        header('Location: kontakt.php');
        exit;
    }

    $errors = validate_contact($_POST);

    if ($errors !== []) {
        set_old([
            'ime' => trim((string) ($_POST['ime'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'telefon' => trim((string) ($_POST['telefon'] ?? '')),
            'poruka' => trim((string) ($_POST['poruka'] ?? '')),
        ]);

        return $errors;
    }

    if (!save_contact_message(contact_record($_POST))) {
        return ['Poruku trenutačno nije moguće spremiti. Nazovite ured ili pišite izravno na e-poštu.'];
    }

    clear_old();
    unset($_SESSION['csrf']);
    set_flash('contact', 'Poruka je zaprimljena. Javit ćemo se u radnom vremenu.');
    header('Location: kontakt.php');
    exit;
}

/**
 * Prints the document head, skip link, and the site navigation.
 * $extraCss names one more stylesheet in assets/css, loaded after the main one; a page
 * that passes it is a trial copy, so it is also kept out of search engines.
 */
function render_header(string $title, string $description, string $page, bool $withHero = false, string $extraCss = ''): void
{
    page_key($page);
    $siteName = (string) site_config('name');
    $documentTitle = $page === 'home' ? $siteName : $title . ' · ' . $siteName;
    ?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($documentTitle) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <?php // Fonts and the 3D viewer are served from this site, so no visitor data goes to Google. ?>
    <link rel="preload" href="assets/fonts/Exo2-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/css/fonts.css?v=<?= e((string) filemtime(dirname(__DIR__) . '/assets/css/fonts.css')) ?>">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= e((string) filemtime(dirname(__DIR__) . '/assets/css/style.css')) ?>">
    <?php if ($extraCss !== ''): ?>
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="assets/css/<?= e($extraCss) ?>?v=<?= e((string) filemtime(dirname(__DIR__) . '/assets/css/' . $extraCss)) ?>">
    <?php endif; ?>
    <?php if ($withHero): ?>
    <script type="module" src="assets/js/vendor/model-viewer-4.4.0.min.js"></script>
    <script type="module" src="assets/js/hero.js?v=<?= e((string) filemtime(dirname(__DIR__) . '/assets/js/hero.js')) ?>"></script>
    <?php endif; ?>
</head>
<body class="page-<?= e($page) ?>">
<a class="skip-link" href="#sadrzaj">Preskoči na sadržaj</a>
<?php render_nav(); ?>
    <?php
}

/**
 * Prints the top navigation and marks the page that is open.
 */
function render_nav(): void
{
    $links = site_config('nav');
    $current = page_key();
    ?>
<header class="site-nav">
    <a class="brand" href="index.php">
        <img class="brand-logo" src="assets/images/logo-znak.png" width="188" height="192" alt="">
        <span class="brand-mark" aria-hidden="true"></span>
        <span class="brand-text">
            <strong>Rijekaprojekt</strong>
            <small>Energetika</small>
        </span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="glavni-izbornik">
        <span class="nav-toggle-lines" aria-hidden="true"></span>
        <span class="visually-hidden">Izbornik</span>
    </button>
    <nav id="glavni-izbornik" class="nav-links" aria-label="Glavni izbornik">
        <?php foreach ($links as $link): ?>
            <a
                href="<?= e($link['href']) ?>"
                <?= $current === $link['page'] ? 'aria-current="page"' : '' ?>
            ><?= e($link['label']) ?></a>
        <?php endforeach; ?>
    </nav>
</header>
    <?php
}

/**
 * Prints the contact people from the config. The same markup serves every layout:
 * - 'rows': a list of rows (style.css), restyled as cards on kontakt2 (kontakt2.css);
 * - 'slider': tall cards in a strip that scrolls sideways (style.css, kontakt3), with a
 *   progress bar and an arrow;
 * - 'grid': cards in rows of three (style.css, Kontakt), with a sixth card for the office
 *   (its phone, fax and e-mail), so the five people and the office make two full rows.
 * The e-mail may break after "@" when space is narrow.
 */
function render_contact_people(string $layout = 'rows'): void
{
    $people = (array) site_config('team');

    if ($people === []) {
        return;
    }

    $slider = $layout === 'slider';
    $grid = $layout === 'grid';
    [$officeUser, $officeDomain] = array_pad(explode('@', (string) site_config('email'), 2), 2, '');
    ?>
    <section class="team<?= $slider ? ' team-slider' : '' ?><?= $grid ? ' team-grid' : '' ?>" aria-labelledby="kontakt-osobe">
        <h2 id="kontakt-osobe" class="team-title">Kontakt osobe</h2>
        <ul class="team-list" id="kontakt-osobe-popis">
            <?php foreach ($people as $person): ?>
                <?php [$user, $domain] = array_pad(explode('@', (string) $person['email'], 2), 2, ''); ?>
                <li class="team-person">
                    <p class="team-who">
                        <span class="team-name"><?= e((string) $person['name']) ?></span>
                        <span class="team-degree"><?= e((string) $person['degree']) ?></span>
                    </p>
                    <a class="team-phone" href="tel:<?= e((string) $person['mobile_href']) ?>"><?= e((string) $person['mobile']) ?></a>
                    <a class="team-mail" href="mailto:<?= e((string) $person['email']) ?>"><?= e($user) ?>@<wbr><?= e($domain) ?></a>
                </li>
            <?php endforeach; ?>
            <?php if ($grid): ?>
                <li class="team-person team-office">
                    <p class="team-who">
                        <span class="team-name">Ured</span>
                    </p>
                    <a class="team-phone" href="tel:<?= e((string) site_config('phone_href')) ?>"><?= e((string) site_config('phone')) ?></a>
                    <span class="team-fax">Faks <?= e((string) site_config('fax')) ?></span>
                    <a class="team-mail" href="mailto:<?= e((string) site_config('email')) ?>"><?= e($officeUser) ?>@<wbr><?= e($officeDomain) ?></a>
                </li>
            <?php endif; ?>
        </ul>
        <?php if ($slider): ?>
            <div class="team-nav" hidden>
                <span class="team-progress" aria-hidden="true"><span class="team-progress-bar"></span></span>
                <button class="team-next" type="button" aria-controls="kontakt-osobe-popis" aria-label="Sljedeće kontakt osobe">
                    <svg viewBox="0 0 44 24" width="44" height="24" aria-hidden="true" focusable="false"><path d="M1 12h41M31 1l11 11-11 11" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                </button>
            </div>
        <?php endif; ?>
    </section>
    <?php
}

/**
 * Prints the registry block and closes the document.
 */
function render_footer(): void
{
    $name = (string) site_config('legal_name');
    $note = (string) site_config('legal_note');
    $address = (string) site_config('address');
    $city = (string) site_config('city');
    $phone = (string) site_config('phone');
    $phoneHref = (string) site_config('phone_href');
    $email = (string) site_config('email');
    ?>
<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <p class="footer-name"><?= e($name) ?></p>
            <p class="footer-note"><?= e($note) ?></p>
            <p class="footer-address">
                <?= e($address) ?>, <?= e($city) ?><br>
                <a href="tel:<?= e($phoneHref) ?>"><?= e($phone) ?></a>
                · <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
            </p>
            <p class="footer-contact"><a href="kontakt.php#kontakt-obrazac">Pošaljite poruku</a></p>
        </div>
        <dl class="legal">
            <div>
                <dt>MBS</dt>
                <dd><?= e((string) site_config('mbs')) ?></dd>
            </div>
            <div>
                <dt>OIB</dt>
                <dd><?= e((string) site_config('oib')) ?></dd>
            </div>
            <div>
                <dt>IBAN</dt>
                <dd><?= e((string) site_config('iban')) ?></dd>
            </div>
        </dl>
    </div>
    <div class="footer-bottom">
        <p class="footer-copy">© <?= e(date('Y')) ?> <?= e($name) ?></p>
        <a class="footer-policy" href="izjava-o-privatnosti.php"<?= page_key() === 'privacy' ? ' aria-current="page"' : '' ?>>Izjava o privatnosti</a>
    </div>
</footer>
<script src="assets/js/main.js?v=<?= e((string) filemtime(dirname(__DIR__) . '/assets/js/main.js')) ?>"></script>
</body>
</html>
    <?php
}
