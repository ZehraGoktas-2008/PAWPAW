<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('pawpaw_session');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => APP_BASE_URL,
    ]);
    session_start();
}

function db(): PDO
{
    static $pdo;
    if (!$pdo) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return APP_BASE_URL . ($path === '' ? '/' : '/' . ltrim($path, '/'));
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('Oturum doğrulanamadı. Lütfen sayfayı yenileyip tekrar deneyin.');
    }
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        flash('error', 'Bu sayfayı görmek için giriş yapın.');
        header('Location: ' . url('giris.php'));
        exit;
    }
    return $user;
}

function require_admin(): array
{
    $user = require_login();
    if (($user['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Bu sayfaya erişim yetkiniz yok.');
    }
    return $user;
}

function require_verified_user(): array
{
    $user = require_login();
    $stmt = db()->prepare('SELECT email_verified_at FROM users WHERE id=?');
    $stmt->execute([$user['id']]);
    if (!$stmt->fetchColumn()) {
        http_response_code(403);
        exit('Bu işlem için önce e-posta adresinizi doğrulayın.');
    }
    return $user;
}

function age_label(int $months): string
{
    $years = intdiv($months, 12);
    $remainder = $months % 12;
    if ($years === 0) return $months . ' aylık';
    if ($remainder === 0) return $years . ' yaşında';
    return $years . ' yaş ' . $remainder . ' aylık';
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function send_app_mail(string $to, string $subject, string $body): bool
{
    // Local development writes messages to a private log. Production SMTP should replace this adapter.
    $entry = sprintf("[%s] To: %s | Subject: %s\n%s\n---\n", date(DATE_ATOM), $to, $subject, $body);
    return file_put_contents(MAIL_LOG, $entry, FILE_APPEND | LOCK_EX) !== false;
}
