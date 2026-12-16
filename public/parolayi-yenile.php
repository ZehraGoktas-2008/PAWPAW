<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$token = (string)($_GET['token'] ?? $_POST['token'] ?? ''); $error=''; $done=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check(); $password=(string)($_POST['password'] ?? '');
    if (strlen($password)<10) $error='Parola en az 10 karakter olmalı.';
    elseif (!preg_match('/^[a-f0-9]{64}$/',$token)) $error='Bağlantı geçersiz.';
    else { $pdo=db(); $q=$pdo->prepare("SELECT id,user_id FROM email_tokens WHERE token_hash=? AND purpose='reset' AND used_at IS NULL AND expires_at>NOW() LIMIT 1"); $q->execute([hash('sha256',$token)]); $row=$q->fetch(); if(!$row){$error='Bağlantı geçersiz veya süresi dolmuş.';} else {$pdo->beginTransaction();$pdo->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([password_hash($password,PASSWORD_DEFAULT),$row['user_id']]);$pdo->prepare('UPDATE email_tokens SET used_at=NOW() WHERE id=?')->execute([$row['id']]);$pdo->commit();$done=true;} }
}
$valid = preg_match('/^[a-f0-9]{64}$/',$token)===1; $title='Yeni parola | PAWPAW'; require __DIR__ . '/../app/views/header.php';
?><main class="wrap form-page"><section class="form-card"><span class="eyebrow">Hesap desteği</span><h1><?= $done?'Parolan güncellendi.':'Yeni parola belirle' ?></h1><?php if($error):?><p class="notice notice-error"><?=e($error)?></p><?php endif;?><?php if($done):?><a class="button button-primary" href="<?=e(url('giris.php'))?>">Giriş yap →</a><?php elseif($valid):?><form method="post" class="stack-form"><?=csrf_field()?><input type="hidden" name="token" value="<?=e($token)?>"><label>Yeni parola<input name="password" type="password" minlength="10" autocomplete="new-password" required></label><button class="button button-primary" type="submit">Parolayı kaydet →</button></form><?php else:?><p class="form-intro">Bağlantı geçersiz. Yeni bir bağlantı isteyebilirsin.</p><a href="<?=e(url('sifremi-unuttum.php'))?>">Parolamı unuttum</a><?php endif;?></section></main><?php require __DIR__ . '/../app/views/footer.php'; ?>
