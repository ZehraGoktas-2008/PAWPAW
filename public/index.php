<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';

$listings = [];
try {
    $stmt = db()->query("SELECT l.id, l.name, l.species, l.age_months, l.city, l.description, li.file_path
        FROM listings l LEFT JOIN listing_images li ON li.listing_id = l.id AND li.is_cover = 1
        WHERE l.status = 'published' ORDER BY l.published_at DESC LIMIT 3");
    $listings = $stmt->fetchAll();
} catch (Throwable $error) {
    if (APP_DEBUG) {
        error_log($error->getMessage());
    }
}

$title = 'PAWPAW | Sevgi yuvasını bul';
require __DIR__ . '/../app/views/header.php';
?>
<main>
    <section class="hero wrap">
        <div class="hero-copy">
            <span class="eyebrow">Her patiye sevgi dolu bir yuva</span>
            <h1>Yeni dostunla<br><span>tanışma zamanı.</span></h1>
            <p>Bir cana yuva ol, hayatınıza birlikte yeni bir mutluluk katın. PAWPAW'da tüm sahiplendirmeler ücretsizdir.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="<?= e(url('sahiplen.php')) ?>">Dostları keşfet <span aria-hidden="true">→</span></a>
                <a class="text-link" href="<?= e(url('sahiplendir.php')) ?>">İlan vermek istiyorum</a>
            </div>
            <div class="trust-note"><span class="paw">♥</span> Her ilan yayınlanmadan önce ekibimizce incelenir.</div>
        </div>
        <div class="hero-art" aria-label="Yeni yuvasını arayan bir kedi ve köpek">
            <div class="sun-disc"></div>
            <div class="pet-card pet-card-back"><span>🐕</span></div>
            <div class="pet-card pet-card-front"><span>🐈</span></div>
            <span class="sparkle sparkle-one">✦</span><span class="sparkle sparkle-two">✿</span>
            <div class="art-caption">Sevgi paylaştıkça çoğalır <span>♡</span></div>
        </div>
    </section>

    <section class="how wrap">
        <div><span class="eyebrow">PAWPAW ile</span><h2>Bir yuva, üç küçük adım</h2></div>
        <div class="steps">
            <article><b>01</b><h3>Tanış</h3><p>Şehrindeki kedi ve köpek ilanlarına göz at.</p></article>
            <article><b>02</b><h3>Başvur</h3><p>İlan sahibine güvenli şekilde tanışma isteği gönder.</p></article>
            <article><b>03</b><h3>Yuva ol</h3><p>Birlikte görüşün, dostunu sevgiyle karşıla.</p></article>
        </div>
    </section>

    <section class="featured wrap">
        <div class="section-heading"><div><span class="eyebrow">Yeni yuvasını arayanlar</span><h2>Belki de seni bekliyordur</h2></div><a class="text-link" href="<?= e(url('sahiplen.php')) ?>">Tüm dostlar <span aria-hidden="true">→</span></a></div>
        <?php if ($listings): ?>
            <div class="listing-grid">
                <?php foreach ($listings as $pet): ?>
                    <article class="listing-card">
                        <a class="listing-image" href="<?= e(url('ilan.php?id=' . (int)$pet['id'])) ?>">
                            <?php if (!empty($pet['file_path'])): ?><img src="<?= e(url($pet['file_path'])) ?>" alt="<?= e($pet['name']) ?>">
                            <?php else: ?><span class="placeholder-pet" aria-hidden="true"><?= $pet['species'] === 'cat' ? '🐈' : '🐕' ?></span><?php endif; ?>
                            <span class="badge"><?= $pet['species'] === 'cat' ? 'Kedi' : 'Köpek' ?></span>
                        </a>
                        <div class="listing-info"><div><h3><?= e($pet['name']) ?></h3><span><?= (int)$pet['age_months'] ?> aylık · <?= e($pet['city']) ?></span></div><a class="round-arrow" href="<?= e(url('ilan.php?id=' . (int)$pet['id'])) ?>" aria-label="<?= e($pet['name']) ?> ilanını gör">↗</a></div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><span>🐾</span><p>İlk dostlar çok yakında burada olacak.</p><a href="<?= e(url('sahiplendir.php')) ?>">Sen de bir ilan oluştur →</a></div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
