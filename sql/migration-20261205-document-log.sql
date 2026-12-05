-- 2026-12-05: Belge saklama kaldırıldı, yerine kişisel veri içermeyen üretim log'u.
-- phpMyAdmin > veritabanını seç > SQL sekmesi > bu dosyanın içeriğini yapıştır > Git.
--
-- document_log yalnızca istatistik ve günlük ücretsiz limit içindir:
--   * template_slug : hangi şablon üretildi
--   * user_id       : giriş yapmış kullanıcıysa ID (misafirde NULL)
--   * ip_hash       : misafir için salt'lı SHA-256 IP özeti (ham IP SAKLANMAZ)
--   * is_premium    : üretim anında kullanıcı premium muydu
-- Form verisi, isim, TC, adres vb. HİÇBİR belge içeriği tutulmaz.

CREATE TABLE IF NOT EXISTS document_log (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  template_slug VARCHAR(100) NOT NULL,
  user_id INT NULL,
  ip_hash CHAR(64) NULL,
  is_premium TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_document_log_created (created_at),
  INDEX idx_document_log_user_created (user_id, created_at),
  INDEX idx_document_log_ip_created (ip_hash, created_at),
  INDEX idx_document_log_slug (template_slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- İSTEĞE BAĞLI TEMİZLİK: Eski sistemde saklanmış belge içeriklerini (form verileri)
-- kalıcı olarak silmek için aşağıdaki satırın başındaki "-- " işaretini kaldırıp
-- çalıştırın. GERİ ALINAMAZ — gerekirse önce phpMyAdmin > Dışa Aktar ile yedek alın.
-- DELETE FROM documents;
