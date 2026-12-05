<?php
require_once __DIR__ . '/bootstrap.php';

$user = currentUser();
$pageTitle = 'Premium | ' . SITE_TITLE;
$pageDescription = 'Günde ' . DAILY_FREE_LIMIT . ' belge ücretsiz. Premium ile ₺' . PREMIUM_PRICE_TRY . '/ay sınırsız ve filigransız PDF belge oluştur. Shopier ile güvenli ödeme.';
require __DIR__ . '/partials/_header.php';

$isPremium = $user && !empty($user['is_premium']);
$todayUsed = getTodayGenerationCount($user);
$premiumExpires = $user ? ($user['premium_expires_at'] ?? null) : null;

// Shopier akışı değişmedi: ödeme linki SHOPIER_PAYMENT_URL, üyelik shopier-webhook.php
// tarafından ödeme e-postası ile eşleştirilerek açılır.
$emlakPlan = null;
if (EMLAK_ENABLED) {
    $emlakPlan = [
        'owned' => $user && !empty($user['is_emlak']),
        'expiresAt' => $user && !empty($user['is_emlak']) ? getPackageExpiryForUser((int) $user['id'], 'emlak') : null,
        'paymentUrl' => SHOPIER_EMLAK_PAYMENT_URL,
    ];
}
?>

<div class="breadcrumb">
  <a href="/">Ana Sayfa</a><span>&rsaquo;</span>
  <span class="current">Premium</span>
</div>

