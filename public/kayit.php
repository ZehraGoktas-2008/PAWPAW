<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $city = trim((string)($_POST['city'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($name === '' || mb_strlen($name) > 120) $errors[] = 'Ad soyad gerekli (en fazla 120 karakter).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Geçerli bir e-posta adresi yazın.';
    if ($city === '' || mb_strlen($city) > 80) $errors[] = 'Şehir bilginizi girin.';
    if (strlen($password) < 10) $errors[] = 'Parola en az 10 karakter olmalı.';
    if (!$errors) {
        try {
            $pdo = db();
            $stmt = $pdo->prepare('INSERT INTO users (full_name,email,password_hash,city) VALUES (?,?,?,?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $city]);
            $userId = (int)$pdo->lastInsertId();
            $rawToken = bin2hex(random_bytes(32));
            $stmt = $pdo->prepare("INSERT INTO email_tokens (user_id,token_hash,purpose,expires_at) VALUES (?,?,'verify',DATE_ADD(NOW(), INTERVAL 24 HOUR))");
            $stmt->execute([$userId, hash('sha256', $rawToken)]);
            send_app_mail($email, 'PAWPAW e-posta doğrulama', 'E-posta adresinizi doğrulayın: ' . url('dogrula.php?token=' . $rawToken));
            flash('success', 'Hesabınız oluşturuldu. Doğrulama bağlantısı geliştirme ortamında storage/mail.log dosyasına yazıldı.');
            redirect('giris.php');
        } catch (PDOException $e) {
            $errors[] = $e->getCode() === '23000' ? 'Bu e-posta adresi zaten kayıtlı.' : 'Kayıt sırasında sorun oldu. Veritabanı ayarlarını kontrol edin.';
        }
    }
}
$title = 'Üye ol | PAWPAW'; require __DIR__ . '/../app/views/header.php';
?>
<main class="wrap form-page"><section class="form-card"><span class="eyebrow">PAWPAW ailesine katıl</span><h1>Birlikte güzel şeyler yapalım.</h1><p class="form-intro">Ücretsiz hesap oluştur, yeni dostlarla tanış.</p>
<?php foreach ($errors as $error): ?><p class="notice notice-error"><?= e($error) ?></p><?php endforeach; ?>
<form method="post" class="stack-form"><?= csrf_field() ?><label>Ad soyad<input name="full_name" maxlength="120" autocomplete="name" required value="<?= e($_POST['full_name'] ?? '') ?>"></label><label>E-posta<input name="email" type="email" maxlength="190" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>"></label><label>Şehir<input name="city" maxlength="80" autocomplete="address-level1" required value="<?= e($_POST['city'] ?? '') ?>"></label><label>Parola<input name="password" type="password" minlength="10" autocomplete="new-password" required><small>En az 10 karakter kullanın.</small></label><button class="button button-primary" type="submit">Hesap oluştur <span>→</span></button></form><p class="form-switch">Zaten üye misin? <a href="<?= e(url('giris.php')) ?>">Giriş yap</a></p></section></main>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
