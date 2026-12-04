<?php

declare(strict_types=1);

/*
 * Mail settings for the contact form.
 *
 * Copy this file to includes/mail-config.php on the server and fill in the real values there.
 * mail-config.php is listed in .gitignore, so the SMTP password never ends up in git.
 * While mail-config.php is missing, the form still stores each message on the server, but
 * tells the visitor to phone because nothing is e-mailed.
 */

// Where contact messages are sent. Leave empty to send nothing.
const MAIL_RECIPIENT = '';

// The sender shown on the message. Use an address on the site's own domain, or the
// receiving server may treat the message as spam. The visitor's address goes in Reply-To.
const MAIL_FROM = 'web@rijekaprojekt-energetika.hr';
const MAIL_FROM_NAME = 'Web stranica Rijekaprojekt Energetika';

// SMTP server of the mail provider. Leave MAIL_SMTP_HOST empty to use PHP's mail()
// function, which works on most shared hosting without any other settings.
const MAIL_SMTP_HOST = '';
// 465 = SSL from the start ('ssl'), 587 = STARTTLS ('tls'), 25 = no encryption ('').
const MAIL_SMTP_PORT = 465;
const MAIL_SMTP_SECURE = 'ssl';
const MAIL_SMTP_USER = '';
const MAIL_SMTP_PASSWORD = '';
// Seconds to wait for the SMTP server before giving up.
const MAIL_SMTP_TIMEOUT = 15;
