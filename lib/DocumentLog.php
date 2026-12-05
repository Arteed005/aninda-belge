<?php

/**
 * Belge üretim log'u (document_log) — kişisel veri içermez.
 * Belge/form verisi hiçbir yerde saklanmaz; sadece "ne zaman, hangi şablon,
 * kim (user_id veya salt'lı IP özeti)" bilgisi tutulur. Hem günlük ücretsiz
 * limit hem de admin istatistikleri bu tablodan beslenir.
 */

function documentLogIpHash(): string
{
    // Gerçek salt config/db.php içinde (git'e girmeyen dosya) define('IP_HASH_SALT', '...') ile tanımlanmalı.
    $salt = defined('IP_HASH_SALT') ? IP_HASH_SALT : ('ab-fallback-' . (defined('DB_NAME') ? DB_NAME : 'aninda'));
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return hash('sha256', $salt . '|' . $ip);
}

function logDocumentGeneration(string $templateSlug, ?array $user): void
{
    try {
        $stmt = getPDO()->prepare(
            'INSERT INTO document_log (template_slug, user_id, ip_hash, is_premium) VALUES (:slug, :user_id, :ip_hash, :is_premium)'
        );
        $stmt->execute([
            'slug' => $templateSlug,
            'user_id' => $user !== null ? (int) $user['id'] : null,
            'ip_hash' => $user === null ? documentLogIpHash() : null,
            'is_premium' => ($user !== null && !empty($user['is_premium'])) ? 1 : 0,
        ]);
    } catch (Throwable $e) {
        // Log yazılamasa bile kullanıcının belgesi verilir; hatayı sadece sunucu loguna düş.
        error_log('document_log yazılamadı: ' . $e->getMessage());
    }
}

/** Bugün (sunucu saatiyle) bu kullanıcı/misafir kaç belge üretti. */
function getTodayGenerationCount(?array $user): int
{
    try {
        if ($user !== null) {
            $stmt = getPDO()->prepare('SELECT COUNT(*) FROM document_log WHERE user_id = :v AND created_at >= CURDATE()');
            $stmt->execute(['v' => (int) $user['id']]);
        } else {
            $stmt = getPDO()->prepare('SELECT COUNT(*) FROM document_log WHERE ip_hash = :v AND created_at >= CURDATE()');
            $stmt->execute(['v' => documentLogIpHash()]);
        }
        return (int) $stmt->fetchColumn();
    } catch (Throwable $e) {
        error_log('document_log okunamadı: ' . $e->getMessage());
        return 0;
    }
}

/** Premium değilse ve günlük ücretsiz hak dolmuşsa true döner. */
function hasReachedDailyFreeLimit(?array $user): bool
{
    if ($user !== null && !empty($user['is_premium'])) {
        return false;
    }
    return getTodayGenerationCount($user) >= DAILY_FREE_LIMIT;
}

/** Limit dolduysa kullanıcıyı kibar bir mesajla Premium sayfasına gönderir. */
function redirectIfDailyLimitReached(?array $user): void
{
    if (!hasReachedDailyFreeLimit($user)) {
        return;
    }
    $_SESSION['flash_notice'] = 'Bugünkü ücretsiz belge hakkını kullandın (günde ' . DAILY_FREE_LIMIT
        . ' belge). Yarın tekrar ücretsiz belge oluşturabilir ya da Premium ile hemen sınırsız ve filigransız devam edebilirsin.';
    header('Location: premium.php?limit=1');
    exit;
}

// ---- Admin istatistikleri ----

function getGenerationStats(int $days): array
{
    $stmt = getPDO()->prepare(
        'SELECT COUNT(*) AS total,
                COUNT(DISTINCT user_id) AS users,
                COUNT(DISTINCT ip_hash) AS guests
           FROM document_log
          WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL :d DAY)'
    );
    $stmt->bindValue('d', max(0, $days - 1), PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    return [
        'total' => (int) ($row['total'] ?? 0),
        'users' => (int) ($row['users'] ?? 0),
        'guests' => (int) ($row['guests'] ?? 0),
        'unique' => (int) ($row['users'] ?? 0) + (int) ($row['guests'] ?? 0),
    ];
}

function getGenerationByTemplate(int $days = 30): array
{
    $stmt = getPDO()->prepare(
        'SELECT template_slug, COUNT(*) AS cnt FROM document_log
          WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL :d DAY)
          GROUP BY template_slug ORDER BY cnt DESC'
    );
    $stmt->bindValue('d', max(0, $days - 1), PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getGenerationDailyTrend(int $days = 30): array
{
    $stmt = getPDO()->prepare(
        'SELECT DATE(created_at) AS day, COUNT(*) AS total,
                COUNT(DISTINCT user_id) + COUNT(DISTINCT ip_hash) AS uniq,
                SUM(is_premium) AS premium
           FROM document_log
          WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL :d DAY)
          GROUP BY DATE(created_at)'
    );
    $stmt->bindValue('d', max(0, $days - 1), PDO::PARAM_INT);
    $stmt->execute();
    $byDay = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $byDay[$r['day']] = $r;
    }
    $out = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-{$i} day"));
        $out[] = [
            'day' => $day,
            'total' => (int) ($byDay[$day]['total'] ?? 0),
            'uniq' => (int) ($byDay[$day]['uniq'] ?? 0),
            'premium' => (int) ($byDay[$day]['premium'] ?? 0),
        ];
    }
    return $out;
}
