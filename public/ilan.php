<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit('İlan bulunamadı.'); }
$stmt = db()->prepare("SELECT l.*,u.full_name owner_name,li.file_path FROM listings l JOIN users u ON u.id=l.user_id LEFT JOIN listing_images li ON li.listing_id=l.id AND li.is_cover=1 WHERE l.id=? AND l.status='published' LIMIT 1");
$stmt->execute([$id]);
$pet = $stmt->fetch();
if (!$pet) { http_response_code(404); exit('İlan bulunamadı.'); }

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = require_verified_user();
    csrf_check();
    if (isset($_POST['favorite'])) {
        $q = db()->prepare('INSERT IGNORE INTO favorites(user_id,listing_id) VALUES(?,?)');
        $q->execute([$user['id'], $id]);
        $success = 'İlan favorilerine eklendi.';
    } elseif (isset($_POST['apply'])) {
        $message = trim((string)($_POST['message'] ?? ''));
        if (mb_strlen($message) < 10 || mb_strlen($message) > 3000) {
            $error = 'Başvuru mesajı 10–3000 karakter arasında olmalı.';
        } elseif ((int)$pet['user_id'] === (int)$user['id']) {
            $error = 'Kendi ilanınıza başvuramazsınız.';
        } else {
            try {
                $q = db()->prepare('INSERT INTO applications(listing_id,applicant_id,message) VALUES(?,?,?)');
                $q->execute([$id, $user['id'], $message]);
                $appId = (int)db()->lastInsertId();
                $q = db()->prepare('INSERT INTO messages(application_id,sender_id,body) VALUES(?,?,?)');
                $q->execute([$appId, $user['id'], $message]);
                $success = 'Başvurunuz iletildi. Yanıtları hesabınızdan takip edebilirsiniz.';
            } catch (PDOException $e) {
                $error = 'Bu ilana daha önce başvurmuşsunuz.';
            }
        }
    }
}

$title = $pet['name'] . ' | PAWPAW';
require __DIR__ . '/../app/views/header.php';
?>
<main class="wrap page-content detail-layout">
    <section>
        <div class="detail-image">
            <?php if ($pet['file_path']): ?><img src="<?= e(url($pet['file_path'])) ?>" alt="<?= e($pet['name']) ?>">
            <?php else: ?><span><?= $pet['species'] === 'cat' ? '🐈' : '🐕' ?></span><?php endif; ?>
        </div>
        <div class="detail-body">
            <span class="eyebrow"><?= $pet['species'] === 'cat' ? 'Kedi' : 'Köpek' ?> · <?= e($pet['city']) ?></span>
            <h1><?= e($pet['name']) ?></h1>
            <h2>Hakkında</h2>
            <p><?= nl2br(e($pet['description'])) ?></p>
            <h2>Sağlık bilgisi</h2>
            <?php if ($pet['health_info']): ?><p><?= nl2br(e($pet['health_info'])) ?></p>
            <?php else: ?><p>İlan sahibi ek bir sağlık bilgisi paylaşmadı. Başvuru sırasında bu konuyu sorabilirsin.</p><?php endif; ?>
        </div>
    </section>
    <aside class="detail-aside">
        <h2><?= e($pet['name']) ?> hakkında</h2>
        <dl>
            <div><dt>Tür</dt><dd><?= $pet['species'] === 'cat' ? 'Kedi' : 'Köpek' ?></dd></div>
            <?php if ($pet['breed']): ?><div><dt>Cinsi</dt><dd><?= e($pet['breed']) ?></dd></div><?php endif; ?>
            <div><dt>Yaş</dt><dd><?= e(age_label((int)$pet['age_months'])) ?></dd></div>
            <div><dt>Cinsiyet</dt><dd><?= ['female'=>'Dişi','male'=>'Erkek','unknown'=>'Belirtilmemiş'][$pet['gender']] ?></dd></div>
            <div><dt>Şehir</dt><dd><?= e($pet['city']) ?></dd></div>
            <div><dt>Kısırlaştırma</dt><dd><?= $pet['sterilized'] ? 'Evet' : 'Belirtilmemiş' ?></dd></div>
            <div><dt>İlan sahibi</dt><dd><?= e($pet['owner_name']) ?></dd></div>
            <div><dt>Yayın tarihi</dt><dd><?= e(date('d.m.Y', strtotime($pet['published_at']))) ?></dd></div>
        </dl>
        <p class="notice notice-success">Tüm sahiplendirmeler ücretsizdir. İlan yayınlanmadan önce ekibimizce incelendi.</p>
        <?php if ($error): ?><p class="notice notice-error"><?= e($error) ?></p><?php endif; ?>
        <?php if ($success): ?><p class="notice notice-success"><?= e($success) ?></p><?php endif; ?>
        <?php if (current_user()): ?>
            <form method="post" class="stack-form"><?= csrf_field() ?>
                <label>Tanışma mesajın<textarea name="message" rows="5" placeholder="Kendinden ve bu dostla neden tanışmak istediğinden bahset."></textarea></label>
                <button class="button button-primary" name="apply" value="1">Sahiplenme başvurusu yap →</button>
                <button class="button button-secondary" name="favorite" value="1">♡ Favorilere ekle</button>
            </form>
        <?php else: ?><a class="button button-primary" href="<?= e(url('giris.php')) ?>">Başvuru için giriş yap →</a><?php endif; ?>
    </aside>
</main>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
