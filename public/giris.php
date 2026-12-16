<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $email = strtolower(trim((string)($_POST['email'] ?? ''))); $password = (string)($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT id,full_name,email,password_hash,role,status,email_verified_at FROM users WHERE email = ? LIMIT 1'); $stmt->execute([$email]); $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) $errors[] = 'E-posta veya parola hatalı.';
    elseif ($user['status'] !== 'active') $errors[] = 'Hesabınız kullanıma kapatılmış.';
    elseif (!$user['email_verified_at']) $errors[] = 'Önce e-posta adresinizi doğrulayın.';
    else { session_regenerate_id(true); $_SESSION['user'] = ['id'=>(int)$user['id'],'name'=>$user['full_name'],'email'=>$user['email'],'role'=>$user['role']]; redirect('hesabim.php'); }
}
$success = flash('success'); $notice = flash('error'); $title = 'Giriş yap | PAWPAW'; require __DIR__ . '/../app/views/header.php';
?>
<main class="wrap form-page"><section class="form-card"><span class="eyebrow">Tekrar hoş geldin</span><h1>Giriş yap</h1><?php if ($success): ?><p class="notice notice-success"><?= e($success) ?></p><?php endif; ?><?php if ($notice): ?><p class="notice notice-error"><?= e($notice) ?></p><?php endif; ?><?php foreach ($errors as $error): ?><p class="notice notice-error"><?= e($error) ?></p><?php endforeach; ?><form method="post" class="stack-form"><?= csrf_field() ?><label>E-posta<input name="email" type="email" autocomplete="email" required></label><label>Parola<input name="password" type="password" autocomplete="current-password" required></label><button class="button button-primary" type="submit">Giriş yap <span>→</span></button></form><p class="form-switch"><a href="<?= e(url('sifremi-unuttum.php')) ?>">Parolamı unuttum</a> · <a href="<?= e(url('kayit.php')) ?>">Yeni hesap oluştur</a></p></section></main>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
