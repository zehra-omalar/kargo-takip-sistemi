<?php
/**
 * Zeoma Express - MySQL Veritabanı Bağlantı ve Otomatik Kurulum Dosyası (PDO)
 * XAMPP ve WAMP (3306 / 3307 portları) ile tam uyumludur.
 */

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'zeoma_express');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORTS', ['3306', '3307', '3308']);

/**
 * PDO üzerinden MySQL bağlantısını kurar.
 * Veritabanı henüz oluşturulmamışsa tabloları ve başlangıç verilerini otomatik kurar.
 */
function getDBConnection(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $serverPdo = null;
    $lastError = null;
    $connectedPort = '3306';

    // XAMPP (3306) ve WAMP alternatif (3307) MySQL portlarını sırayla dene
    foreach (DB_PORTS as $port) {
        try {
            $dsnServer = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', DB_HOST, $port);
            $serverPdo = new PDO($dsnServer, DB_USER, DB_PASS, $options);
            $connectedPort = $port;
            break;
        } catch (PDOException $e) {
            $lastError = $e;
        }
    }

    if ($serverPdo === null) {
        throw new RuntimeException(
            'MySQL veritabanı sunucusuna bağlanılamadı. Lütfen XAMPP veya WAMP üzerinden MySQL servisinin açık olduğundan emin olun. (' .
            ($lastError ? $lastError->getMessage() : 'Bağlantı hatası') . ')'
        );
    }

    // Veritabanı yoksa Türkçe karakter desteğiyle oluştur
    $dbNameQuoted = '`' . str_replace('`', '``', DB_NAME) . '`';
    $serverPdo->exec("CREATE DATABASE IF NOT EXISTS {$dbNameQuoted} CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci");

    // Doğrudan zeoma_express veritabanına bağlan
    $dsnDb = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, $connectedPort, DB_NAME);
    $pdo = new PDO($dsnDb, DB_USER, DB_PASS, $options);

    // Tablolar henüz kurulmamışsa şemayı ve örnek verileri ilk kez yükle
    initializeSchemaIfNeeded($pdo);

    return $pdo;
}

/**
 * İlk çalıştırmada tablolar mevcut değilse oluşturur ve başlangıç kayıtlarını ekler.
 */
