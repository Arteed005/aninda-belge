<?php
require __DIR__ . '/_guard.php';

$error = null;
try {
    $periods = [
        'Bugün' => getGenerationStats(1),
        'Son 7 Gün' => getGenerationStats(7),
        'Son 30 Gün' => getGenerationStats(30),
    ];
    $byTemplate = getGenerationByTemplate(30);
    $trend = getGenerationDailyTrend(30);
} catch (Throwable $e) {
    $error = 'İstatistikler okunamadı. sql/migration-20261205-document-log.sql dosyası phpMyAdmin\'de çalıştırıldı mı?';
    $periods = [];
    $byTemplate = [];
    $trend = [];
}
$maxDay = max(1, ...array_map(fn($d) => $d['total'], $trend ?: [['total' => 1]]));
$totalTpl = max(1, array_sum(array_map(fn($r) => (int) $r['cnt'], $byTemplate)));

$activeNav = 'istatistikler';
$pageTitle = 'İstatistikler';
$pageSubtitle = 'Belge üretimi ve tekil kullanıcı/ziyaretçi sayıları (kişisel veri saklanmaz)';
require __DIR__ . '/_layout_top.php';
?>

<?php if ($error): ?>
  <div class="admin-card" style="color:#b42318;"><?= htmlspecialchars($error) ?></div>
<?php else: ?>

<div class="admin-kpi-grid">
  <?php foreach ($periods as $label => $s): ?>
    <div class="admin-kpi-card">
      <div class="admin-kpi-label"><?= htmlspecialchars($label) ?> — Üretilen Belge</div>
      <div class="admin-kpi-value"><?= number_format($s['total'], 0, ',', '.') ?></div>
      <div style="font-size:12.5px; color:oklch(50% 0.02 260); margin-top:6px;">
        <?= $s['unique'] ?> tekil kişi (<?= $s['users'] ?> üye + <?= $s['guests'] ?> misafir)
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="admin-content-grid" style="grid-template-columns:1.5fr 1fr;">
  <div class="admin-card">
    <div class="admin-card-title" style="margin-bottom:18px;">Son 30 Gün — Günlük Trend</div>
    <table class="admin-table" style="width:100%;">
      <thead><tr><th>Tarih</th><th>Belge</th><th>Tekil</th><th>Premium</th><th style="width:40%;"></th></tr></thead>
      <tbody>
        <?php foreach (array_reverse($trend) as $d): ?>
          <tr>
            <td><?= htmlspecialchars(date('d.m.Y', strtotime($d['day']))) ?></td>
            <td><?= $d['total'] ?></td>
            <td><?= $d['uniq'] ?></td>
            <td><?= $d['premium'] ?></td>
            <td><div style="height:8px; border-radius:4px; background:#1e9e5c; width:<?= round($d['total'] / $maxDay * 100) ?>%;"></div></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="admin-card">
    <div class="admin-card-title" style="margin-bottom:18px;">Şablon Dağılımı (30 Gün)</div>
    <?php if (!$byTemplate): ?>
      <p style="color:oklch(50% 0.02 260);">Henüz kayıt yok.</p>
    <?php else: ?>
      <table class="admin-table" style="width:100%;">
        <thead><tr><th>Şablon</th><th>Adet</th><th>%</th></tr></thead>
        <tbody>
          <?php foreach ($byTemplate as $r): ?>
            <tr>
              <td><?= htmlspecialchars(templateTitle($r['template_slug'])) ?></td>
              <td><?= (int) $r['cnt'] ?></td>
              <td>%<?= round((int) $r['cnt'] / $totalTpl * 100) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<p style="font-size:12.5px; color:oklch(50% 0.02 260);">Not: Misafirler salt'lı SHA-256 IP özetiyle sayılır; ham IP ve belge içeriği saklanmaz. Aynı ağdaki farklı kişiler tek misafir sayılabilir.</p>
<?php endif; ?>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
