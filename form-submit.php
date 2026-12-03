<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/smtp-mailer.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

function form_response(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    form_response(405, ['success' => false, 'message' => 'This form only accepts a submitted request.']);
}

$formName = trim((string) ($_POST['form_name'] ?? ''));
$formLabels = [
    'contact' => 'Contact request',
    'international-registration' => 'International Registration request',
    'trademark-search' => 'Trademark Search request',
    'trademark-registration' => 'Trademark Registration request',
    'trademark-renewal' => 'Trademark Renewal request',
    'trademark-monitoring' => 'Trademark Monitoring request',
    'comprehensive-search' => 'Comprehensive Search request',
    'office-action-response' => 'Office Action Response request',
];
$requiredByForm = [
    'contact' => ['name', 'email', 'message'],
    'international-registration' => ['customer_full_name', 'customer_email', 'customer_phone', 'mark'],
    'trademark-search' => ['name', 'email', 'phone', 'mark'],
    'trademark-registration' => ['mark_name', 'mark_type', 'in_use', 'industry', 'goods', 'customer_full_name', 'customer_email', 'customer_phone'],
    'trademark-renewal' => ['mark_name', 'mark_type', 'in_use', 'industry', 'goods', 'customer_full_name', 'customer_email', 'customer_phone'],
    'trademark-monitoring' => ['mark_name', 'mark_type', 'in_use', 'industry', 'goods', 'customer_full_name', 'customer_email', 'customer_phone'],
    'comprehensive-search' => ['mark_name', 'mark_type', 'in_use', 'industry', 'goods', 'customer_full_name', 'customer_email', 'customer_phone'],
    'office-action-response' => ['mark_name', 'mark_type', 'in_use', 'industry', 'goods', 'customer_full_name', 'customer_email', 'customer_phone'],
];
if (!isset($formLabels[$formName])) {
    form_response(400, ['success' => false, 'message' => 'We could not identify this form. Please reload the page and try again.']);
}

$token = (string) ($_POST['csrf_token'] ?? '');
if ($token === '' || !hash_equals(site_csrf_token(), $token)) {
    form_response(419, ['success' => false, 'message' => 'Your session expired. Reload this page and submit the form again.']);
}

// Silently discard automated spam submissions that fill the hidden honeypot.
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    form_response(200, ['success' => true, 'message' => 'Thank you. Your request has been received.']);
}

$fields = [];
$fieldErrors = [];
foreach ($_POST as $key => $rawValue) {
    if (!is_string($key) || !is_scalar($rawValue) || in_array($key, ['csrf_token', 'form_name', 'website', 'consent'], true)) {
        continue;
    }
    if (preg_match('/^(?:gclid|fbclid|msclkid|full_url|__.*|data_.*)$/', $key)) {
        continue;
    }
    $value = trim(str_replace(["\r\n", "\r"], "\n", strip_tags((string) $rawValue)));
    if (mb_strlen($value) > 2500) {
        $fieldErrors[$key] = 'This field is too long. Please shorten it and try again.';
    }
    if ($value !== '') {
        $fields[$key] = mb_substr($value, 0, 2500);
    }
}

// Validate every HTML required control on the server, including fields in later form steps.
foreach ($_POST as $key => $value) {
    if (!is_string($key) || !is_scalar($value)) {
        continue;
    }
    if ($key === 'consent' && !in_array((string) $value, ['on', '1', 'yes'], true)) {
        $fieldErrors[$key] = 'Please accept the Terms and Privacy Policy to continue.';
    }
}
if (!isset($_POST['consent'])) {
    $fieldErrors['consent'] = 'Please accept the Terms and Privacy Policy to continue.';
}
foreach ($requiredByForm[$formName] as $requiredKey) {
    if (!isset($_POST[$requiredKey]) || !is_scalar($_POST[$requiredKey]) || trim((string) $_POST[$requiredKey]) === '') {
        $fieldErrors[$requiredKey] = 'This field is required.';
    }
}

$name = '';
foreach (['name', 'customer_full_name', 'full_name'] as $key) {
    if (isset($fields[$key])) {
        $name = $fields[$key];
        break;
    }
}
$email = '';
foreach (['email', 'customer_email'] as $key) {
    if (isset($fields[$key])) {
        $email = $fields[$key];
        break;
    }
}
if ($name === '' || mb_strlen($name) < 2) {
    $fieldErrors[isset($_POST['customer_full_name']) ? 'customer_full_name' : (isset($_POST['full_name']) ? 'full_name' : 'name')] = 'Enter your full name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254) {
    $fieldErrors[isset($_POST['customer_email']) ? 'customer_email' : 'email'] = 'Enter a valid email address.';
}
$phone = $fields['phone'] ?? $fields['customer_phone'] ?? '';
if ($phone !== '' && strlen(preg_replace('/\D/', '', $phone) ?? '') < 7) {
    $fieldErrors[isset($_POST['customer_phone']) ? 'customer_phone' : 'phone'] = 'Enter a valid phone number or leave this field blank.';
}
if ($fieldErrors !== []) {
    form_response(422, ['success' => false, 'message' => 'Please correct the highlighted fields and try again.', 'errors' => $fieldErrors]);
}