function initializeSchemaIfNeeded(PDO $pdo): void
{
    $stmt = $pdo->query("SHOW TABLES LIKE 'shipments'");
    $shipmentsTableExists = (bool) $stmt->fetchColumn();

    if ($shipmentsTableExists) {
        return;
    }

    // 1. Kullanıcılar tablosu
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `full_name` VARCHAR(100) NOT NULL DEFAULT 'Zeoma Yönetici',
            `role` VARCHAR(30) NOT NULL DEFAULT 'yonetici',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci
    ");

    // 2. Kargolar tablosu
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `shipments` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `tracking_no` VARCHAR(30) NOT NULL UNIQUE,
            `sender` VARCHAR(120) NOT NULL,
            `receiver` VARCHAR(120) NOT NULL,
            `origin` VARCHAR(120) NOT NULL,
            `destination` VARCHAR(120) NOT NULL,
            `current_hub` VARCHAR(150) NOT NULL,
            `status` VARCHAR(40) NOT NULL DEFAULT 'Hazırlanıyor',
            `category` VARCHAR(80) NOT NULL,
            `weight` VARCHAR(40) NOT NULL,
            `eta` VARCHAR(60) NOT NULL,
            `step_index` INT NOT NULL DEFAULT 1,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci
    ");

    // 3. Kargo hareket geçmişi tablosu
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `shipment_history` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `shipment_id` INT NOT NULL,
            `event_date` VARCHAR(40) NOT NULL,
            `description` VARCHAR(255) NOT NULL,
            `sort_order` INT NOT NULL DEFAULT 0,
            CONSTRAINT `fk_shipment_history_shipment`
                FOREIGN KEY (`shipment_id`) REFERENCES `shipments`(`id`)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci
    ");

    // Varsayılan yönetici kullanıcısını ekle
    $userCount = (int) $pdo->query("SELECT COUNT(*) FROM `users`")->fetchColumn();
    if ($userCount === 0) {
        $insUser = $pdo->prepare("INSERT INTO `users` (`username`, `password`, `full_name`, `role`) VALUES (?, ?, ?, ?)");
        $insUser->execute(['zeoma', '1234', 'Zehra Omalar', 'yonetici']);
    }

    // Varsayılan 4 başlangıç kargosunu ve hareket geçmişini ekle
    $pdo->beginTransaction();
    try {
        $seedShipments = [
            [
                'tracking_no' => 'ZMO-2026-101',
                'sender'      => 'Zeoma Butik Depo',
                'receiver'    => 'Zehra Omalar',
                'origin'      => 'Tokat Şube',
                'destination' => 'Samsun Şube',
                'current_hub' => 'Samsun Aktarma Merkezi',
                'status'      => 'Dağıtımda',
                'category'    => 'Tekstil / Giyim',
                'weight'      => '1.2 kg',
                'eta'         => 'Bugün 17:00',
                'step_index'  => 2,
                'created_at'  => '2026-12-06 20:04:00',
                'history'     => [
                    ['06.12.2026 09:15', 'Gönderi çıkış şubesinde kabul edildi.', 1],
                    ['06.12.2026 14:40', 'Bölge aktarma merkezine ulaştı.', 2],
                    ['06.12.2026 18:20', 'Teslimat kuryesine zimmetlendi.', 3],
                ],
            ],
            [
                'tracking_no' => 'ZMO-2026-102',
                'sender'      => 'Zeoma Kozmetik',
                'receiver'    => 'Elif Demir',
                'origin'      => 'İstanbul Merkez',
                'destination' => 'Ankara Çankaya',
                'current_hub' => 'Ankara Teslim Şubesi',
                'status'      => 'Dağıtımda',
                'category'    => 'Kozmetik / Bakım',
                'weight'      => '0.8 kg',
                'eta'         => 'Yarın 14:30',
                'step_index'  => 2,
                'created_at'  => '2026-12-06 20:03:00',
                'history'     => [
                    ['05.12.2026 11:00', 'Sipariş paketlendi ve barkodlandı.', 1],
                    ['06.12.2026 08:50', 'Varış il merkezine sevk edildi.', 2],
                ],
            ],
            [
                'tracking_no' => 'ZMO-2026-103',
                'sender'      => 'Zeoma Ev Tekstil',
                'receiver'    => 'Merve Kaya',
                'origin'      => 'Bursa Şube',
                'destination' => 'İzmir Konak',
                'current_hub' => 'İzmir Konak (Teslim Edildi)',
                'status'      => 'Teslim Edildi',
                'category'    => 'Ev Tekstili',
                'weight'      => '2.4 kg',
                'eta'         => 'Teslim Edildi',
                'step_index'  => 3,
                'created_at'  => '2026-12-06 20:02:00',
                'history'     => [
                    ['03.12.2026 10:20', 'Gönderi yola çıktı.', 1],
                    ['04.12.2026 16:05', 'Alıcıya eksiksiz teslim edildi.', 2],
                ],
            ],
            [
                'tracking_no' => 'ZMO-2026-104',
                'sender'      => 'Zeoma Lojistik',
                'receiver'    => 'Caner Öz',
                'origin'      => 'Tokat Merkez',
                'destination' => 'Trabzon Ortahisar',
                'current_hub' => 'Tokat Merkez Hazırlık',
                'status'      => 'Hazırlanıyor',
                'category'    => 'Standart Paket',
                'weight'      => '1.6 kg',
                'eta'         => '2 İş Günü',
                'step_index'  => 1,
                'created_at'  => '2026-12-06 20:01:00',
                'history'     => [
                    ['06.12.2026 20:00', 'Kargo kaydı oluşturuldu, çıkışa hazırlanıyor.', 1],
                ],
            ],
        ];

        $insShipment = $pdo->prepare("
            INSERT INTO `shipments`
                (`tracking_no`, `sender`, `receiver`, `origin`, `destination`, `current_hub`, `status`, `category`, `weight`, `eta`, `step_index`, `created_at`)
            VALUES
                (:tracking_no, :sender, :receiver, :origin, :destination, :current_hub, :status, :category, :weight, :eta, :step_index, :created_at)
        ");

        $insHistory = $pdo->prepare("
            INSERT INTO `shipment_history` (`shipment_id`, `event_date`, `description`, `sort_order`)
            VALUES (:shipment_id, :event_date, :description, :sort_order)
        ");

        foreach ($seedShipments as $item) {
            $insShipment->execute([
                ':tracking_no' => $item['tracking_no'],
                ':sender'      => $item['sender'],
                ':receiver'    => $item['receiver'],
                ':origin'      => $item['origin'],
                ':destination' => $item['destination'],
                ':current_hub' => $item['current_hub'],
                ':status'      => $item['status'],
                ':category'    => $item['category'],
                ':weight'      => $item['weight'],
                ':eta'         => $item['eta'],
                ':step_index'  => $item['step_index'],
                ':created_at'  => $item['created_at'],
            ]);

            $shipmentId = (int) $pdo->lastInsertId();
            foreach ($item['history'] as $h) {
                $insHistory->execute([
                    ':shipment_id' => $shipmentId,
                    ':event_date'  => $h[0],
                    ':description' => $h[1],
                    ':sort_order'  => $h[2],
                ]);
            }
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
