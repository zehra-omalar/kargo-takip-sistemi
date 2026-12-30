<?php
/**
 * Zeoma Express - Veritabanı & phpMyAdmin Otomatik Kurulum ve Durum Kontrol Dosyası
 * Yalnızca "zeoma_express" veritabanını kontrol eder / sıfırlar; diğer veritabanlarına kesinlikle dokunmaz.
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';

$message = '';
$error   = '';
$stats   = ['users' => 0, 'shipments' => 0, 'shipment_history' => 0];

try {
    $pdo = getDBConnection();

    // Kullanıcı "Başlangıç Verilerini Yeniden Yükle" butonuna bastıysa sadece zeoma_express veritabanını yenile
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['reset_db'] ?? '') === '1') {
        $sqlFile = __DIR__ . '/veritabani.sql';
        if (!file_exists($sqlFile)) {
            throw new RuntimeException('veritabani.sql dosyası bulunamadı.');
        }
        $sql = (string) file_get_contents($sqlFile);
        $pdo->exec($sql);
        $message = 'zeoma_express veritabanı ve başlangıç verileri phpMyAdmin üzerinde başarıyla yenilendi.';
    }

    $stats['users']            = (int) $pdo->query("SELECT COUNT(*) FROM `users`")->fetchColumn();
    $stats['shipments']        = (int) $pdo->query("SELECT COUNT(*) FROM `shipments`")->fetchColumn();
    $stats['shipment_history'] = (int) $pdo->query("SELECT COUNT(*) FROM `shipment_history`")->fetchColumn();
} catch (Throwable $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zeoma Express - Veritabanı & phpMyAdmin Durumu</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #fff5f8; color: #090d16; margin: 0; padding: 2rem; }
        .box { max-width: 640px; margin: 2rem auto; background: #ffffff; border: 1.5px solid #f9a8d4; border-radius: 20px; padding: 2rem; box-shadow: 0 12px 28px rgba(236,72,153,0.1); }
        h1 { margin-top: 0; font-size: 1.45rem; color: #090d16; }
        h1 span { color: #db2777; }
        .ok { background: #dcfce7; color: #15803d; padding: 0.85rem 1rem; border-radius: 12px; font-weight: 700; margin-bottom: 1rem; }
        .err { background: #fff1f2; color: #be123c; padding: 0.85rem 1rem; border-radius: 12px; font-weight: 700; margin-bottom: 1rem; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.8rem; margin: 1.2rem 0; }
        .stat { background: #fff9fb; border: 1px solid #fce7f3; border-radius: 14px; padding: 0.9rem; text-align: center; }
        .stat small { display: block; color: #52525b; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .stat strong { font-size: 1.35rem; color: #db2777; }
        .actions { display: flex; gap: 0.75rem; flex-wrap: wrap; margin-top: 1.3rem; }
        a.btn, button.btn { text-decoration: none; border: none; cursor: pointer; padding: 0.75rem 1.15rem; border-radius: 12px; font-weight: 700; font-size: 0.9rem; display: inline-block; }
        .btn-dark { background: #090d16; color: #ffffff; }
        .btn-pink { background: #ec4899; color: #ffffff; }
        .btn-soft { background: #fce7f3; color: #db2777; }
        p.note { font-size: 0.84rem; color: #52525b; margin-top: 1.2rem; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Zeoma <span>Express</span> · Veritabanı &amp; phpMyAdmin Kontrolü</h1>

        <?php if ($error !== ''): ?>
            <div class="err">Bağlantı Hatası: <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php else: ?>
            <div class="ok">MySQL bağlantısı aktif! Veritabanı Adı: <strong>zeoma_express</strong></div>
        <?php endif; ?>

        <?php if ($message !== ''): ?>
            <div class="ok"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="grid">
            <div class="stat">
                <small>users Tablosu</small>
                <strong><?= $stats['users'] ?></strong>
            </div>
            <div class="stat">
                <small>shipments Tablosu</small>
                <strong><?= $stats['shipments'] ?></strong>
            </div>
            <div class="stat">
                <small>shipment_history</small>
                <strong><?= $stats['shipment_history'] ?></strong>
            </div>
        </div>

        <div class="actions">
            <a class="btn btn-dark" href="index.html">Kargo Takip Sitesini Aç</a>
            <a class="btn btn-pink" href="/phpmyadmin/index.php?route=/database/structure&amp;db=zeoma_express" target="_blank">phpMyAdmin'de Göster</a>
            <form method="post" style="margin:0;">
                <input type="hidden" name="reset_db" value="1">
                <button type="submit" class="btn btn-soft">Başlangıç Verilerini Yenile</button>
            </form>
        </div>

        <p class="note">
            Not: Bu kurulum yalnızca <strong>zeoma_express</strong> veritabanı üzerinde çalışır; diğer projelerinize veya veritabanlarınıza kesinlikle dokunmaz.
        </p>
    </div>
</body>
</html>
