<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$raw = (string)($_GET['token'] ?? ''); $ok = false;
if (preg_match('/^[a-f0-9]{64}$/', $raw)) {
    $pdo = db(); $stmt = $pdo->prepare("SELECT id,user_id FROM email_tokens WHERE token_hash=? AND purpose='verify' AND used_at IS NULL AND expires_at>NOW() LIMIT 1"); $stmt->execute([hash('sha256',$raw)]); $token = $stmt->fetch();
    if ($token) { $pdo->beginTransaction(); $pdo->prepare('UPDATE users SET email_verified_at=NOW() WHERE id=?')->execute([$token['user_id']]); $pdo->prepare('UPDATE email_tokens SET used_at=NOW() WHERE id=?')->execute([$token['id']]); $pdo->commit(); $ok = true; }
}
$title = 'E-posta doğrulama | PAWPAW'; require __DIR__ . '/../app/views/header.php';
?><main class="wrap form-page"><section class="form-card"><span class="eyebrow">E-posta doğrulama</span><h1><?= $ok ? 'E-posta adresin doğrulandı.' : 'Bu bağlantı geçersiz veya süresi dolmuş.' ?></h1><p class="form-intro"><?= $ok ? 'Artık PAWPAW hesabına giriş yapabilirsin.' : 'Yeni bir hesap açabilir veya daha sonra yeni bağlantı isteyebilirsin.' ?></p><a class="button button-primary" href="<?= e(url($ok ? 'giris.php' : 'kayit.php')) ?>"><?= $ok ? 'Giriş yap' : 'Kayıt sayfasına dön' ?> →</a></section></main><?php require __DIR__ . '/../app/views/footer.php'; ?>
