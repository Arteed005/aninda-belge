<?php
require_once __DIR__ . '/bootstrap.php';

// 2026-12-05: Gizlilik gereği hiçbir belge saklanmıyor; "Belgelerim" bilgi sayfasına dönüştü.
// Eski liste kodu git geçmişinde duruyor.
$pageTitle = 'Belgelerim | ' . SITE_TITLE;
require __DIR__ . '/partials/_header.php';
?>
<main class="template-main">
  <div class="template-heading" style="text-align:center;">
    <h1>Gizliliğiniz için belgeler saklanmıyor</h1>
    <p>Anında Belge'de oluşturduğun hiçbir belge ve form bilgisi sunucularımızda tutulmaz. PDF oluşturulduğu anda doğrudan cihazına iner ve verilerin bellekten silinir.</p>
    <p>Bu yüzden belgeni indirdikten sonra kendi cihazında saklamayı unutma. Yeni bir belgeye ihtiyacın olduğunda şablonu birkaç dakikada yeniden doldurabilirsin.</p>
    <p><a href="/" class="plan-cta" style="display:inline-block; max-width:280px;">Şablonlara Göz At</a></p>
  </div>
</main>
<?php require __DIR__ . '/partials/_footer.php'; ?>
