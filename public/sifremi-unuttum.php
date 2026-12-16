<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if (filter_var($email,FILTER_VALIDATE_EMAIL)) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email=? AND status="active" LIMIT 1'); $stmt->execute([$email]); $user = $stmt->fetch();
        if ($user) { $token=bin2hex(random_bytes(32)); $q=db()->prepare("INSERT INTO email_tokens (user_id,token_hash,purpose,expires_at) VALUES (?,?,'reset',DATE_ADD(NOW(),INTERVAL 1 HOUR))"); $q->execute([$user['id'],hash('sha256',$token)]); send_app_mail($email,'PAWPAW parola yenileme','Parolanızı yenileyin: '.url('parolayi-yenile.php?token='.$token)); }
    }
    $sent = true;
}
$title = 'Parola yenileme | PAWPAW'; require __DIR__ . '/../app/views/header.php';
?><main class="wrap form-page"><section class="form-card"><span class="eyebrow">Hesap desteği</span><h1>Parolanı yenile</h1><?php if ($sent): ?><p class="notice notice-success">Adres kayıtlıysa parola yenileme bağlantısı gönderildi. Yerel geliştirmede storage/mail.log dosyasını kontrol edin.</p><?php else: ?><p class="form-intro">Hesabına bağlı e-posta adresini yaz.</p><form method="post" class="stack-form"><?= csrf_field() ?><label>E-posta<input name="email" type="email" autocomplete="email" required></label><button class="button button-primary" type="submit">Bağlantı gönder →</button></form><?php endif; ?></section></main><?php require __DIR__ . '/../app/views/footer.php'; ?>