$now = time();
$recent = array_values(array_filter($_SESSION['form_submissions'] ?? [], static fn($at): bool => is_int($at) && $now - $at < 300));
if (count($recent) >= 5) {
    form_response(429, ['success' => false, 'message' => 'Please wait a few minutes before sending another request.']);
}
$_SESSION['form_submissions'] = [...$recent, $now];

$config = site_mail_config();
if ($config['username'] === '' || $config['password'] === '' || $config['from_email'] === '' || $config['to_email'] === '') {
    error_log('Form email not sent: SMTP settings are missing.');
    form_response(503, ['success' => false, 'message' => 'Our email service is not configured yet. Please call +1 (424) 367-2040 or email legal@usatrademarkexpert.com.']);
}

$details = [];
foreach ($fields as $key => $value) {
    if (in_array($key, ['name', 'customer_full_name', 'full_name', 'email', 'customer_email', 'phone', 'customer_phone'], true)) {
        continue;
    }
    $label = ucwords(str_replace(['_', '-'], ' ', $key));
    $details[$label] = $value;
}
$label = $formLabels[$formName];
$safe = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$rows = '';
foreach (['Name' => $name, 'Email' => $email, 'Phone' => $phone] + $details as $fieldLabel => $value) {
    if ($value === '') {
        continue;
    }
    $rows .= '<tr><th align="left" style="padding:12px 14px;border-bottom:1px solid #eee5dc;color:#5D2706;width:32%;vertical-align:top">' . $safe((string) $fieldLabel) . '</th><td style="padding:12px 14px;border-bottom:1px solid #eee5dc;color:#37271E;white-space:pre-wrap">' . nl2br($safe((string) $value)) . '</td></tr>';
}
$brandHeader = '<tr><td style="background:#FFC56B;padding:22px 28px;color:#5D2706;font:bold 22px Arial,sans-serif">USA Trademark Expert</td></tr>';
$emailShell = static fn(string $title, string $content) => '<!doctype html><html><body style="margin:0;background:#fff8f2;font-family:Arial,sans-serif;color:#37271E"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:28px 12px;background:#fff8f2"><tr><td align="center"><table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#fff;border:1px solid #37271E;border-radius:14px;overflow:hidden">' . $brandHeader . '<tr><td style="padding:28px"><h1 style="margin:0 0 18px;color:#5D2706;font-size:23px">' . $safe($title) . '</h1>' . $content . '<p style="margin:24px 0 0;color:#6f625a;font-size:13px">USA Trademark Expert<br><a style="color:#5D2706" href="mailto:legal@usatrademarkexpert.com">legal@usatrademarkexpert.com</a> · +1 (424) 367-2040</p></td></tr></table></td></tr></table></body></html>';

$adminHtml = $emailShell($label, '<p style="margin:0 0 18px">A new website request was submitted.</p><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse">' . $rows . '</table>');
$adminText = $label . "\n\n";
foreach (['Name' => $name, 'Email' => $email, 'Phone' => $phone] + $details as $fieldLabel => $value) {
    if ($value !== '') {
        $adminText .= $fieldLabel . ': ' . $value . "\n";
    }
}
$customerHtml = $emailShell('We received your request', '<p style="margin:0 0 14px">Hi ' . $safe($name) . ',</p><p style="margin:0 0 14px">Thank you for contacting USA Trademark Expert about your ' . $safe($label) . '. Our team will review your message and follow up shortly.</p><p style="margin:0">If you need immediate assistance, call <a style="color:#5D2706" href="tel:+14243672040">+1 (424) 367-2040</a>.</p>');
$customerText = "Hi {$name},\n\nThank you for contacting USA Trademark Expert about your {$label}. Our team will review your message and follow up shortly.\n\nFor immediate assistance, call +1 (424) 367-2040.";

try {
    site_smtp_send($config['to_email'], $config['to_name'], $label . ' — ' . $name, $adminHtml, $adminText, $email);
} catch (Throwable $exception) {
    error_log('Form notification email failed: ' . $exception->getMessage());
    form_response(502, ['success' => false, 'message' => 'We could not send your request right now. Please try again or contact us by phone or email.']);
}

$confirmationSent = true;
try {
    site_smtp_send($email, $name, 'We received your request — USA Trademark Expert', $customerHtml, $customerText);
} catch (Throwable $exception) {
    $confirmationSent = false;
    error_log('Form confirmation email failed: ' . $exception->getMessage());
}

form_response(200, [
    'success' => true,
    'message' => $confirmationSent
        ? 'Your request has been sent successfully. A confirmation email is on its way.'
        : 'Your request has been sent successfully. Our team will follow up shortly.',
]);