<main class="template-main">
  <div class="template-heading" style="text-align:center;">
    <h1>Basit ve şeffaf fiyatlandırma</h1>
    <p>Her gün <?= (int) DAILY_FREE_LIMIT ?> belge tamamen ücretsiz. Daha fazlasına ihtiyacın olduğunda Premium'a geç.</p>
    <?php if (!$isPremium): ?>
      <p style="font-size:14px; color:#5a6678;">Bugün kullandığın ücretsiz hak: <strong><?= min($todayUsed, DAILY_FREE_LIMIT) ?> / <?= (int) DAILY_FREE_LIMIT ?></strong></p>
    <?php endif; ?>
  </div>

  <div class="plan-grid">
    <div class="plan-card" id="ucretsiz">
      <h2 class="plan-card-title">Ücretsiz</h2>
      <div class="premium-price"><span class="premium-price-amount">₺0</span></div>
      <ul class="premium-benefits">
        <li>Günde <?= (int) DAILY_FREE_LIMIT ?> belge</li>
        <li>Tüm şablonlara erişim</li>
        <li>Anında PDF indirme (filigranlı)</li>
        <li>Üyelik gerekmez</li>
      </ul>
      <a href="/" class="plan-cta" style="background:#eef1f5; color:var(--navy);">Ücretsiz Başla</a>
    </div>

    <div class="plan-card plan-card-featured" id="premium">
      <span class="plan-badge">En Çok Tercih Edilen</span>
      <h2 class="plan-card-title">Premium</h2>
      <?php if ($isPremium): ?>
        <div class="premium-active-badge">✓ Premium Üyesin</div>
        <p class="premium-active-text">
          <?php if ($premiumExpires): ?>
            <?= htmlspecialchars((new DateTime($premiumExpires))->format('d.m.Y')) ?> tarihine kadar geçerli.
          <?php else: ?>
            Süresiz olarak tanımlı.
          <?php endif; ?>
        </p>
      <?php else: ?>
        <div class="premium-price">
          <span class="premium-price-amount">₺<?= (int) PREMIUM_PRICE_TRY ?><span class="premium-price-period">/ay</span></span>
        </div>
        <ul class="premium-benefits">
          <li>Sınırsız belge oluşturma</li>
          <li>Tüm belgelerde filigransız PDF</li>
          <li>Tüm şablonlar ve CV temaları</li>
          <li>Öncelikli e-posta desteği</li>
        </ul>
        <?php if (!$user): ?>
          <a href="giris.php#kayit" class="plan-cta plan-cta-accent">Hesap Oluştur ve Premium'a Geç</a>
          <p class="premium-note">Üyeliğin hesabına tanımlanabilmesi için önce ücretsiz bir hesap oluşturman gerekiyor.</p>
        <?php elseif (SHOPIER_PAYMENT_URL !== ''): ?>
          <a href="<?= htmlspecialchars(SHOPIER_PAYMENT_URL) ?>" class="plan-cta plan-cta-accent">Premium'a Geç — ₺<?= (int) PREMIUM_PRICE_TRY ?>/ay</a>
          <p class="premium-note">Ödeme ekranında hesabındaki <strong><?= htmlspecialchars($user['email']) ?></strong> adresini kullan — Premium üyeliğin bu e-postayla otomatik açılır.</p>
        <?php else: ?>
          <button type="button" class="plan-cta" disabled>Çok Yakında</button>
          <p class="premium-note">Ödeme altyapısını hazırlıyoruz. Sorun için <a href="mailto:destek@anindabelge.com">destek@anindabelge.com</a>.</p>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <?php if ($emlakPlan !== null): ?>
      <div class="plan-card" id="emlak">
        <h2 class="plan-card-title">Emlak Paketi</h2>
        <?php if ($emlakPlan['owned']): ?>
          <div class="premium-active-badge">✓ Bu Paket Sende Var</div>
        <?php else: ?>
          <div class="premium-price"><span class="premium-price-amount">₺<?= (int) EMLAK_PRICE_TRY ?><span class="premium-price-period">/ay</span></span></div>
          <ul class="premium-benefits">
            <li>Premium'un tüm avantajları</li>
            <li>Taşınmazlarım modülü</li>
            <li>Emlak Çalışma Alanı</li>
          </ul>
          <?php if ($user && $emlakPlan['paymentUrl'] !== ''): ?>
            <a href="<?= htmlspecialchars($emlakPlan['paymentUrl']) ?>" class="plan-cta">Satın Al</a>
          <?php elseif (!$user): ?>
            <a href="giris.php" class="plan-cta">Satın Almak İçin Giriş Yap</a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <table class="compare-table">
    <thead><tr><th>Özellik</th><th>Ücretsiz</th><th>Premium</th></tr></thead>
    <tbody>
      <tr><td>Günlük belge hakkı</td><td><?= (int) DAILY_FREE_LIMIT ?> belge</td><td>Sınırsız</td></tr>
      <tr><td>Filigransız PDF</td><td>—</td><td>✓</td></tr>
      <tr><td>Tüm şablonlar ve CV temaları</td><td>✓</td><td>✓</td></tr>
      <tr><td>Belgelerin sunucuda saklanmaması</td><td>✓</td><td>✓</td></tr>
      <tr><td>Öncelikli destek</td><td>—</td><td>✓</td></tr>
    </tbody>
  </table>

  <div class="trust-row">
    <div class="trust-item"><strong>🔒 Shopier ile güvenli ödeme</strong>Kart bilgilerin bize ulaşmaz; ödeme Shopier'in güvenli altyapısında alınır.</div>
    <div class="trust-item"><strong>🛡️ Belgelerin saklanmaz</strong>Oluşturduğun belge ve form bilgileri sunucularımızda tutulmaz; PDF doğrudan cihazına iner.</div>
    <div class="trust-item"><strong>⚡ Anında aktivasyon</strong>Ödeme onaylanınca Premium üyeliğin otomatik olarak açılır.</div>
  </div>

  <div class="faq">
    <h2 style="text-align:center; color:var(--navy);">Sık Sorulan Sorular</h2>
    <details><summary>Ücretsiz hak ne zaman yenilenir?</summary><p>Her gün gece yarısı (Türkiye saati) yenilenir. Günde <?= (int) DAILY_FREE_LIMIT ?> belgeyi ücretsiz oluşturabilirsin.</p></details>
    <details><summary>Premium üyelik otomatik yenilenir mi?</summary><p>Hayır. Premium <?= (int) PREMIUM_DURATION_DAYS ?> gün geçerlidir; süre dolduğunda dilersen yeniden satın alabilirsin.</p></details>
    <details><summary>Belgelerimi daha sonra tekrar indirebilir miyim?</summary><p>Gizliliğin için belgeler saklanmıyor. PDF'i indirdikten sonra kendi cihazında saklamanı öneririz.</p></details>
    <details><summary>Ödeme yaptım ama Premium açılmadı, ne yapmalıyım?</summary><p>Genellikle ödeme ekranında farklı bir e-posta kullanıldığında olur. <a href="mailto:destek@anindabelge.com">destek@anindabelge.com</a> adresine sipariş bilgilerinle yaz, hemen tanımlayalım.</p></details>
  </div>
</main>

<?php require __DIR__ . '/partials/_footer.php'; ?>
