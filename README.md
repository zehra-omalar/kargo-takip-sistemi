# kargo-takip-sistemi
Kargoların gönderim, transfer ve teslimat süreçlerinin takip edilmesini ve yönetilmesini sağlar.

## Proje Tanıtım Videosu
- **YouTube:** [Kargo Takip Sistemi Tanıtım Videosu - Zehra Omalar (254309040)](https://youtu.be/18ow3ikKdTQ?si=ntUITGYt2HoitX3k)

## Canlı Demo
- **Vercel:** [Kargo Takip Sistemi - Zehra Omalar (254309040)](https://kargo-takip-sistemi-pink.vercel.app/)

---

## Veritabanı Entegrasyonu (PHP + MySQL / phpMyAdmin)

Proje **PHP (PDO) + MySQL** altyapısı ile `zeoma_express` veritabanına bağlanmıştır. Yerel sunucuda (**XAMPP / WAMP**) çalıştırıldığında tüm kargo sorgulama, yeni kargo oluşturma, durum ilerletme, silme ve kullanıcı girişi işlemleri doğrudan **MySQL / phpMyAdmin** üzerinden yürütülür.

### Veritabanı Tabloları (`zeoma_express`)
- **`users`** — Sistem giriş kullanıcıları (`id`, `username`, `password`, `full_name`, `role`, `created_at`)
- **`shipments`** — Kargo kayıtları (`id`, `tracking_no`, `sender`, `receiver`, `origin`, `destination`, `current_hub`, `status`, `category`, `weight`, `eta`, `step_index`, `created_at`)
- **`shipment_history`** — Kargo hareket geçmişi (`id`, `shipment_id` *(FK → shipments.id ON DELETE CASCADE)*, `event_date`, `description`, `sort_order`)

### Dosya Yapısı
- `index.html` / `kargo_takip_sistemi.php` — Kargo takip ve yönetim arayüzü
- `db.php` — PDO ile MySQL bağlantı ve ilk çalıştırmada otomatik tablo/veri kurulum dosyası
- `api.php` — Kargo listeleme, ekleme, durum güncelleme, silme ve oturum açma REST API uç noktaları
- `veritabani.sql` — phpMyAdmin üzerinden içe aktarılabilen hazır MySQL veritabanı şeması ve başlangıç verileri
- `kurulum.php` — Veritabanı/phpMyAdmin bağlantı kontrol ve veri yenileme ekranı
- `baslat.bat` — Windows üzerinde XAMPP ile tek tıkla başlatıcı

### Yerel Kurulum (XAMPP + phpMyAdmin)
1. Klasörü `C:\xampp\htdocs\ZeomaExpress` dizinine kopyalayın veya klasördeki `baslat.bat` dosyasına çift tıklayın.
2. XAMPP üzerinden **Apache** ve **MySQL** servislerini başlatın.
3. Tarayıcıdan `http://localhost/ZeomaExpress/` adresini açın (`db.php` ilk açılışta `zeoma_express` veritabanını phpMyAdmin üzerinde otomatik kurar; dilerseniz `veritabani.sql` dosyasını manuel olarak da içe aktarabilirsiniz).
4. **Örnek Giriş:** Kullanıcı Adı: `zeoma` · Şifre: `1234`
