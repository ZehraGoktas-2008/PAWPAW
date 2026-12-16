<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#3c606f">
    <title><?= e($title ?? APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/components.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/pages.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/navigation.css')) ?>">
</head>
<body>
<header class="site-header"><div class="nav wrap">
    <a class="brand" href="<?= e(url()) ?>"><span class="brand-mark">p<span>♥</span></span><span>pawpaw<small>sevgiyle yuva bul</small></span></a>
    <nav aria-label="Ana menü"><a href="<?= e(url()) ?>">Ana sayfa</a><a href="<?= e(url('sahiplen.php')) ?>">Sahiplen</a><a href="<?= e(url('sahiplendir.php')) ?>">Sahiplendir</a><a href="<?= e(url('hakkimizda.php')) ?>">Hakkımızda</a><a href="<?= e(url('iletisim.php')) ?>">İletişim</a><a href="<?= e(url('giris.php')) ?>">Giriş</a><a href="<?= e(url('kayit.php')) ?>">Kayıt</a></nav>
    <div class="nav-actions"><?php if (current_user()): ?><a class="text-link" href="<?= e(url('hesabim.php')) ?>">Hesabım</a><?php if (current_user()['role']==='admin'): ?><a class="text-link nav-admin" href="<?= e(url('admin/index.php')) ?>">Admin</a><?php endif; ?><?php endif; ?></div>
</div></header>
