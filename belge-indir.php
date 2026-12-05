<?php
require_once __DIR__ . '/bootstrap.php';

// 2026-12-05: Belgeler artık saklanmadığı için bu uç nokta kapatıldı (kod git geçmişinde).
$_SESSION['flash_notice'] = 'Gizliliğiniz için belgeler saklanmıyor; kayıtlı belge indirme/kopyalama artık kullanılamıyor.';
header('Location: belgelerim.php');
exit;
