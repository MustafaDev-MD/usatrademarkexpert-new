<?php
declare(strict_types=1);

/** Initialize shared site configuration before rendering a page. */
require_once __DIR__ . '/site-config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Return a session-bound token used by public forms. */
function site_csrf_token(): string
{
    if (empty($_SESSION['site_csrf_token'])) {
        $_SESSION['site_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['site_csrf_token'];
}

/** Render the security fields shared by every site form. */
function render_form_security_fields(string $formName): void
{
    echo '<input type="hidden" name="csrf_token" value="' . site_escape(site_csrf_token()) . '">';
    echo '<input type="hidden" name="form_name" value="' . site_escape($formName) . '">';
    echo '<div class="form-trap" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
}

/** Render a public page using its metadata, page template, and shared layout. */
function render_site_page(string $pageKey): void
{
    static $pages;

    if ($pages === null) {
        $pages = require dirname(__DIR__) . '/config/pages.php';
    }

    if (!isset($pages[$pageKey])) {
        http_response_code(404);
        echo 'Page not found.';
        return;
    }

    $page = $pages[$pageKey];
    $pageTitle = $page['title'];
    $pageDescription = $page['description'];
    $pageCanonical = $page['canonical'];
    $pageName = $pageKey;
    $pageStructuredData = site_structured_data();

    require __DIR__ . '/head.php';
    require __DIR__ . '/header.php';
    require dirname(__DIR__) . '/templates/pages/' . $page['template'] . '.php';
    require __DIR__ . '/footer.php';
    require __DIR__ . '/scripts.php';

    echo "\n</body>\n</html>\n";
}

/** Render a reusable template component from the shared component directory. */
function render_component(string $component, array $data = []): void
{
    if (!preg_match('~^[a-z0-9-]+$~D', $component)) {
        throw new InvalidArgumentException('Invalid component name.');
    }

    $componentPath = dirname(__DIR__) . '/templates/components/' . $component . '.php';
    if (!is_file($componentPath)) {
        throw new InvalidArgumentException('Unknown component: ' . $component);
    }

    $componentData = $data;
    require $componentPath;
}

/** Render a page's FAQ items using its shared accordion component. */
function render_page_faq(string $pageKey): void
{
    static $sections;

    if ($sections === null) {
        $sections = require dirname(__DIR__) . '/config/sections.php';
    }

    $faq = $sections['page_faqs'][$pageKey] ?? [];
    render_component('faq-items', [
        'id' => $faq['id'] ?? 'faq-' . $pageKey,
        'items' => $faq['items'] ?? [],
        'accordion_class' => $faq['accordion_class'] ?? 'accordion accordion-ms',
        'open_first' => $faq['open_first'] ?? false,
    ]);
}
