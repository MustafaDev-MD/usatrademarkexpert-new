<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

require_once dirname(__DIR__) . '/vendor/autoload.php';

/** Read SMTP configuration from process variables or the private project .env file. */
function site_mail_config(): array
{
    static $config;
    if (is_array($config)) {
        return $config;
    }

    $envPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
    if (is_file($envPath) && is_readable($envPath)) {
        foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = array_map('trim', explode('=', $line, 2));
            if (preg_match('/^[A-Z][A-Z0-9_]*$/', $key) && getenv($key) === false) {
                $value = trim($value, "\"'");
                putenv($key . '=' . $value);
            }
        }
    }

    $read = static fn(string $key, string $default = ''): string => trim((string) (getenv($key) !== false ? getenv($key) : $default));
    $config = [
        'host' => $read('SMTP_HOST', 'smtp.hostinger.com'),
        'port' => (int) $read('SMTP_PORT', '465'),
        'encryption' => strtolower($read('SMTP_ENCRYPTION', 'ssl')),
        'username' => $read('SMTP_USERNAME'),
        'password' => $read('SMTP_PASSWORD'),
        'from_email' => $read('MAIL_FROM_ADDRESS', $read('SMTP_USERNAME')),
        'from_name' => $read('MAIL_FROM_NAME', 'USA Trademark Expert'),
        'to_email' => $read('MAIL_TO_ADDRESS', 'legal@usatrademarkexpert.com'),
        'to_name' => $read('MAIL_TO_NAME', 'USA Trademark Expert'),
    ];

    return $config;
}

/** Send one UTF-8 multipart message using PHPMailer and the configured SMTP server. */
function site_smtp_send(string $toEmail, string $toName, string $subject, string $html, string $text, ?string $replyTo = null): void
{
    $config = site_mail_config();
    foreach (['host', 'username', 'password', 'from_email', 'to_email'] as $required) {
        if ($config[$required] === '') {
            throw new RuntimeException('SMTP is not configured.');
        }
    }
    if (!filter_var($config['from_email'], FILTER_VALIDATE_EMAIL) || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('SMTP sender or recipient address is invalid.');
    }

    $mailer = new PHPMailer(true);
    try {
        $mailer->isSMTP();
        $mailer->Host = $config['host'];
        $mailer->Port = $config['port'] > 0 ? $config['port'] : 465;
        $mailer->SMTPAuth = true;
        $mailer->Username = $config['username'];
        $mailer->Password = $config['password'];
        $mailer->Timeout = 20;
        $mailer->SMTPKeepAlive = false;

        if ($config['encryption'] === 'ssl') {
            $mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } elseif (in_array($config['encryption'], ['tls', 'starttls'], true)) {
            $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            throw new RuntimeException('SMTP_ENCRYPTION must be ssl, tls, or starttls.');
        }

        $mailer->CharSet = PHPMailer::CHARSET_UTF8;
        $mailer->Encoding = PHPMailer::ENCODING_BASE64;
        $mailer->setFrom($config['from_email'], $config['from_name']);
        $mailer->addAddress($toEmail, $toName);
        if ($replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $mailer->addReplyTo($replyTo);
        }
        $mailer->Subject = $subject;
        $mailer->isHTML(true);
        $mailer->Body = $html;
        $mailer->AltBody = $text;
        $mailer->send();
    } catch (Throwable $exception) {
        // Keep SMTP diagnostics in the local/server log, never in the public response.
        $detail = $mailer->ErrorInfo !== '' ? $mailer->ErrorInfo : $exception->getMessage();
        throw new RuntimeException('PHPMailer send failed: ' . $detail, (int) $exception->getCode(), $exception);
    }
}
