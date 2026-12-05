<?php
require __DIR__ . '/_guard.php';

// 2026-12-05: Belge içerikleri artık saklanmıyor; liste yerine istatistik sayfasına yönlendirilir.
header('Location: istatistikler.php');
exit;
