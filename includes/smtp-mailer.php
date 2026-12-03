<?php
declare(strict_types=1);

/** Read SMTP configuration from process variables or a private local .env file. */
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

/** Send one UTF-8 multipart message over authenticated SMTP. */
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

    $host = $config['host'];
    $port = $config['port'] > 0 ? $config['port'] : 465;
    $encryption = $config['encryption'];
    $remote = ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $context = stream_context_create(['ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'peer_name' => $host,
        'SNI_enabled' => true,
    ]]);
    $socket = @stream_socket_client($remote, $errorCode, $errorMessage, 15, STREAM_CLIENT_CONNECT, $context);
    if (!is_resource($socket)) {
        throw new RuntimeException('Could not connect to the SMTP server.');
    }
    stream_set_timeout($socket, 15);

    $writeAll = static function (string $data) use ($socket): void {
        $length = strlen($data);
        $written = 0;
        while ($written < $length) {
            $chunkLength = fwrite($socket, substr($data, $written));
            if ($chunkLength === false || $chunkLength === 0) {
                throw new RuntimeException('Could not write to the SMTP connection.');
            }
            $written += $chunkLength;
        }
    };

    $expect = static function (array $accepted) use ($socket): string {
        $response = '';
        do {
            $line = fgets($socket, 515);
            if ($line === false) {
                throw new RuntimeException('SMTP server closed the connection unexpectedly.');
            }
            $response .= $line;
            $continue = isset($line[3]) && $line[3] === '-';
        } while ($continue);

        $code = (int) substr($response, 0, 3);
        if (!in_array($code, $accepted, true)) {
            throw new RuntimeException('SMTP server rejected a mail operation (' . $code . ').');
        }
        return $response;
    };
    $command = static function (string $value, array $accepted) use ($writeAll, $expect): string {
        if (str_contains($value, "\r") || str_contains($value, "\n")) {
            throw new RuntimeException('Could not send an SMTP command.');
        }
        $writeAll($value . "\r\n");
        return $expect($accepted);
    };

    try {
        $expect([220]);
        $helo = preg_replace('/[^A-Za-z0-9.-]/', '', (string) ($_SERVER['SERVER_NAME'] ?? 'localhost')) ?: 'localhost';
        $command('EHLO ' . $helo, [250]);
        if ($encryption === 'tls' || $encryption === 'starttls') {
            $command('STARTTLS', [220]);
            if (stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT) !== true) {
                throw new RuntimeException('Could not establish encrypted SMTP transport.');
            }
            $command('EHLO ' . $helo, [250]);
        } elseif ($encryption !== 'ssl') {
            throw new RuntimeException('SMTP_ENCRYPTION must be ssl, tls, or starttls.');
        }

        $command('AUTH LOGIN', [334]);
        $command(base64_encode($config['username']), [334]);
        $command(base64_encode($config['password']), [235]);
        $command('MAIL FROM:<' . $config['from_email'] . '>', [250]);
        $command('RCPT TO:<' . $toEmail . '>', [250, 251]);
        $command('DATA', [354]);

        $boundary = '=_utm_' . bin2hex(random_bytes(16));
        $fromName = '=?UTF-8?B?' . base64_encode($config['from_name']) . '?=';
        $safeSubject = '=?UTF-8?B?' . base64_encode(str_replace(["\r", "\n"], '', $subject)) . '?=';
        $headers = [
            'Date: ' . date(DATE_RFC2822),
            'From: ' . $fromName . ' <' . $config['from_email'] . '>',
            'To: ' . '=?UTF-8?B?' . base64_encode($toName) . '?= <' . $toEmail . '>',
            'Subject: ' . $safeSubject,
            'MIME-Version: 1.0',
            'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
        ];
        if ($replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $headers[] = 'Reply-To: ' . $replyTo;
        }
        $body = implode("\r\n", $headers) . "\r\n\r\n";
        $body .= '--' . $boundary . "\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n";
        $body .= rtrim(chunk_split(base64_encode($text))) . "\r\n";
        $body .= '--' . $boundary . "\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n";
        $body .= rtrim(chunk_split(base64_encode($html))) . "\r\n--" . $boundary . "--\r\n";
        $body = preg_replace('/(^|\r\n)\./', '$1..', $body) ?? $body;
        $writeAll($body . ".\r\n");
        $expect([250]);
        $command('QUIT', [221]);
    } finally {
        fclose($socket);
    }
}
