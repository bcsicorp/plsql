<?php
/**
 * PHPMailer Integration for Contact Form
 * Uses PHPMailer library for SMTP email sending
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Send contact form email using PHPMailer
 *
 * @param string $name    Sender's name
 * @param string $email   Sender's email
 * @param string $subject Email subject
 * @param string $message Email message
 * @return bool|string    Returns true on success, error message on failure
 */
function sendContactEmail($name, $email, $subject, $message) {
    // Load configuration
    $config = require __DIR__ . '/config.php';

    // Check if PHPMailer is available via Composer
    $autoloadPath = __DIR__ . '/../vendor/autoload.php';
    if (file_exists($autoloadPath)) {
        require_once $autoloadPath;
    } else {
        // Fallback: Check if PHPMailer files exist locally
        $phpmailerPath = __DIR__ . '/../vendor/phpmailer/phpmailer/src/';
        if (file_exists($phpmailerPath . 'PHPMailer.php')) {
            require_once $phpmailerPath . 'Exception.php';
            require_once $phpmailerPath . 'PHPMailer.php';
            require_once $phpmailerPath . 'SMTP.php';
        } else {
            return 'PHPMailer is not installed. Run: composer require phpmailer/phpmailer';
        }
    }

    try {
        $mail = new PHPMailer(true);

        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = $config['smtp']['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['smtp']['username'];
        $mail->Password   = $config['smtp']['password'];
        $mail->SMTPSecure = $config['smtp']['encryption'] === 'tls'
            ? PHPMailer::ENCRYPTION_STARTTLS
            : PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = $config['smtp']['port'];

        // Recipients
        $mail->setFrom($config['mail']['from_email'], $config['mail']['from_name']);
        $mail->addAddress($config['mail']['to_email'], $config['mail']['to_name']);
        $mail->addReplyTo($email, $name);

        // Content
        $mail->isHTML(true);
        $mail->Subject = '[PL/SQL Docs Contact] ' . $subject;
        $mail->Body    = buildEmailBody($name, $email, $subject, $message);
        $mail->AltBody = buildPlainTextBody($name, $email, $subject, $message);

        $mail->send();
        return true;

    } catch (Exception $e) {
        return $mail->ErrorInfo;
    }
}

/**
 * Build HTML email body
 */
function buildEmailBody($name, $email, $subject, $message) {
    $message = nl2br(htmlspecialchars($message));
    $date = date('F j, Y \a\t g:i A');

    return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: white; padding: 20px; border-radius: 8px 8px 0 0; }
        .content { background: #f9fafb; padding: 20px; border: 1px solid #e5e7eb; }
        .footer { background: #f3f4f6; padding: 15px 20px; border-radius: 0 0 8px 8px; font-size: 12px; color: #6b7280; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #374151; font-size: 14px; }
        .value { margin-top: 4px; color: #4b5563; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin:0;">New Contact Form Submission</h2>
            <p style="margin:5px 0 0;opacity:0.9;">PL/SQL Documentation Website</p>
        </div>
        <div class="content">
            <div class="field">
                <div class="label">Name:</div>
                <div class="value">{$name}</div>
            </div>
            <div class="field">
                <div class="label">Email:</div>
                <div class="value"><a href="mailto:{$email}">{$email}</a></div>
            </div>
            <div class="field">
                <div class="label">Subject:</div>
                <div class="value">{$subject}</div>
            </div>
            <div class="field">
                <div class="label">Message:</div>
                <div class="value">{$message}</div>
            </div>
        </div>
        <div class="footer">
            Sent on {$date} via PL/SQL Documentation Contact Form
        </div>
    </div>
</body>
</html>
HTML;
}

/**
 * Build plain text email body (fallback)
 */
function buildPlainTextBody($name, $email, $subject, $message) {
    $date = date('F j, Y \a\t g:i A');
    return <<<TEXT
New Contact Form Submission
===========================

Name: {$name}
Email: {$email}
Subject: {$subject}

Message:
{$message}

---
Sent on {$date} via PL/SQL Documentation Contact Form
TEXT;
}
