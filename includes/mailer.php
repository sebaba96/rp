<?php

declare(strict_types=1);

/*
 * Sends contact-form messages by e-mail, using the constants from mail-config.php
 * (or from mail-config.example.php while the real file is missing).
 */

if (is_file(__DIR__ . '/mail-config.php')) {
    require_once __DIR__ . '/mail-config.php';
} else {
    require_once __DIR__ . '/mail-config.example.php';
}

/**
 * Returns the address contact messages go to, or '' when sending is not set up.
 */
function contact_recipient(): string
{
    $recipient = trim(MAIL_RECIPIENT);

    return filter_var($recipient, FILTER_VALIDATE_EMAIL) !== false ? $recipient : '';
}

/**
 * E-mails one contact message to the office. Returns true when the mail server accepted it.
 */
function send_contact_message(string $name, string $email, string $phone, string $message, string $topic = ''): bool
{
    $recipient = contact_recipient();

    if ($recipient === '') {
        return false;
    }

    $name = one_line($name);
    $email = one_line($email);
    $subject = 'Upit s web stranice: ' . ($topic !== '' ? $topic : 'opći upit') . ' – ' . $name;
    $body = "Ime i prezime / Tvrtka: {$name}\n"
        . "E-pošta: {$email}\n"
        . "Telefon: {$phone}\n"
        . 'Područje upita: ' . ($topic !== '' ? $topic : '—') . "\n"
        . 'Jezik stranice: ' . (current_lang() === 'en' ? 'engleski' : 'hrvatski') . "\n"
        . 'Poslano: ' . date('d.m.Y. H:i') . "\n\n"
        . $message . "\n";

    $headers = [
        'From' => encode_header(MAIL_FROM_NAME) . ' <' . MAIL_FROM . '>',
        'Reply-To' => encode_header($name) . ' <' . $email . '>',
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ];
    $encodedBody = chunk_split(base64_encode(str_replace("\n", "\r\n", $body)));

    if (trim(MAIL_SMTP_HOST) === '') {
        return @mail($recipient, encode_header($subject), $encodedBody, $headers, '-f' . MAIL_FROM);
    }

    $headers = [
        'Date' => date('r'),
        'To' => '<' . $recipient . '>',
        'Subject' => encode_header($subject),
        'Message-ID' => '<' . bin2hex(random_bytes(12)) . '@' . substr(strrchr(MAIL_FROM, '@'), 1) . '>',
    ] + $headers;

    return smtp_send($recipient, $headers, $encodedBody);
}

/**
 * Removes line breaks so a value cannot add extra mail headers.
 */
function one_line(string $value): string
{
    return trim(str_replace(["\r", "\n"], ' ', $value));
}

/**
 * Encodes a header value so letters such as č and ž arrive intact.
 */
function encode_header(string $value): string
{
    return '=?UTF-8?B?' . base64_encode(one_line($value)) . '?=';
}

/**
 * Delivers one message through the SMTP server from mail-config.php.
 * The body is base64, so no line in it can start with a dot.
 */
function smtp_send(string $recipient, array $headers, string $body): bool
{
    $secure = strtolower(MAIL_SMTP_SECURE);
    $address = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . MAIL_SMTP_HOST . ':' . MAIL_SMTP_PORT;
    $socket = @stream_socket_client($address, $code, $error, MAIL_SMTP_TIMEOUT);

    if ($socket === false) {
        error_log("Kontakt: SMTP veza nije uspjela ({$error})");

        return false;
    }

    stream_set_timeout($socket, MAIL_SMTP_TIMEOUT);
    $host = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), PHP_URL_HOST) ?: 'localhost';

    try {
        smtp_expect($socket, 220);
        smtp_command($socket, 'EHLO ' . $host, 250);

        if ($secure === 'tls') {
            smtp_command($socket, 'STARTTLS', 220);

            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('STARTTLS nije uspio');
            }

            smtp_command($socket, 'EHLO ' . $host, 250);
        }

        if (MAIL_SMTP_USER !== '') {
            smtp_command($socket, 'AUTH LOGIN', 334);
            smtp_command($socket, base64_encode(MAIL_SMTP_USER), 334);
            smtp_command($socket, base64_encode(MAIL_SMTP_PASSWORD), 235);
        }

        smtp_command($socket, 'MAIL FROM:<' . MAIL_FROM . '>', 250);
        smtp_command($socket, 'RCPT TO:<' . $recipient . '>', 250);
        smtp_command($socket, 'DATA', 354);

        $lines = '';
        foreach ($headers as $name => $value) {
            $lines .= $name . ': ' . $value . "\r\n";
        }

        smtp_command($socket, $lines . "\r\n" . $body . "\r\n.", 250);
        smtp_command($socket, 'QUIT', 221);

        return true;
    } catch (RuntimeException $exception) {
        error_log('Kontakt: slanje e-pošte nije uspjelo (' . $exception->getMessage() . ')');

        return false;
    } finally {
        fclose($socket);
    }
}

/**
 * Sends one SMTP command and checks the server's reply code.
 *
 * @param resource $socket
 */
function smtp_command($socket, string $command, int $expected): void
{
    fwrite($socket, $command . "\r\n");
    smtp_expect($socket, $expected);
}

/**
 * Reads the server's (possibly multi-line) reply and checks its code.
 *
 * @param resource $socket
 */
function smtp_expect($socket, int $expected): void
{
    $reply = '';

    while (($line = fgets($socket, 515)) !== false) {
        $reply .= $line;

        // The last line of a reply has a space after the code, the others a dash.
        if (strlen($line) < 4 || $line[3] === ' ') {
            break;
        }
    }

    if ((int) substr($reply, 0, 3) !== $expected) {
        throw new RuntimeException('SMTP odgovor: ' . trim($reply));
    }
}
