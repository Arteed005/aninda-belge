<?php

define('RETENTION_DAYS_DEFAULT', 30);
// KVKK riski nedeniyle geçici olarak kapatıldı (2026-07-29): "Kişilerim" özelliği
// (persons tablosu — TC Kimlik No, telefon, e-posta, adres gibi üçüncü taraf
// kişisel verilerini düz metin saklıyor) yeni veri girişine ve doldurma
// entegrasyonlarına kapatıldı. false iken: Kişilerim menü linki gizlenir,
// yeni kişi ekleme/düzenleme engellenir (var olan kayıtlar SİLİNMEZ, listelenip
// silinebilir), sözleşmelerdeki "Kişilerim'den seç" ve taşınmaz sahibi
// otomatik doldurma entegrasyonları devre dışı kalır. true'ya çevirmek özelliği
// eski haline tamamen geri getirir — kod hiçbir yerde silinmedi.
define('PERSONS_FEATURE_ENABLED', false);
define('WATERMARK_DEFAULT', true);
// 2026-12-05: Premium olmayan kullanıcı (girişli: user_id, misafir: salt'lı IP özeti)
// günde bu kadar belgeyi ücretsiz üretebilir; sonrası Premium'a yönlendirilir.
define('DAILY_FREE_LIMIT', 1);
// 2026-12-05: Emlak paketi bir süreliğine rafa kaldırıldı. false iken emlak sayfaları
// 404 döner, menü linki ve premium sayfasındaki Emlak kartı gizlenir. Kod silinmedi.
define('EMLAK_ENABLED', false);
define('PREMIUM_DURATION_DAYS', 30);
define('PREMIUM_PRICE_TRY', 99);
define('EMLAK_DURATION_DAYS', 30);
define('EMLAK_PRICE_TRY', 249);
define('ACCENT_COLOR', '#1e9e5c');
define('BRAND_NAVY', '#1a2b4a');
define('SITE_TITLE', 'Anında Belge');
define('STORAGE_DIR', __DIR__ . '/../storage');
define('GA_MEASUREMENT_ID', 'G-EPQ8MRZEN8');
define('SITE_URL', 'https://anindabelge.com');
define('SITE_DESCRIPTION', 'Kira sözleşmesi, dilekçe, vekaletname, özgeçmiş ve daha fazlası — 26 hazır belge şablonuyla belgeni 3 dakikada oluştur, dilediğin gibi düzenle, PDF olarak ücretsiz indir.');
define('GOOGLE_SITE_VERIFICATION', '');
