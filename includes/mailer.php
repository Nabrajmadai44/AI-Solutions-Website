<?php
/**
 * includes/mailer.php
 * PHPMailer helper — returns a configured PHPMailer instance
 * Uses Gmail SMTP with App Password
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/phpmailer/Exception.php';
require_once __DIR__ . '/../vendor/phpmailer/PHPMailer.php';
require_once __DIR__ . '/../vendor/phpmailer/SMTP.php';

// ── SMTP Credentials ──────────────────────────────────────────────
define('MAIL_FROM',     'nabrajmadai21@gmail.com');
define('MAIL_FROM_NAME','AI-Solutions Admin');
define('SMTP_HOST',     'smtp.gmail.com');
define('SMTP_PORT',     587);
define('SMTP_USER',     'nabrajmadai21@gmail.com');
define('SMTP_PASS',     'lyfrzpnithonhpaj');   // Gmail App Password (no spaces) ✓
// ─────────────────────────────────────────────────────────────────

/**
 * createMailer()
 * Returns a ready-to-use PHPMailer instance.
 */
function createMailer(): PHPMailer
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';
    $mail->Timeout    = 30;

    // ── Bypass SSL cert verification for localhost/XAMPP ──────────
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ],
    ];
    // ─────────────────────────────────────────────────────────────

    $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
    $mail->isHTML(true);

    return $mail;
}
