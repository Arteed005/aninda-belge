<?php
require __DIR__ . '/_guard.php';

// 2026-12-05: Belge içerikleri artık saklanmıyor; bu sayfa kapatıldı (kod git geçmişinde).
$_SESSION['flash_notice'] = 'Belgeler artık saklanmıyor. Üretim sayıları için İstatistikler sayfasını kullanın.';
header('Location: istatistikler.php');
exit;
