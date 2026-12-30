-- ==========================================================
-- Zeoma Express - Akıllı Kargo Takip Sistemi
-- MySQL / phpMyAdmin Veritabanı Şeması ve Başlangıç Verileri
-- ==========================================================

SET NAMES utf8mb4;
SET TIME_ZONE = '+03:00';

CREATE DATABASE IF NOT EXISTS `zeoma_express`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_turkish_ci;

USE `zeoma_express`;

-- Mevcut tablolar varsa yeniden kurulum için temizle (Sadece zeoma_express içinde çalışır)
DROP TABLE IF EXISTS `shipment_history`;
DROP TABLE IF EXISTS `shipments`;
DROP TABLE IF EXISTS `users`;

-- 1. KULLANICILAR TABLOSU
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL DEFAULT 'Zeoma Yönetici',
    `role` VARCHAR(30) NOT NULL DEFAULT 'yonetici',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- Örnek sistem giriş kullanıcısı (Kullanıcı Adı: zeoma | Şifre: 1234)
INSERT INTO `users` (`username`, `password`, `full_name`, `role`) VALUES
('zeoma', '1234', 'Zehra Omalar', 'yonetici');

-- 2. KARGOLAR TABLOSU
CREATE TABLE `shipments` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- Başlangıç kargo kayıtları
INSERT INTO `shipments` (`id`, `tracking_no`, `sender`, `receiver`, `origin`, `destination`, `current_hub`, `status`, `category`, `weight`, `eta`, `step_index`, `created_at`) VALUES
(1, 'ZMO-2026-101', 'Zeoma Butik Depo', 'Zehra Omalar', 'Tokat Şube', 'Samsun Şube', 'Samsun Aktarma Merkezi', 'Dağıtımda', 'Tekstil / Giyim', '1.2 kg', 'Bugün 17:00', 2, '2026-12-06 20:04:00'),
(2, 'ZMO-2026-102', 'Zeoma Kozmetik', 'Elif Demir', 'İstanbul Merkez', 'Ankara Çankaya', 'Ankara Teslim Şubesi', 'Dağıtımda', 'Kozmetik / Bakım', '0.8 kg', 'Yarın 14:30', 2, '2026-12-06 20:03:00'),
(3, 'ZMO-2026-103', 'Zeoma Ev Tekstil', 'Merve Kaya', 'Bursa Şube', 'İzmir Konak', 'İzmir Konak (Teslim Edildi)', 'Teslim Edildi', 'Ev Tekstili', '2.4 kg', 'Teslim Edildi', 3, '2026-12-06 20:02:00'),
(4, 'ZMO-2026-104', 'Zeoma Lojistik', 'Caner Öz', 'Tokat Merkez', 'Trabzon Ortahisar', 'Tokat Merkez Hazırlık', 'Hazırlanıyor', 'Standart Paket', '1.6 kg', '2 İş Günü', 1, '2026-12-06 20:01:00');

-- 3. KARGO HAREKET GEÇMİŞİ TABLOSU (shipments tablosuna bağlı, kargo silinirse geçmişi de otomatik silinir)
CREATE TABLE `shipment_history` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `shipment_id` INT NOT NULL,
    `event_date` VARCHAR(40) NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    CONSTRAINT `fk_shipment_history_shipment`
        FOREIGN KEY (`shipment_id`) REFERENCES `shipments`(`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- Başlangıç kargo hareket geçmişi kayıtları
INSERT INTO `shipment_history` (`shipment_id`, `event_date`, `description`, `sort_order`) VALUES
(1, '06.12.2026 09:15', 'Gönderi çıkış şubesinde kabul edildi.', 1),
(1, '06.12.2026 14:40', 'Bölge aktarma merkezine ulaştı.', 2),
(1, '06.12.2026 18:20', 'Teslimat kuryesine zimmetlendi.', 3),
(2, '05.12.2026 11:00', 'Sipariş paketlendi ve barkodlandı.', 1),
(2, '06.12.2026 08:50', 'Varış il merkezine sevk edildi.', 2),
(3, '03.12.2026 10:20', 'Gönderi yola çıktı.', 1),
(3, '04.12.2026 16:05', 'Alıcıya eksiksiz teslim edildi.', 2),
(4, '06.12.2026 20:00', 'Kargo kaydı oluşturuldu, çıkışa hazırlanıyor.', 1);
