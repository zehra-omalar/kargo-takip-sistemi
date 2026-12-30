<!DOCTYPE html>
<!-- HTML5 belge tipi tanımlaması ve sayfa dilinin Türkçe (tr) olarak belirlenmesi -->
<html lang="tr">
<head>
    <!-- Türkçe karakterlerin sorunsuz görünmesi için UTF-8 karakter kodlaması -->
    <meta charset="UTF-8">
    <!-- Mobil ve tablet cihazlarda uyumlu (responsive) görünüm için viewport ayarı -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tarayıcı sekmesinde görünen sayfa başlığı -->
    <title>Zeoma Express - Akıllı Kargo Takip</title>
    <!-- İkon kullanımı için Font Awesome 6.4.0 harici ikon kütüphanesi (CDN) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Modern tipografi için Google Fonts üzerinden 'Plus Jakarta Sans' yazı tipi ailesi -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Sayfa içi (Internal) CSS stil tanımlamaları başlangıcı -->
    <style>
        /* :root seçicisi ile tüm sayfada tekrar kullanılabilir CSS Değişkenleri (Custom Properties) ve renk paleti tanımlandı */
        :root {
            --pink-bg: #fff5f8;
            --pink-soft: #fce7f3;
            --pink-mid: #f9a8d4;
            --pink-main: #ec4899;
            --pink-deep: #db2777;
            --ink-black: #090d16;
            --ink-dark: #18181b;
            --ink-muted: #52525b;
            --surface: #ffffff;
            --surface-soft: #fff9fb;
            --border-pink: #f5d0fe;
            --success: #15803d;
            --warning: #b45309;
        }

        /* Evrensel seçici (*) ile tarayıcı varsayılan boşlukları sıfırlandı (CSS Reset), kutu modeli border-box yapıldı ve ana font atandı */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Gövde (body) stili: Yumuşak geçişli arka plan (linear-gradient), dikey Flexbox düzeni ve taşma kontrolü kullanıldı */
        body {
            background: linear-gradient(180deg, #fff5f8 0%, #ffffff 45%, #fff8fa 100%);
            color: var(--ink-black);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Elemanları gerektiğinde tamamen gizlemek için yardımcı (utility) sınıf */
        .hidden {
            display: none !important;
        }

        /* Üst Navigasyon ve Açılır Menüler */
        /* Sayfa kaydırılsa bile üstte sabit kalan (position: sticky) ve buzlu cam efekti (backdrop-filter: blur) verilen menü çubuğu */
        .navbar {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--pink-soft);
            padding: 0.9rem 2rem;
            position: sticky;
            top: 0;
            z-index: 150;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        /* Sol üstteki marka/logo kapsayıcısı (Flexbox ile ikon ve metin yan yana hizalandı) */
        .logo-area {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--ink-black);
            cursor: pointer;
        }

        /* Logo solundaki pembe gradyanlı ve gölgeli kutu ikonu alanı */
        .logo-badge {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: linear-gradient(135deg, #fbcfe8 0%, #f472b6 100%);
            color: var(--ink-black);
            border: 1.5px solid var(--pink-main);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            box-shadow: 0 6px 16px rgba(236, 72, 153, 0.2);
        }

        /* Marka adındaki 'Express' vurgusu için italikliği kaldırıp koyu pembe renk verme */
        .logo-area span em {
            font-style: normal;
            color: var(--pink-deep);
        }

        /* Menü butonlarını yan yana dizmek ve dar ekranda alt satıra geçirmek (flex-wrap) için kapsayıcı */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        /* Açılır menünün (dropdown-menu) kendisine göre konumlanması için position: relative verildi */
        .nav-dropdown {
            position: relative;
        }

        /* Üst menü standart buton tasarımı: Yuvarlatılmış hap görünümü (border-radius: 999px) ve yumuşak geçiş (transition) */
        .nav-btn {
            background: transparent;
            border: 1px solid transparent;
            color: var(--ink-dark);
            padding: 0.55rem 0.9rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.2s ease;
        }

        /* Menü butonunun üzerine gelindiğinde (hover) veya açılır menü açıkken (.open) uygulanacak renk değişimi */
        .nav-btn:hover,
        .nav-dropdown.open .nav-btn {
            background: var(--pink-soft);
            color: var(--pink-deep);
        }

        /* Aktif olan sekmenin menü butonunu siyah arka plan ve beyaz yazı ile vurgulama */
        .nav-btn.active {
            background: var(--ink-black);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(9, 13, 22, 0.14);
        }

        /* Sağ üstteki 'Giriş Yap' butonu için özel pembe gradyanlı vurgu tasarımı */
        .nav-login-btn {
            background: linear-gradient(135deg, #fbcfe8 0%, #f472b6 100%);
            border: 1.5px solid var(--pink-main);
            color: var(--ink-black);
            padding: 0.55rem 1rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            transition: all 0.2s ease;
        }

        /* Giriş butonuna hover yapıldığında veya giriş sekmesi aktifken koyu temaya geçiş */
        .nav-login-btn:hover,
        .nav-login-btn.active {
            background: var(--ink-black);
            border-color: var(--ink-black);
            color: #ffffff;
        }

        /* Açılır menü kutusu: Varsayılan olarak gizli (display: none), mutlak konumlandırmalı (position: absolute) */
        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            min-width: 270px;
            background: #ffffff;
            border: 1.5px solid var(--pink-soft);
            border-radius: 18px;
            box-shadow: 0 18px 38px rgba(9, 13, 22, 0.14);
            padding: 0.45rem;
            z-index: 220;
            display: none;
            flex-direction: column;
        }

        /* JavaScript ile .open sınıfı eklendiğinde açılır menüyü görünür yapıp dropFade animasyonunu oynatma */
        .nav-dropdown.open .dropdown-menu {
            display: flex;
            animation: dropFade 0.18s ease;
        }

        /* Açılır menü için yukarıdan aşağı hafif kayarak beliren @keyframes animasyonu */
        @keyframes dropFade {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Açılır menü içindeki her bir tıklanabilir satır elemanı */
        .dropdown-item {
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--pink-bg);
            padding: 0.72rem 0.85rem;
            text-align: left;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--ink-dark);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            transition: all 0.15s ease;
        }

        /* Son menü elemanının alt çizgisini kaldırma (:last-child sözde sınıfı) */
        .dropdown-item:last-child {
            border-bottom: none;
        }

        /* Açılır menü elemanının üzerine gelindiğinde arka plan ve yazı rengi değişimi */
        .dropdown-item:hover {
            background: var(--pink-soft);
            color: var(--pink-deep);
            border-radius: 10px;
        }

        /* Alt bilgi paneli için yardımcı kart ve buton stilleri */
        .sub-panel {
            background: var(--surface-soft);
            border: 1px solid var(--pink-soft);
            border-radius: 12px;
            margin: 0.25rem 0.35rem 0.35rem 0.35rem;
            padding: 0.55rem 0.75rem;
            font-size: 0.8rem;
            color: var(--ink-dark);
        }

        .sub-panel button {
            margin-top: 0.4rem;
            background: var(--ink-black);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 0.35rem 0.7rem;
            font-size: 0.76rem;
            font-weight: 700;
            cursor: pointer;
        }

        /* Üst menüdeki barkod ikonlu 'Hızlı Sorgu' kısayol butonu */
        .nav-search-btn {
            background: var(--pink-soft);
            color: var(--pink-deep);
            border: 1px solid var(--pink-mid);
            padding: 0.55rem 0.95rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.2s ease;
        }

        .nav-search-btn:hover {
            background: var(--pink-main);
            color: #ffffff;
        }

        /* Hafif Buğulu Görselli Üst Alan */
        /* Sayfa üstündeki geniş tanıtım (Hero Banner) alanı; alt katmanları sınırlamak için overflow: hidden kullanıldı */
        .wave-banner {
            position: relative;
            overflow: hidden;
            padding: 2.5rem 2.2rem 5.6rem 2.2rem;
            border-bottom: 1px solid var(--pink-mid);
            background: linear-gradient(125deg, rgba(252, 231, 243, 0.92) 0%, rgba(251, 207, 232, 0.88) 55%, rgba(249, 168, 212, 0.9) 100%);
        }

        /* Banner arka planındaki lojistik görseline bulanıklık (filter: blur) ve düşük opaklık veren dekoratif katman */
        .banner-blur-bg {
            position: absolute;
            inset: -16px;
            background-image: url("https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=75");
            background-size: cover;
            background-position: center;
            filter: blur(5px) saturate(1.1);
            opacity: 0.22;
            z-index: 0;
            pointer-events: none;
        }

        /* Arka plan görselinin üzerine binerek yazı okunabilirliğini artıran yarı saydam pembe tül katmanı */
        .banner-pink-veil {
            position: absolute;
            inset: 0;
            background: linear-gradient(125deg, rgba(255, 245, 248, 0.78) 0%, rgba(252, 231, 243, 0.72) 55%, rgba(249, 168, 212, 0.68) 100%);
            z-index: 1;
            pointer-events: none;
        }

        /* Banner içindeki başlık ve istatistik kutularını ortalayıp iki uca hizalayan içerik kapsayıcısı */
        .wave-banner-inner {
            position: relative;
            z-index: 2;
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        /* Banner ana başlık ve alt açıklama tipografi ayarları */
        .wave-banner h1 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--ink-black);
            letter-spacing: -0.025em;
        }

        .wave-banner h1 span {
            color: var(--pink-deep);
        }

        .wave-banner p {
            color: var(--ink-dark);
            margin-top: 0.35rem;
            font-size: 0.98rem;
            font-weight: 600;
        }

        /* Sağ üstteki özet kargo istatistik kutularını yan yana dizen Flexbox satırı */
        .hero-stats-row {
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        /* Her bir istatistik kartı (Toplam, Dağıtımda, Teslim Edildi) için cam efektli kutu tasarımı */
        .hero-stat-box {
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(219, 39, 119, 0.25);
            border-radius: 16px;
            padding: 0.65rem 1.05rem;
            min-width: 118px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        /* İstatistik kutusunun üzerine gelindiğinde hafif yukarı kalkma (translateY) ve gölge efekti */
        .hero-stat-box:hover {
            background: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(219, 39, 119, 0.14);
        }

        .hero-stat-box small {
            display: block;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--pink-deep);
        }

        .hero-stat-box strong {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--ink-black);
        }

        /* Banner'ın alt kenarında yumuşak geçiş sağlayan SVG dalga görselinin konumlandırılması */
        .wave-divider {
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            width: 100%;
            height: 68px;
            display: block;
            z-index: 2;
        }

        /* Ana Kapsayıcı */
        /* Sayfa ana içerik alanı: Negatif üst boşluk (-3.4rem) ile kartların üst banner ile modern şekilde kesişmesi sağlandı */
        .main-container {
            max-width: 1120px;
            margin: -3.4rem auto 2.5rem auto;
            padding: 0 1.25rem;
            flex: 1;
            width: 100%;
            position: relative;
            z-index: 10;
        }

        /* SPA (Tek Sayfa Uygulaması) yapısı için tüm sekme içerikleri varsayılan olarak gizlenir */
        .tab-content {
            display: none;
        }

        /* Sadece .active sınıfına sahip olan sekme ekranda gösterilir ve fadeSlide animasyonu çalışır */
        .tab-content.active {
            display: block;
            animation: fadeSlide 0.28s ease;
        }

        /* Sekmeler arası geçişte içeriğin aşağıdan yukarı yumuşakça belirmesini sağlayan animasyon */
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Üst Vitrin */
        /* Anasayfa üst bölümünü sol tanıtım (1.25fr) ve sağ sorgulama kartı (1fr) olarak 2 sütuna bölen CSS Grid yapısı */
        .hero-split-grid {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 1.4rem;
            align-items: stretch;
            margin-bottom: 1.5rem;
        }

        /* Sol vitrin kartı: Tanıtım metni, kargo görseli ve rol seçici butonları barındıran dikey Flex kutusu */
        .parachute-showcase {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #ffffff 0%, #fff0f6 100%);
            border: 1.5px solid var(--pink-soft);
            border-radius: 24px;
            padding: 1.8rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1.2rem;
            box-shadow: 0 14px 32px rgba(236, 72, 153, 0.08);
        }

        /* Sol vitrin içindeki sağ üst küçük fotoğraf çerçevesi */
        .card-soft-photo {
            position: relative;
            width: 146px;
            height: 116px;
            border-radius: 20px;
            overflow: hidden;
            border: 1.5px solid var(--pink-mid);
            flex-shrink: 0;
            box-shadow: 0 10px 22px rgba(219, 39, 119, 0.14);
        }

        /* Fotoğrafın çerçeveyi orantılı doldurması için object-fit: cover kullanıldı */
        .card-soft-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: contrast(1.04) saturate(1.06);
            transform: scale(1.02);
            display: block;
        }

        /* Fotoğrafın alt kısmındaki yarı saydam koyu etiket şeridi */
        .card-soft-photo-caption {
            position: absolute;
            inset: auto 0 0 0;
            background: rgba(9, 13, 22, 0.76);
            backdrop-filter: blur(4px);
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 0.3rem 0.55rem;
            text-align: center;
        }

        .parachute-showcase > * {
            position: relative;
            z-index: 2;
        }

        .parachute-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.2rem;
        }

        .parachute-showcase h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--ink-black);
            margin-bottom: 0.3rem;
        }

        .parachute-showcase p {
            color: var(--ink-muted);
            font-size: 0.92rem;
            line-height: 1.5;
        }

        /* Pembe hap şeklinde ana aksiyon (CTA) butonu */
        .btn-pink-pill {
            background: var(--pink-main);
            color: #ffffff;
            border: none;
            padding: 0.72rem 1.4rem;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.28);
            transition: all 0.2s ease;
        }

        .btn-pink-pill:hover {
            background: var(--pink-deep);
            transform: translateY(-1px);
        }

        /* Kullanıcı rolü (Müşteri, Kurye, Yönetici) seçim butonlarını tutan alt şerit */
        .role-strip {
            display: flex;
            gap: 0.45rem;
            flex-wrap: wrap;
            padding-top: 0.85rem;
            border-top: 1px solid var(--pink-soft);
        }

        /* Tekil rol seçim çipi (butonu) stili */
        .role-chip {
            background: rgba(255, 255, 255, 0.92);
            color: var(--ink-dark);
            border: 1px solid var(--border-pink);
            padding: 0.45rem 0.82rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.2s ease;
        }

        /* Seçili (.active) veya üzerine gelinen rol çipini siyah arka planla vurgulama */
        .role-chip:hover,
        .role-chip.active {
            background: var(--ink-black);
            color: #ffffff;
            border-color: var(--ink-black);
        }

        /* Seçilen role göre değişen sol kenarı pembe şeritli bilgilendirme kutusu */
        .role-note {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--pink-soft);
            border-left: 4px solid var(--pink-main);
            border-radius: 12px;
            padding: 0.65rem 0.9rem;
            font-size: 0.84rem;
            color: var(--ink-dark);
        }

        /* Sağ Açık Pembe Gönderi Sorgula Kartı */
        /* Anasayfa sağ taraftaki kargo takip numarası sorgulama kartı */
        .query-card-pink {
            background: linear-gradient(155deg, #fbcfe8 0%, #f9a8d4 100%);
            border: 1.5px solid #f472b6;
            border-radius: 24px;
            padding: 1.85rem;
            box-shadow: 0 14px 32px rgba(236, 72, 153, 0.16);
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }

        .query-card-pink h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--ink-black);
        }

        /* Kargo takip numarasının girildiği metin kutusu (input) */
        .query-input-box {
            width: 100%;
            background: #ffffff;
            color: var(--ink-black);
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            padding: 0.85rem 1rem;
            font-size: 0.96rem;
            font-weight: 700;
            outline: none;
            box-shadow: 0 4px 12px rgba(190, 24, 93, 0.08);
        }

        /* Input alanına tıklandığında (:focus) kenarlık rengini belirginleştirme */
        .query-input-box:focus {
            border-color: var(--ink-black);
        }

        /* Sorgu kartı içindeki 'Canlı Takip Sistemi Hazır' durum göstergesi kutusu */
        .status-verify-box {
            background: #ffffff;
            border-radius: 12px;
            padding: 0.72rem 0.95rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            box-shadow: 0 4px 12px rgba(190, 24, 93, 0.06);
        }

        .status-verify-left {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 800;
            font-size: 0.9rem;
            color: var(--ink-black);
        }

        /* Onay (tik) ikonunu yuvarlak pembe rozet içinde ortalama */
        .status-check-circle {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--pink-main);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
        }

        .status-badge-right {
            text-align: right;
            font-size: 0.68rem;
            font-weight: 800;
            color: var(--pink-deep);
            line-height: 1.25;
        }

        /* Tam genişlikte siyah 'Gönderiyi Sorgula' aksiyon butonu */
        .btn-query-black {
            width: 100%;
            background: var(--ink-black);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 0.86rem 1.2rem;
            font-size: 0.96rem;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s ease;
            box-shadow: 0 8px 18px rgba(9, 13, 22, 0.18);
        }

        .btn-query-black:hover {
            background: var(--pink-deep);
        }

        /* Tek tıkla örnek kargo numarası denemek için hızlı seçim etiketleri (quick-pills) */
        .quick-pills {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .quick-pill {
            background: rgba(255, 255, 255, 0.85);
            color: var(--ink-black);
            border: 1px solid rgba(219, 39, 119, 0.25);
            padding: 0.3rem 0.72rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .quick-pill:hover {
            background: var(--ink-black);
            color: #ffffff;
            border-color: var(--ink-black);
        }

        /* Beyaz Kartlar ve Giriş Alanı */
        /* Sayfa genelinde kullanılan standart beyaz içerik kartı bileşeni */
        .card {
            background: var(--surface);
            border-radius: 22px;
            padding: 2rem;
            box-shadow: 0 12px 30px rgba(236, 72, 153, 0.06);
            border: 1px solid var(--pink-soft);
            margin-bottom: 1.5rem;
        }

        .card h2 {
            font-size: 1.38rem;
            font-weight: 800;
            color: var(--ink-black);
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .card p.subtitle {
            color: var(--ink-muted);
            font-size: 0.93rem;
            margin-bottom: 1.3rem;
        }

        /* Kullanıcı giriş (Login) formunu ortalayan daraltılmış özel kart kabuğu */
        .login-shell {
            max-width: 480px;
            margin: 0.5rem auto 1.5rem auto;
            background: linear-gradient(160deg, #ffffff 0%, #fff5f8 100%);
            border: 1.5px solid var(--pink-mid);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 14px 32px rgba(236, 72, 153, 0.12);
        }

        /* Test amaçlı örnek kullanıcı adı ve şifreyi gösteren ipucu kutusu */
        .login-demo-hint {
            background: var(--pink-soft);
            border: 1px solid var(--pink-mid);
            color: var(--ink-dark);
            border-radius: 12px;
            padding: 0.75rem 0.95rem;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 1.1rem;
        }

        /* Form elemanlarını (etiket + input/select) alt alta düzenleyen grup yapısı */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            margin-bottom: 0.9rem;
        }

        .form-group label {
            font-size: 0.8rem;
            font-weight: 800;
            color: var(--ink-dark);
        }

        /* Tüm form input ve açılır seçim (select) kutuları için ortak görünüm */
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.78rem 0.95rem;
            border: 1.5px solid var(--border-pink);
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--ink-black);
            background: #ffffff;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--pink-main);
        }

        /* Form gönderimlerinde kullanılan birincil (primary) buton stili */
        .btn-primary {
            background: var(--ink-black);
            color: #ffffff;
            border: none;
            padding: 0.82rem 1.35rem;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: var(--pink-deep);
        }

        /* Kullanıcıya işlem sonucu (başarı veya hata) bildiren uyarı mesajı kutuları */
        .alert {
            padding: 0.88rem 1.1rem;
            border-radius: 12px;
            margin-top: 0.75rem;
            margin-bottom: 0.75rem;
            font-size: 0.88rem;
            font-weight: 700;
        }

        /* Hatalı işlemlerde gösterilen kırmızı tonlu uyarı stili */
        .alert.error {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }

        /* Başarılı işlemlerde gösterilen pembe tonlu onay stili */
        .alert.success {
            background: #fdf2f8;
            color: var(--pink-deep);
            border: 1px solid var(--pink-mid);
        }

        /* 7/24 Destek Merkezi */
        /* Anasayfa altındaki 2 sütunlu (0.9fr 1.1fr) destek ve rehber tanıtım bölümü */
        .support-section {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #fff5f8 0%, #fce7f3 100%);
            border: 1.5px solid var(--pink-soft);
            border-radius: 24px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 1.5rem;
            align-items: center;
        }

        /* Destek bölümü arka planı için hafif bulanıklaştırılmış görsel katmanı */
        .support-bg-blur {
            position: absolute;
            inset: -14px;
            background-image: url("https://images.unsplash.com/photo-1616401784845-180882ba9ba8?auto=format&fit=crop&w=1400&q=70");
            background-size: cover;
            background-position: center;
            filter: blur(6px);
            opacity: 0.14;
            z-index: 0;
            pointer-events: none;
        }

        .support-section > * {
            position: relative;
            z-index: 1;
        }

        .support-left h2 {
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--ink-black);
            margin-bottom: 0.4rem;
        }

        .support-left p {
            color: var(--ink-dark);
            font-size: 0.94rem;
            margin-bottom: 1.1rem;
        }

        /* Destek kartlarını 2x2 ızgara (CSS Grid) şeklinde yerleştiren kapsayıcı */
        .support-grid-4 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        /* Her bir tıklanabilir destek/rehber kısayol kartı */
        .support-card-item {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(6px);
            border: 1px solid var(--pink-soft);
            border-radius: 18px;
            padding: 1.2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 6px 16px rgba(236, 72, 153, 0.05);
        }

        .support-card-item:hover {
            border-color: var(--pink-main);
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(236, 72, 153, 0.14);
        }

        .support-card-item i {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: var(--pink-soft);
            color: var(--pink-deep);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 0.65rem;
        }

        .support-card-item h3 {
            font-size: 0.96rem;
            font-weight: 800;
            color: var(--ink-black);
            margin-bottom: 0.25rem;
        }

        .support-card-item span {
            font-size: 0.8rem;
            color: var(--ink-muted);
            line-height: 1.4;
            display: block;
        }

        /* Harita, Barkod ve Detay Kutuları */
        /* Sorgulanan kargonun aşama ilerlemesini görselleştiren mini rota haritası kutusu */
        .mini-map-container {
            background: linear-gradient(135deg, #fff5f8 0%, #fce7f3 100%);
            border: 1px solid var(--pink-soft);
            border-radius: 18px;
            padding: 1.2rem;
            margin-bottom: 1.35rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .map-top-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .map-top-info span {
            font-size: 0.78rem;
            font-weight: 800;
            color: var(--ink-dark);
            text-transform: uppercase;
        }

        .map-top-info strong {
            color: var(--pink-deep);
            font-size: 0.96rem;
        }

        /* Rota durak ikonlarını eşit aralıklarla yan yana dizen kapsayıcı */
        .map-visual-route {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            padding: 0.45rem 1rem;
        }

        /* ::before sözde elemanı (pseudo-element) ile durak noktalarının arkasından geçen yatay bağlantı çizgisi */
        .map-visual-route::before {
            content: '';
            position: absolute;
            left: 12%;
            right: 12%;
            height: 4px;
            background: var(--pink-mid);
            top: 50%;
            transform: translateY(-50%);
            z-index: 1;
        }

        /* Rota üzerindeki her bir yuvarlak aşama noktası (Kabul, Depo, Dağıtım, Teslimat) */
        .map-node {
            position: relative;
            z-index: 2;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid var(--pink-mid);
            color: var(--ink-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            transition: all 0.25s ease;
        }

        /* Geride bırakılmış (tamamlanmış) rota durakları için açık pembe görünüm */
        .map-node.passed {
            background: #fce7f3;
            border-color: var(--pink-main);
            color: var(--pink-deep);
        }

        /* Kargonun şu an bulunduğu aktif durağı büyüterek (scale) ve parlatarak vurgulama */
        .map-node.current-pin {
            background: var(--ink-black);
            border-color: var(--pink-main);
            color: #ffffff;
            transform: scale(1.15);
            box-shadow: 0 0 12px rgba(236, 72, 153, 0.45);
        }

        /* Kesikli kenarlıklı (dashed) barkod ve gönderi kategorisi gösterim kutusu */
        .barcode-box {
            background: var(--surface-soft);
            border: 1.5px dashed var(--pink-mid);
            border-radius: 14px;
            padding: 1rem 1.2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
            flex-wrap: wrap;
            margin-bottom: 1.35rem;
        }

        /* Barkod koduna gerçekçi görünüm vermek için monospace font ve harf aralığı (letter-spacing) */
        .barcode-lines {
            font-family: monospace;
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 4px;
            color: var(--ink-black);
        }

        /* Gönderici ve Alıcı kartlarını eşit 2 sütuna ayıran Grid düzeni */
        .grid-2-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.1rem;
            margin-bottom: 1.35rem;
        }

        /* İkonlu Gönderici ve Alıcı bilgi panelleri */
        .box-panel {
            background: var(--surface-soft);
            border: 1px solid var(--pink-soft);
            border-radius: 16px;
            padding: 1.15rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .box-panel i {
            font-size: 1.35rem;
            color: var(--pink-deep);
            background: var(--pink-soft);
            padding: 10px;
            border-radius: 12px;
        }

        .box-panel small {
            display: block;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--ink-muted);
        }

        .box-panel strong {
            font-size: 0.96rem;
            font-weight: 800;
            color: var(--ink-black);
        }

        /* Kargo durumlarını (Teslim Edildi, Dağıtımda, Hazırlanıyor) renkli göstermek için rozet (badge) sınıfları */
        .badge {
            display: inline-block;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 800;
            background: var(--pink-soft);
            color: var(--pink-deep);
        }

        .badge.success { background: #dcfce7; color: var(--success); }
        .badge.warning { background: #fef3c7; color: var(--warning); }
        .badge.info { background: var(--pink-soft); color: var(--pink-deep); }
        .badge.category { background: var(--ink-black); color: #ffffff; }

        /* Detay kartı alt bölüm başlıkları */
        .info-section-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--ink-black);
            margin: 1.35rem 0 0.7rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Kargo teknik detaylarını ekran genişliğine göre otomatik sığdıran (auto-fit & minmax) esnek Grid yapısı */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            background: var(--surface-soft);
            border: 1px solid var(--pink-soft);
            border-radius: 16px;
            padding: 1.2rem;
        }

        .info-item small {
            display: block;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--ink-muted);
            margin-bottom: 2px;
        }

        .info-item span {
            font-size: 0.94rem;
            font-weight: 700;
            color: var(--ink-black);
        }

        /* Bilgi & Destek Rehberi sayfasındaki alt sekme (subtab) buton çubuğu */
        .subtab-bar {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1.2rem;
        }

        .subtab-btn {
            background: var(--surface-soft);
            border: 1px solid var(--border-pink);
            color: var(--ink-dark);
            padding: 0.52rem 0.95rem;
            border-radius: 12px;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .subtab-btn.active {
            background: var(--pink-main);
            border-color: var(--pink-main);
            color: #ffffff;
        }

        /* Rehber metinlerinin gösterildiği bilgi kartı ve vurgu kutuları */
        .info-box-card {
            background: var(--surface-soft);
            border: 1px solid var(--pink-soft);
            border-radius: 16px;
            padding: 1.3rem;
            margin-bottom: 1rem;
            line-height: 1.7;
            font-size: 0.92rem;
            color: var(--ink-dark);
        }

        .formula-banner {
            background: #fce7f3;
            border: 1.5px solid var(--pink-mid);
            color: var(--ink-black);
            border-radius: 14px;
            padding: 0.9rem 1.2rem;
            font-weight: 800;
            font-size: 0.92rem;
            margin: 1rem 0;
        }

        .validity-note {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--pink-deep);
            margin-top: 0.6rem;
        }

        /* Kargo hareket geçmişini dikey bir zaman çizelgesi (Timeline) olarak gösteren liste yapısı */
        .timeline {
            list-style: none;
            position: relative;
            padding-left: 22px;
            margin-top: 0.8rem;
        }

        /* Zaman çizelgesinin sol tarafındaki dikey pembe çizgi */
        .timeline::before {
            content: '';
            position: absolute;
            left: 5px;
            top: 6px;
            bottom: 6px;
            width: 2px;
            background: var(--pink-mid);
        }

        .timeline li {
            position: relative;
            padding-bottom: 1.1rem;
            padding-left: 14px;
        }

        /* Her bir hareket kaydının solundaki yuvarlak pembe nokta işareti */
        .timeline li::before {
            content: '';
            position: absolute;
            left: -21px;
            top: 4px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--pink-main);
            border: 2px solid #ffffff;
        }

        .t-date {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--ink-muted);
        }

        .t-status {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--ink-black);
            margin-top: 2px;
        }

        /* Tüm Kargolar sekmesindeki durum filtreleme butonları ve arama kutusu üst çubuğu */
        .filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }

        .filter-btn-group {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: var(--surface-soft);
            border: 1px solid var(--border-pink);
            color: var(--ink-dark);
            padding: 0.45rem 0.9rem;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
        }

        .filter-btn.active {
            background: var(--ink-black);
            border-color: var(--ink-black);
            color: #ffffff;
        }

        /* Tablo içi canlı arama metin kutusu */
        .table-search {
            padding: 0.5rem 0.85rem;
            border: 1px solid var(--border-pink);
            border-radius: 10px;
            font-size: 0.86rem;
            outline: none;
            width: 230px;
            background: #ffffff;
            color: var(--ink-black);
        }

        /* Küçük ekranlarda tablonun taşmasını önleyip yatay kaydırma sağlayan kapsayıcı (overflow-x: auto) */
        .table-container {
            overflow-x: auto;
            border: 1px solid var(--pink-soft);
            border-radius: 16px;
        }

        /* Kargo listesi tablosu genel hücre ve başlık stilleri */
        .styled-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.88rem;
            text-align: left;
            white-space: nowrap;
        }

        .styled-table th,
        .styled-table td {
            padding: 0.95rem 1.15rem;
            border-bottom: 1px solid var(--pink-soft);
        }

        .styled-table th {
            background: var(--surface-soft);
            color: var(--ink-dark);
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        /* Tablo satırlarındaki işlem butonları (Detay, Durum Değiştir, Sil) */
        .table-btn {
            background: var(--pink-soft);
            color: var(--pink-deep);
            border: none;
            padding: 0.4rem 0.75rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
        }

        .table-btn.update {
            background: var(--ink-black);
            color: #ffffff;
            margin-left: 4px;
        }

        .table-btn.delete {
            background: #ffe4e6;
            color: #be123c;
            margin-left: 4px;
        }

        /* Yeni Kargo Oluştur formundaki alanları çok sütunlu ve duyarlı (responsive) dizen Grid yapısı */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
        }

        /* Sayfanın en altında yer alan telif hakkı / alt bilgi (Footer) alanı */
        .footer {
            background: var(--ink-black);
            color: #f4f4f5;
            padding: 1.5rem 2rem;
            text-align: center;
            font-size: 0.85rem;
            margin-top: auto;
        }

        /* Medya Sorgusu (Responsive Tasarım): 920px ve altı ekranlarda (tablet/mobil) çok sütunlu yapıları tek sütuna düşürür */
        @media (max-width: 920px) {
            .hero-split-grid,
            .support-section,
            .grid-2-col {
                grid-template-columns: 1fr;
            }
            .parachute-top {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    <!-- ÜST GEZİNME ÇUBUĞU (NAVBAR): Logo, açılır menüler, hızlı sorgu ve giriş butonunu içerir -->
    <nav class="navbar">
        <!-- Marka logosu; tıklandığında switchTab('home') ile anasayfa sekmesine yönlendirir -->
        <div class="logo-area" onclick="switchTab('home')">
            <div class="logo-badge"><i class="fa-solid fa-box-open"></i></div>
            <span>Zeoma<em>Express</em></span>
        </div>

        <!-- Sağ taraftaki navigasyon bağlantıları ve aksiyon butonları -->
        <div class="nav-links">
            <!-- Anasayfa sekme butonu -->
            <button class="nav-btn active" id="nav-home" onclick="switchTab('home')">
                <i class="fa-solid fa-house"></i> Anasayfa
            </button>

            <!-- Kargo Takip işlemleri için açılır menü (Dropdown 1) -->
            <div class="nav-dropdown" id="dd-kargo">
                <button class="nav-btn" onclick="toggleDropdown('dd-kargo')">
                    Kargo Takip <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu">
                    <button class="dropdown-item" onclick="openQuickQuery('ZMO-2026-101')">
                        <span>Gönderi Takibi Yap</span>
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <button class="dropdown-item" onclick="switchTab('list'); closeAllDropdowns();">
                        <span>Tüm Kargolar</span>
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </button>
                    <button class="dropdown-item" onclick="switchTab('create'); closeAllDropdowns();">
                        <span>Yeni Kargo Oluştur</span>
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            </div>

            <!-- Bilgi ve Destek alt başlıkları için açılır menü (Dropdown 2) -->
            <div class="nav-dropdown" id="dd-bilgi">
                <button class="nav-btn" onclick="toggleDropdown('dd-bilgi')">
                    Bilgi &amp; Destek <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu">
                    <button class="dropdown-item" onclick="switchTab('guide'); setGuideSubtab('gonderi-rehberi'); closeAllDropdowns();">
                        <span>Gönderi Rehberi</span>
                        <i class="fa-solid fa-book"></i>
                    </button>
                    <button class="dropdown-item" onclick="switchTab('guide'); setGuideSubtab('teslim-noktalari'); closeAllDropdowns();">
                        <span>Teslim Noktaları</span>
                        <i class="fa-solid fa-location-dot"></i>
                    </button>
                    <button class="dropdown-item" onclick="switchTab('guide'); setGuideSubtab('tazmin-kosullari'); closeAllDropdowns();">
                        <span>Tazmin Koşulları</span>
                        <i class="fa-solid fa-shield-halved"></i>
                    </button>
                    <button class="dropdown-item" onclick="switchTab('guide'); setGuideSubtab('fiyat-listesi'); closeAllDropdowns();">
                        <span>Fiyat Listesi</span>
                        <i class="fa-solid fa-tags"></i>
                    </button>
                </div>
            </div>

            <!-- Anasayfadaki takip numarası kutusuna doğrudan odaklanan hızlı sorgu butonu -->
            <button class="nav-search-btn" onclick="openQuickQuery()">
                <i class="fa-solid fa-barcode"></i> Hızlı Sorgu
            </button>

            <!-- Kullanıcı giriş ekranını açan buton (Giriş yapıldığında üzerinde kullanıcı adı yazar) -->
            <button class="nav-login-btn" id="nav-login" onclick="handleLoginNavClick()">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span id="nav-login-label">Giriş Yap</span>
            </button>
        </div>
    </nav>

    <!-- ÜST TANITIM ALANI (HERO BANNER): Başlık, canlı kargo istatistikleri ve alt SVG dalga ayırıcısı -->
    <header class="wave-banner">
        <!-- Arka plan görsel bulanıklığı ve pembe renk katmanı -->
        <div class="banner-blur-bg"></div>
        <div class="banner-pink-veil"></div>
        <div class="wave-banner-inner">
            <div>
                <h1>Zeoma <span>Express</span> Kargo Takip</h1>
                <p>Gönderilerinizi anlık izleyin, yeni kargo kaydı açın ve teslimat süreçlerini yönetin.</p>
            </div>
            <!-- JavaScript (updateStats) tarafından dinamik güncellenen özet kargo sayaçları -->
            <div class="hero-stats-row">
                <div class="hero-stat-box" onclick="switchTab('list')">
                    <small>Toplam Kargo</small>
                    <strong id="stat-total">4</strong>
                </div>
                <div class="hero-stat-box" onclick="switchTab('list')">
                    <small>Dağıtımda</small>
                    <strong id="stat-transit">2</strong>
                </div>
                <div class="hero-stat-box" onclick="switchTab('list')">
                    <small>Teslim Edildi</small>
                    <strong id="stat-delivered">1</strong>
                </div>
            </div>
        </div>
        <!-- Vektörel SVG kullanılarak oluşturulan yumuşak beyaz dalga geçişi -->
        <svg class="wave-divider" viewBox="0 0 1440 68" preserveAspectRatio="none">
            <path fill="#ffffff" d="M0,32 C360,72 1080,0 1440,40 L1440,68 L0,68 Z"></path>
        </svg>
    </header>

    <!-- ANA İÇERİK KAPSAYICISI: Sekme (tab) tabanlı tüm uygulama ekranlarını barındırır -->
    <main class="main-container">
        <!-- GİRİŞ SAYFASI -->
        <!-- Sistem Girişi sekmesi: Kullanıcı adı ve şifre doğrulaması yapılan form alanı -->
        <section id="tab-login" class="tab-content">
            <div class="login-shell">
                <h2><i class="fa-solid fa-right-to-bracket" style="color: var(--pink-deep);"></i> Sistem Girişi</h2>
                <p class="subtitle">Kargo yönetimi ve takip paneline erişmek için giriş yapın.</p>

                <!-- Demo hesap bilgilerini gösteren bilgilendirme kutusu -->
                <div class="login-demo-hint">
                    Örnek Giriş: Kullanıcı Adı <strong>zeoma</strong> · Şifre <strong>1234</strong>
                </div>

                <!-- Giriş Formu: Gönderildiğinde handleLoginSubmit(event) fonksiyonunu tetikler -->
                <form id="loginForm" onsubmit="handleLoginSubmit(event)">
                    <div class="form-group">
                        <label for="loginUsername">Kullanıcı Adı</label>
                        <input type="text" id="loginUsername" placeholder="zeoma" required>
                    </div>
                    <div class="form-group">
                        <label for="loginPassword">Şifre</label>
                        <input type="password" id="loginPassword" placeholder="••••" required>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%;">
                        <i class="fa-solid fa-lock-open"></i> Giriş Yap
                    </button>
                </form>

                <!-- Giriş başarılı/hatalı mesajlarının dinamik olarak basıldığı alan -->
                <div id="loginAlertBox"></div>

                <!-- Anasayfaya dönüş ve giriş yapılmışsa görünür olan Oturumu Kapat butonları -->
                <div style="margin-top: 1rem; display: flex; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap;">
                    <button class="table-btn" onclick="switchTab('home')">
                        <i class="fa-solid fa-arrow-left"></i> Anasayfaya Dön
                    </button>
                    <button class="table-btn update" id="logoutBtn" onclick="handleLogout()" style="display: none;">
                        <i class="fa-solid fa-right-from-bracket"></i> Oturumu Kapat
                    </button>
                </div>
            </div>
        </section>

        <!-- ANASAYFA -->
        <!-- Varsayılan olarak açık gelen (.active) ana vitrin, sorgulama, sonuç detayı ve destek merkezi sekmesi -->
        <section id="tab-home" class="tab-content active">
            <!-- Üst iki sütunlu vitrin yapısı -->
            <div class="hero-split-grid">
                <!-- Sol Kart: Sistem tanıtımı, hızlı yönlendirme butonları ve kullanıcı rolü önizleme çipleri -->
                <div class="parachute-showcase">
                    <div class="parachute-top">
                        <div>
                            <h2>Akıllı Rota ve Anlık Takip</h2>
                            <p>Kargo numaranızla dağıtım merkezini, tahmini varış süresini ve hareket geçmişini tek ekranda görün.</p>
                        </div>
                        <div class="card-soft-photo">
                            <img src="https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=600&q=75" alt="Zeoma Express Kargo">
                            <div class="card-soft-photo-caption">Zeoma Express</div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 0.65rem; flex-wrap: wrap; align-items: center;">
                        <button class="btn-pink-pill" onclick="switchTab('create')">
                            <i class="fa-solid fa-plus"></i> Yeni Kargo Oluştur
                        </button>
                        <button class="role-chip" onclick="switchTab('login')">
                            <i class="fa-solid fa-user-check"></i> Giriş Ekranı
                        </button>
                    </div>

                    <!-- data-role özniteliği (attribute) kullanılarak tıklanan role göre açıklama metnini değiştiren butonlar -->
                    <div class="role-strip">
                        <button class="role-chip active" data-role="musteri" onclick="selectRoleChip('musteri', this)">
                            <i class="fa-solid fa-user"></i> Alıcı / Müşteri
                        </button>
                        <button class="role-chip" data-role="kurye" onclick="selectRoleChip('kurye', this)">
                            <i class="fa-solid fa-truck"></i> Kurye Operasyonu
                        </button>
                        <button class="role-chip" data-role="yonetici" onclick="selectRoleChip('yonetici', this)">
                            <i class="fa-solid fa-user-shield"></i> Merkez Yönetimi
                        </button>
                    </div>
                    <!-- Seçili rolün yetki ve görünüm bilgisini gösteren dinamik kutu -->
                    <div class="role-note" id="roleNoteBox">
                        <strong>Alıcı Görünümü:</strong> Takip numaranızla gönderinizin hangi şubede olduğunu ve teslimat durumunu anında kontrol edebilirsiniz.
                    </div>
                </div>

                <!-- Sağ Kart: Kargo takip numarası sorgulama alanı ve hazır örnek kod butonları -->
                <div class="query-card-pink">
                    <h2>Gönderi Sorgula</h2>
                    <input type="text" id="homeTrackingInput" class="query-input-box" placeholder="Takip no girin (örn: ZMO-2026-101)">

                    <div class="status-verify-box">
                        <div class="status-verify-left">
                            <span class="status-check-circle"><i class="fa-solid fa-check"></i></span>
                            <span>Canlı Takip Sistemi Hazır</span>
                        </div>
                        <div class="status-badge-right">ZEOMA<br>EXPRESS</div>
                    </div>

                    <button class="btn-query-black" onclick="queryFromHome()">
                        <span>Gönderiyi Sorgula</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <!-- Tek tıkla inputu doldurup sorguyu çalıştıran örnek takip numaraları -->
                    <div class="quick-pills">
                        <span style="font-size: 0.76rem; font-weight: 800;">Hızlı Örnek:</span>
                        <button class="quick-pill" onclick="fillAndQuery('ZMO-2026-101')">ZMO-2026-101</button>
                        <button class="quick-pill" onclick="fillAndQuery('ZMO-2026-102')">ZMO-2026-102</button>
                        <button class="quick-pill" onclick="fillAndQuery('ZMO-2026-103')">ZMO-2026-103</button>
                    </div>
                    <!-- Boş veya bulunamayan takip numarası uyarılarının gösterildiği alan -->
                    <div id="homeQueryFeedback"></div>
                </div>
            </div>

            <!-- KARGO DETAY SONUÇ KARTI: Başlangıçta gizlidir (display: none), geçerli bir kargo sorgulandığında açılır -->
            <div class="card" id="detailResultCard" style="display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1rem;">
                    <h2><i class="fa-solid fa-location-crosshairs" style="color: var(--pink-deep);"></i> <span id="resTrackingNo"></span></h2>
                    <span class="badge" id="resStatusBadge"></span>
                </div>

                <!-- Görsel rota ilerleme çubuğu (4 aşamalı ikonlar JS ile üretilir) -->
                <div class="mini-map-container">
                    <div class="map-top-info">
                        <span>Rota İlerlemesi</span>
                        <strong id="resCurrentHub">-</strong>
                    </div>
                    <div class="map-visual-route" id="resRouteNodes"></div>
                </div>

                <!-- Barkod metni ve kargo ürün kategorisi rozeti -->
                <div class="barcode-box">
                    <div>
                        <small style="display: block; font-size: 0.72rem; font-weight: 800; color: var(--ink-muted);">BARKOD KODU</small>
                        <div class="barcode-lines" id="resBarcodeText"></div>
                    </div>
                    <span class="badge category" id="resCategoryBadge">-</span>
                </div>

                <!-- Gönderici ve Alıcı bilgilerini yan yana gösteren iki sütunlu panel -->
                <div class="grid-2-col">
                    <div class="box-panel">
                        <i class="fa-solid fa-user"></i>
                        <div>
                            <small>Gönderici</small>
                            <strong id="resSender">-</strong>
                        </div>
                    </div>
                    <div class="box-panel">
                        <i class="fa-solid fa-user-check"></i>
                        <div>
                            <small>Alıcı</small>
                            <strong id="resReceiver">-</strong>
                        </div>
                    </div>
                </div>

                <!-- Çıkış/varış şubesi, tahmini teslimat ve ağırlık bilgileri ızgarası -->
                <div class="info-section-title"><i class="fa-solid fa-circle-info"></i> Kargo Bilgileri</div>
                <div class="info-grid">
                    <div class="info-item"><small>Çıkış Şubesi</small><span id="resOrigin">-</span></div>
                    <div class="info-item"><small>Varış Şubesi</small><span id="resDestination">-</span></div>
                    <div class="info-item"><small>Tahmini Teslimat</small><span id="resEta">-</span></div>
                    <div class="info-item"><small>Ağırlık</small><span id="resWeight">-</span></div>
                </div>

                <!-- Kargonun tüm tarih/saat bazlı hareketlerinin listelendiği zaman çizelgesi -->
                <div class="info-section-title"><i class="fa-solid fa-clock-rotate-left"></i> Hareket Geçmişi</div>
                <ul class="timeline" id="resTimeline"></ul>
            </div>

            <!-- 7/24 DESTEK MERKEZİ BÖLÜMÜ: Rehber sekmesinin ilgili alt başlıklarına yönlendiren 4'lü kart yapısı -->
            <div class="support-section">
                <div class="support-bg-blur"></div>
                <div class="support-left">
                    <h2>7/24 Destek Merkezi</h2>
                    <p>Gönderi durumu, şube teslimatı, hasar bildirimi veya fiyatlandırma hakkında hızlı bilgi alın.</p>
                    <button class="btn-pink-pill" onclick="switchTab('guide'); setGuideSubtab('gonderi-rehberi');">
                        <i class="fa-solid fa-book-open"></i> Rehberi Aç
                    </button>
                </div>
                <div class="support-grid-4">
                    <div class="support-card-item" onclick="switchTab('guide'); setGuideSubtab('gonderi-rehberi');">
                        <i class="fa-solid fa-box"></i>
                        <h3>Gönderi Rehberi</h3>
                        <span>Paketleme ve takip adımları</span>
                    </div>
                    <div class="support-card-item" onclick="switchTab('guide'); setGuideSubtab('teslim-noktalari');">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <h3>Teslim Noktaları</h3>
                        <span>Şube ve aktarma merkezleri</span>
                    </div>
                    <div class="support-card-item" onclick="switchTab('guide'); setGuideSubtab('tazmin-kosullari');">
                        <i class="fa-solid fa-shield-heart"></i>
                        <h3>Tazmin Koşulları</h3>
                        <span>Gecikme ve hasar güvencesi</span>
                    </div>
                    <div class="support-card-item" onclick="switchTab('guide'); setGuideSubtab('fiyat-listesi');">
                        <i class="fa-solid fa-calculator"></i>
                        <h3>Fiyat Listesi</h3>
                        <span>Desi ve ağırlık tarifeleri</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- TÜM KARGOLAR -->
        <!-- Sistemdeki tüm kargoların listelendiği, filtrelendiği, durumunun güncellendiği ve silindiği yönetim tablosu sekmesi -->
        <section id="tab-list" class="tab-content">
            <div class="card">
                <h2><i class="fa-solid fa-boxes-stacked" style="color: var(--pink-deep);"></i> Tüm Kargolar</h2>
                <p class="subtitle">Kayıtlı gönderileri durumuna göre filtreleyebilir, durumunu güncelleyebilir veya silebilirsiniz.</p>

                <!-- Duruma göre filtreleme butonları ve anlık metin arama (oninput) çubuğu -->
                <div class="filter-bar">
                    <div class="filter-btn-group">
                        <button class="filter-btn active" onclick="setStatusFilter('all', this)">Tümü</button>
                        <button class="filter-btn" onclick="setStatusFilter('Hazırlanıyor', this)">Hazırlanıyor</button>
                        <button class="filter-btn" onclick="setStatusFilter('Dağıtımda', this)">Dağıtımda</button>
                        <button class="filter-btn" onclick="setStatusFilter('Teslim Edildi', this)">Teslim Edildi</button>
                    </div>
                    <input type="text" id="tableSearchInput" class="table-search" placeholder="Takip no veya kişi ara..." oninput="renderCargoTable()">
                </div>

                <!-- Kargoların dinamik olarak listelendiği HTML Tablo yapısı -->
                <div class="table-container">
                    <table class="styled-table">
                        <thead>
                            <tr>
                                <th>Takip No</th>
                                <th>Gönderici</th>
                                <th>Alıcı</th>
                                <th>Rota</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <!-- Tablo satırları JavaScript'teki renderCargoTable() fonksiyonu ile buraya eklenir -->
                        <tbody id="cargoTableBody"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- YENİ KARGO OLUŞTUR -->
        <!-- Sisteme yeni bir gönderi eklemek için kullanılan çok alanlı kayıt formu sekmesi -->
        <section id="tab-create" class="tab-content">
            <div class="card">
                <h2><i class="fa-solid fa-plus-circle" style="color: var(--pink-deep);"></i> Yeni Kargo Oluştur</h2>
                <p class="subtitle">Yeni bir gönderi kaydı ekleyip anında takip numarası üretin.</p>

                <!-- Yeni kargo kayıt formu: Gönderildiğinde handleCreateCargo(event) fonksiyonunu çalıştırır -->
                <form id="createCargoForm" onsubmit="handleCreateCargo(event)">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="newTrackingNo">Takip Numarası</label>
                            <input type="text" id="newTrackingNo" placeholder="ZMO-2026-105" required>
                        </div>
                        <div class="form-group">
                            <label for="newSender">Gönderici Adı</label>
                            <input type="text" id="newSender" placeholder="Örn: Zehra Omalar" required>
                        </div>
                        <div class="form-group">
                            <label for="newReceiver">Alıcı Adı</label>
                            <input type="text" id="newReceiver" placeholder="Örn: Ayşe Yılmaz" required>
                        </div>
                        <div class="form-group">
                            <label for="newOrigin">Çıkış Şubesi</label>
                            <input type="text" id="newOrigin" placeholder="Örn: Tokat Merkez" required>
                        </div>
                        <div class="form-group">
                            <label for="newDestination">Varış Şubesi</label>
                            <input type="text" id="newDestination" placeholder="Örn: Samsun Merkez" required>
                        </div>
                        <div class="form-group">
                            <label for="newCategory">Gönderi Türü</label>
                            <select id="newCategory">
                                <option value="Tekstil / Giyim">Tekstil / Giyim</option>
                                <option value="Kozmetik / Bakım">Kozmetik / Bakım</option>
                                <option value="Ev Tekstili">Ev Tekstili</option>
                                <option value="Standart Paket">Standart Paket</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="newWeight">Ağırlık</label>
                            <input type="text" id="newWeight" value="1.5 kg" required>
                        </div>
                        <div class="form-group">
                            <label for="newEta">Tahmini Teslimat</label>
                            <input type="text" id="newEta" value="2 İş Günü" required>
                        </div>
                    </div>
                    <div style="margin-top: 0.6rem;">
                        <button type="submit" class="btn-primary">
                            <i class="fa-solid fa-check"></i> Kargoyu Kaydet
                        </button>
                    </div>
                </form>
                <!-- Kayıt sonrası başarı veya mükerrer kayıt hata mesajının gösterildiği kutu -->
                <div id="createCargoAlert"></div>
            </div>
        </section>

        <!-- BİLGİ & DESTEK REHBERİ -->
        <!-- Alt sekmeler (subtabs) aracılığıyla rehber, şubeler, tazmin ve fiyat bilgilerini dinamik gösteren sekme -->
        <section id="tab-guide" class="tab-content">
            <div class="card">
                <h2><i class="fa-solid fa-circle-question" style="color: var(--pink-deep);"></i> Bilgi &amp; Destek Rehberi</h2>
                <p class="subtitle">Gönderi süreçleri, şube noktaları, tazmin şartları ve fiyatlandırma bilgileri.</p>

                <!-- data-subtab özniteliği ile hangi rehber içeriğinin seçildiğini tutan alt sekme butonları -->
                <div class="subtab-bar">
                    <button class="subtab-btn active" data-subtab="gonderi-rehberi" onclick="setGuideSubtab('gonderi-rehberi')">Gönderi Rehberi</button>
                    <button class="subtab-btn" data-subtab="teslim-noktalari" onclick="setGuideSubtab('teslim-noktalari')">Teslim Noktaları</button>
                    <button class="subtab-btn" data-subtab="tazmin-kosullari" onclick="setGuideSubtab('tazmin-kosullari')">Tazmin Koşulları</button>
                    <button class="subtab-btn" data-subtab="fiyat-listesi" onclick="setGuideSubtab('fiyat-listesi')">Fiyat Listesi</button>
                </div>

                <!-- Seçilen alt sekmenin HTML metninin JavaScript tarafından yerleştirildiği içerik alanı -->
                <div id="guideContentBox" class="info-box-card"></div>
            </div>
        </section>
    </main>

    <!-- ALT BİLGİ (FOOTER) -->
    <footer class="footer">
        Zeoma Express Kargo Takip Sistemi · Tüm hakları saklıdır.
    </footer>

    <!-- JAVASCRIPT UYGULAMA MANTIĞI BAŞLANGICI -->
    <script>
        // PHP + MySQL veritabanı işlemlerinin yürütüldüğü arka uç (backend) API adresi
        const API_URL = "api.php";
        let isBackendActive = false;

        // Statik demo ortamları (örn. Vercel) için yedek giriş bilgisi; yerel sunucuda MySQL users tablosu kullanılır
        const FALLBACK_LOGIN = { username: "zeoma", password: "1234" };

        // Statik demo ortamları (örn. Vercel) için yedek başlangıç verileri; yerel sunucuda MySQL shipments tablosu kullanılır
        const FALLBACK_SHIPMENTS = [
            {
                trackingNo: "ZMO-2026-101",
                sender: "Zeoma Butik Depo",
                receiver: "Zehra Omalar",
                origin: "Tokat Şube",
                destination: "Samsun Şube",
                currentHub: "Samsun Aktarma Merkezi",
                status: "Dağıtımda",
                category: "Tekstil / Giyim",
                weight: "1.2 kg",
                eta: "Bugün 17:00",
                stepIndex: 2,
                history: [
                    { date: "06.12.2026 09:15", text: "Gönderi çıkış şubesinde kabul edildi." },
                    { date: "06.12.2026 14:40", text: "Bölge aktarma merkezine ulaştı." },
                    { date: "06.12.2026 18:20", text: "Teslimat kuryesine zimmetlendi." }
                ]
            },
            {
                trackingNo: "ZMO-2026-102",
                sender: "Zeoma Kozmetik",
                receiver: "Elif Demir",
                origin: "İstanbul Merkez",
                destination: "Ankara Çankaya",
                currentHub: "Ankara Teslim Şubesi",
                status: "Dağıtımda",
                category: "Kozmetik / Bakım",
                weight: "0.8 kg",
                eta: "Yarın 14:30",
                stepIndex: 2,
                history: [
                    { date: "05.12.2026 11:00", text: "Sipariş paketlendi ve barkodlandı." },
                    { date: "06.12.2026 08:50", text: "Varış il merkezine sevk edildi." }
                ]
            },
            {
                trackingNo: "ZMO-2026-103",
                sender: "Zeoma Ev Tekstil",
                receiver: "Merve Kaya",
                origin: "Bursa Şube",
                destination: "İzmir Konak",
                currentHub: "İzmir Konak (Teslim Edildi)",
                status: "Teslim Edildi",
                category: "Ev Tekstili",
                weight: "2.4 kg",
                eta: "Teslim Edildi",
                stepIndex: 3,
                history: [
                    { date: "03.12.2026 10:20", text: "Gönderi yola çıktı." },
                    { date: "04.12.2026 16:05", text: "Alıcıya eksiksiz teslim edildi." }
                ]
            },
            {
                trackingNo: "ZMO-2026-104",
                sender: "Zeoma Lojistik",
                receiver: "Caner Öz",
                origin: "Tokat Merkez",
                destination: "Trabzon Ortahisar",
                currentHub: "Tokat Merkez Hazırlık",
                status: "Hazırlanıyor",
                category: "Standart Paket",
                weight: "1.6 kg",
                eta: "2 İş Günü",
                stepIndex: 1,
                history: [
                    { date: "06.12.2026 20:00", text: "Kargo kaydı oluşturuldu, çıkışa hazırlanıyor." }
                ]
            }
        ];

        // Uygulamanın anlık oturum durumunu ve tablo durum filtresini tutan global durum (state) değişkenleri
        let isLoggedInUser = false;
        let currentLoggedUser = "";
        let currentStatusFilter = "all";

        // Kargo kayıtlarını tutan nesne dizisi (Array of Objects); veriler MySQL veritabanından (api.php) dinamik olarak çekilir
        let shipments = [];

        // Bilgi & Destek Rehberi alt sekmelerinde gösterilecek HTML şablon metinlerini (Template Literals) tutan sözlük nesnesi
        const guideTexts = {
            "gonderi-rehberi": `
                <h3 style="margin-bottom: 0.5rem;">Gönderi Rehberi</h3>
                <p>Takip numaranızı girerek gönderinizin anlık konumunu görebilir, <strong>Yeni Kargo Oluştur</strong> sekmesinden yeni kayıt açabilir ve <strong>Tüm Kargolar</strong> ekranından durum güncelleyebilirsiniz.</p>
                <div class="formula-banner">Adımlar: Takip No Gir → Rota ve Durumu Gör → Gerekirse Durum Güncelle</div>
            `,
            "teslim-noktalari": `
                <h3 style="margin-bottom: 0.5rem;">Teslim Noktaları</h3>
                <p>Başlıca şube ve aktarma noktalarımız: <strong>Tokat Merkez</strong>, <strong>Samsun Bölge</strong>, <strong>İstanbul Avrupa/Anadolu</strong>, <strong>Ankara Çankaya</strong> ve <strong>İzmir Konak</strong>.</p>
            `,
            "tazmin-kosullari": `
                <h3 style="margin-bottom: 0.5rem;">Tazmin Koşulları</h3>
                <p>Taşıma sırasında meydana gelen hasar veya kayıp durumlarında teslim anında tutanak tutulmasıyla inceleme başlatılır.</p>
                <div class="validity-note">İnceleme talepleri teslimat tarihinden itibaren 7 iş günü içinde alınır.</div>
            `,
            "fiyat-listesi": `
                <h3 style="margin-bottom: 0.5rem;">Fiyat Listesi</h3>
                <p>Ücretlendirme gönderi ağırlığı (kg) ve paket hacmine göre belirlenir.</p>
                <div class="formula-banner">0 - 2 kg: 79 TL · 2 - 5 kg: 119 TL · 5 kg üzeri: +18 TL / kg</div>
            `
        };

        // MySQL veritabanından tüm kargoları ve hareket geçmişlerini çeken fonksiyon
        async function loadShipmentsFromDB() {
            try {
                const res = await fetch(`${API_URL}?action=list`, { cache: "no-store" });
                const contentType = res.headers.get("content-type") || "";
                if (!contentType.includes("application/json")) {
                    throw new Error("STATIC_ENV");
                }
                const data = await res.json();
                if (!res.ok || !data.success) {
                    isBackendActive = true;
                    throw new Error(data.message || "Veritabanı bağlantısı kurulamadı.");
                }
                isBackendActive = true;
                shipments = Array.isArray(data.shipments) ? data.shipments : [];
                renderCargoTable();
                updateStats();
                return true;
            } catch (err) {
                if (window.location.protocol !== "file:" && err.message === "STATIC_ENV" && !isBackendActive) {
                    // Vercel gibi PHP bulunmayan statik demo ortamında yedek verilerle çalışmaya devam et
                    if (shipments.length === 0) {
                        shipments = JSON.parse(JSON.stringify(FALLBACK_SHIPMENTS));
                    }
                    renderCargoTable();
                    updateStats();
                    return true;
                }
                const feedback = document.getElementById("homeQueryFeedback");
                if (feedback && window.location.protocol === "file:") {
                    feedback.innerHTML = `<div class="alert error">Veritabanı bağlantısı için projeyi klasördeki <strong>baslat.bat</strong> dosyasıyla veya XAMPP/WAMP (localhost) üzerinden açın.</div>`;
                } else if (feedback) {
                    feedback.innerHTML = `<div class="alert error">${err.message}</div>`;
                }
                return false;
            }
        }

        // Aktif PHP oturumu varsa kullanıcı adını üst menüye yansıtan fonksiyon
        async function checkSessionFromDB() {
            try {
                const res = await fetch(`${API_URL}?action=session`, { cache: "no-store" });
                const data = await res.json();
                if (res.ok && data.success && data.loggedIn) {
                    isLoggedInUser = true;
                    currentLoggedUser = data.username;
                    document.getElementById("nav-login-label").textContent = data.username;
                    document.getElementById("logoutBtn").style.display = "inline-flex";
                }
            } catch (_) {
                // Sunucu çevrimdışıysa sessizce geç
            }
        }

        // Sayfa yenilenmeden sekmeler arası geçişi yöneten fonksiyon (SPA - Single Page Application mantığı)
        function switchTab(tabName) {
            // Tüm sekme bölümlerinden 'active' sınıfını kaldırarak gizler
            document.querySelectorAll(".tab-content").forEach(sec => sec.classList.remove("active"));
            // Seçilen hedef sekmeyi ID ile bulup 'active' sınıfı ekleyerek görünür yapar
            const target = document.getElementById("tab-" + tabName);
            if (target) target.classList.add("active");

            // Üst menü butonlarındaki aktiflik vurgusunu temizleyip ilgili butona ekler
            document.querySelectorAll(".nav-btn").forEach(btn => btn.classList.remove("active"));
            document.getElementById("nav-login").classList.remove("active");

            if (tabName === "home") {
                document.getElementById("nav-home").classList.add("active");
            } else if (tabName === "login") {
                document.getElementById("nav-login").classList.add("active");
            }

            // Eğer 'Tüm Kargolar' sekmesine geçildiyse veritabanından güncel verileri çekip tabloyu çizer
            if (tabName === "list") {
                renderCargoTable();
                loadShipmentsFromDB();
            }
            // Üst banner'daki kargo sayılarını günceller
            updateStats();
        }

        // Üst menüdeki Giriş Yap butonuna tıklandığında giriş sekmesini açan yardımcı fonksiyon
        function handleLoginNavClick() {
            switchTab("login");
        }

        // Giriş formu gönderildiğinde MySQL users tablosu üzerinden doğrulama yapan fonksiyon
        async function handleLoginSubmit(event) {
            // Formun sayfayı yenilemesini engeller
            event.preventDefault();
            // Kullanıcı adı ve şifre alanlarındaki değerlerin başındaki/sonundaki boşlukları temizleyerek (.trim) alır
            const userVal = document.getElementById("loginUsername").value.trim();
            const passVal = document.getElementById("loginPassword").value.trim();
            const alertBox = document.getElementById("loginAlertBox");

            if (!isBackendActive && window.location.protocol !== "file:") {
                if (userVal === FALLBACK_LOGIN.username && passVal === FALLBACK_LOGIN.password) {
                    isLoggedInUser = true;
                    currentLoggedUser = userVal;
                    document.getElementById("nav-login-label").textContent = userVal;
                    document.getElementById("logoutBtn").style.display = "inline-flex";
                    alertBox.innerHTML = `<div class="alert success">Giriş başarılı! Kargo paneline yönlendiriliyorsunuz...</div>`;
                    setTimeout(() => { alertBox.innerHTML = ""; switchTab("list"); }, 600);
                } else {
                    alertBox.innerHTML = `<div class="alert error">Kullanıcı adı veya şifre hatalı. (Örnek: zeoma / 1234)</div>`;
                }
                return;
            }

            try {
                // Girilen bilgileri api.php üzerinden MySQL users tablosu ile doğrular
                const res = await fetch(`${API_URL}?action=login`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ username: userVal, password: passVal })
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    isLoggedInUser = true;
                    currentLoggedUser = data.username;
                    // Üst menüdeki 'Giriş Yap' yazısını kullanıcı adıyla değiştirir ve Çıkış butonunu görünür yapar
                    document.getElementById("nav-login-label").textContent = data.username;
                    document.getElementById("logoutBtn").style.display = "inline-flex";
                    alertBox.innerHTML = `<div class="alert success">Giriş başarılı! Kargo paneline yönlendiriliyorsunuz...</div>`;
                    // 600 milisaniye bekledikten sonra kullanıcıyı otomatik olarak Tüm Kargolar listesine yönlendirir
                    setTimeout(() => {
                        alertBox.innerHTML = "";
                        switchTab("list");
                    }, 600);
                } else {
                    // Bilgiler yanlışsa hata mesajı gösterir
                    alertBox.innerHTML = `<div class="alert error">${data.message || "Kullanıcı adı veya şifre hatalı. (Örnek: zeoma / 1234)"}</div>`;
                }
            } catch (err) {
                alertBox.innerHTML = `<div class="alert error">Sunucuya bağlanılamadı. Lütfen MySQL ve PHP sunucusunun açık olduğundan emin olun.</div>`;
            }
        }

        // Kullanıcı oturumunu sonlandıran ve giriş ekranını sıfırlayan fonksiyon
        async function handleLogout() {
            try {
                await fetch(`${API_URL}?action=logout`, { method: "POST" });
            } catch (_) {
                // Oturum kapatma isteği başarısız olsa bile arayüzü sıfırla
            }
            isLoggedInUser = false;
            currentLoggedUser = "";
            document.getElementById("nav-login-label").textContent = "Giriş Yap";
            document.getElementById("logoutBtn").style.display = "none";
            document.getElementById("loginUsername").value = "";
            document.getElementById("loginPassword").value = "";
            document.getElementById("loginAlertBox").innerHTML = `<div class="alert success">Oturum kapatıldı.</div>`;
        }

        // Üst menüdeki açılır menüleri (dropdown) tıklamayla açıp kapatan fonksiyon
        function toggleDropdown(id) {
            const el = document.getElementById(id);
            const wasOpen = el.classList.contains("open");
            // Önce açık olan tüm menüleri kapatır, tıklanan menü kapalıysa açar
            closeAllDropdowns();
            if (!wasOpen) el.classList.add("open");
        }

        // Tüm açılır menülerden 'open' sınıfını kaldırarak hepsini kapatan fonksiyon
        function closeAllDropdowns() {
            document.querySelectorAll(".nav-dropdown").forEach(dd => dd.classList.remove("open"));
        }

        // Sayfanın herhangi bir boş yerine tıklandığında (.nav-dropdown dışına) açık menüleri otomatik kapatma dinleyicisi
        document.addEventListener("click", (e) => {
            if (!e.target.closest(".nav-dropdown")) {
                closeAllDropdowns();
            }
        });

        // Anasayfadaki Müşteri / Kurye / Yönetici rol çiplerinden birine tıklandığında aktif rolü ve açıklama kutusunu güncelleyen fonksiyon
        function selectRoleChip(role, el) {
            document.querySelectorAll(".role-chip").forEach(c => {
                if (c.dataset.role) c.classList.remove("active");
            });
            el.classList.add("active");

            // Her rol için gösterilecek bilgilendirme metinleri
            const notes = {
                musteri: "<strong>Alıcı Görünümü:</strong> Takip numaranızla gönderinizin hangi şubede olduğunu ve teslimat durumunu anında kontrol edebilirsiniz.",
                kurye: "<strong>Kurye Görünümü:</strong> Dağıtıma çıkan gönderilerin durumunu hızlıca <em>Dağıtımda</em> veya <em>Teslim Edildi</em> olarak güncelleyebilirsiniz.",
                yonetici: "<strong>Yönetici Görünümü:</strong> Yeni kargo kaydı açabilir, tüm gönderileri filtreleyebilir ve kayıt silebilirsiniz."
            };
            document.getElementById("roleNoteBox").innerHTML = notes[role] || notes.musteri;
        }

        // Hızlı örnek butonlarına tıklandığında takip kodunu input'a yazıp anında sorgulama başlatan fonksiyon
        function fillAndQuery(code) {
            document.getElementById("homeTrackingInput").value = code;
            queryFromHome();
        }

        // Üst menüden veya tablodaki 'Detay' butonundan hızlı sorgu çağrıldığında anasayfaya geçip sorgulayan veya input'a odaklanan fonksiyon
        function openQuickQuery(sampleCode) {
            closeAllDropdowns();
            switchTab("home");
            const input = document.getElementById("homeTrackingInput");
            if (sampleCode) {
                input.value = sampleCode;
                queryFromHome();
            } else {
                input.focus();
            }
        }

        // Anasayfadaki takip numarası kutusundan kargo araması yapan ve sonuç detay kartını dolduran ana sorgu fonksiyonu
        async function queryFromHome() {
            // Girilen kodu büyük harfe çevirerek büyük/küçük harf duyarlılığını ortadan kaldırır
            const raw = document.getElementById("homeTrackingInput").value.trim().toUpperCase();
            const feedback = document.getElementById("homeQueryFeedback");
            const card = document.getElementById("detailResultCard");

            // Input boşsa uyarı mesajı basar ve işlemi durdurur
            if (!raw) {
                feedback.innerHTML = `<div class="alert error">Lütfen bir takip numarası girin.</div>`;
                return;
            }

            // Sorgu öncesi veritabanından en güncel kargo kayıtlarını çeker
            const loaded = await loadShipmentsFromDB();
            if (!loaded) {
                return;
            }

            // ES6 .find() metodu ile shipments dizisinde eşleşen takip numaralı kargoyu arar
            const found = shipments.find(s => s.trackingNo.toUpperCase() === raw);
            // Eşleşen kayıt yoksa hata uyarısı verir ve detay kartını gizler
            if (!found) {
                feedback.innerHTML = `<div class="alert error">"${raw}" numaralı kargo bulunamadı.</div>`;
                card.style.display = "none";
                return;
            }

            // Kargo bulunduysa uyarıyı temizler, sonuç kartını görünür yapar ve DOM elemanlarına kargo bilgilerini yazar
            feedback.innerHTML = "";
            card.style.display = "block";
            document.getElementById("resTrackingNo").textContent = found.trackingNo;
            document.getElementById("resBarcodeText").textContent = `*${found.trackingNo}*`;
            document.getElementById("resCategoryBadge").textContent = found.category;
            document.getElementById("resSender").textContent = found.sender;
            document.getElementById("resReceiver").textContent = found.receiver;
            document.getElementById("resOrigin").textContent = found.origin;
            document.getElementById("resDestination").textContent = found.destination;
            document.getElementById("resCurrentHub").textContent = found.currentHub;
            document.getElementById("resEta").textContent = found.eta;
            document.getElementById("resWeight").textContent = found.weight;

            // Kargonun durumuna göre (Teslim Edildi / Dağıtımda / Hazırlanıyor) rozet rengini (success / info / warning) belirler
            const badge = document.getElementById("resStatusBadge");
            badge.textContent = found.status;
            badge.className = "badge " + (found.status === "Teslim Edildi" ? "success" : found.status === "Dağıtımda" ? "info" : "warning");

            // Mini harita üzerindeki 4 rota aşaması ikonunu kargonun stepIndex değerine göre (geçilmiş veya aktif durak) dinamik oluşturur
            const icons = ["fa-box", "fa-warehouse", "fa-truck-fast", "fa-house-circle-check"];
            const routeContainer = document.getElementById("resRouteNodes");
            routeContainer.innerHTML = icons.map((ic, idx) => {
                let cls = "map-node";
                if (idx < found.stepIndex) cls += " passed";
                if (idx === found.stepIndex) cls += " current-pin";
                return `<div class="${cls}"><i class="fa-solid ${ic}"></i></div>`;
            }).join("");

            // Kargonun hareket geçmişi (history) dizisini .map() ile HTML liste elemanlarına (<li>) dönüştürüp zaman çizelgesine basar
            const tl = document.getElementById("resTimeline");
            tl.innerHTML = found.history.map(h => `
                <li>
                    <div class="t-date">${h.date}</div>
                    <div class="t-status">${h.text}</div>
                </li>
            `).join("");

            // Sorgu tamamlandığında ekranı yumuşak bir kaydırma (smooth scroll) ile sonuç kartına odaklar
            card.scrollIntoView({ behavior: "smooth", block: "nearest" });
        }

        // Tüm Kargolar sekmesinde seçilen durum filtresini (Tümü, Hazırlanıyor, Dağıtımda, Teslim Edildi) aktif yapıp tabloyu yenileyen fonksiyon
        function setStatusFilter(status, btn) {
            currentStatusFilter = status;
            document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
            btn.classList.add("active");
            renderCargoTable();
        }

        // Kargo listesini hem seçili durum filtresine hem de arama kutusuna yazılan metne göre süzüp tabloya çizen fonksiyon
        function renderCargoTable() {
            const q = (document.getElementById("tableSearchInput").value || "").trim().toLowerCase();
            const tbody = document.getElementById("cargoTableBody");

            // ES6 .filter() metodu ile durum ve metin araması kriterlerine uyan kargoları süzer
            const filtered = shipments.filter(item => {
                const matchStatus = currentStatusFilter === "all" || item.status === currentStatusFilter;
                const matchText =
                    item.trackingNo.toLowerCase().includes(q) ||
                    item.sender.toLowerCase().includes(q) ||
                    item.receiver.toLowerCase().includes(q) ||
                    item.origin.toLowerCase().includes(q) ||
                    item.destination.toLowerCase().includes(q);
                return matchStatus && matchText;
            });

            // Filtreleme sonucu hiç kayıt bulunamazsa tabloya bilgilendirme satırı yazar
            if (filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding: 1.4rem;">Gösterilecek kargo kaydı bulunamadı.</td></tr>`;
                return;
            }

            // Bulunan her kargo nesnesi için HTML tablo satırı (<tr>) ve Detay / Durum Değiştir / Sil butonlarını üretir
            tbody.innerHTML = filtered.map(item => {
                const badgeCls = item.status === "Teslim Edildi" ? "success" : item.status === "Dağıtımda" ? "info" : "warning";
                return `
                    <tr>
                        <td><strong>${item.trackingNo}</strong></td>
                        <td>${item.sender}</td>
                        <td>${item.receiver}</td>
                        <td>${item.origin} → ${item.destination}</td>
                        <td><span class="badge ${badgeCls}">${item.status}</span></td>
                        <td>
                            <button class="table-btn" onclick="openQuickQuery('${item.trackingNo}')">Detay</button>
                            <button class="table-btn update" onclick="cycleShipmentStatus('${item.trackingNo}')">Durum Değiştir</button>
                            <button class="table-btn delete" onclick="deleteShipment('${item.trackingNo}')">Sil</button>
                        </td>
                    </tr>
                `;
            }).join("");
        }

        // Tablodaki 'Durum Değiştir' butonuna basıldığında MySQL üzerinde kargonun durumunu bir sonraki aşamaya geçiren fonksiyon
        async function cycleShipmentStatus(trackingNo) {
            if (!isBackendActive && window.location.protocol !== "file:") {
                const order = ["Hazırlanıyor", "Dağıtımda", "Teslim Edildi"];
                const item = shipments.find(s => s.trackingNo === trackingNo);
                if (!item) return;
                const nextIdx = (order.indexOf(item.status) + 1) % order.length;
                item.status = order[nextIdx];
                item.stepIndex = nextIdx + 1;
                item.currentHub = item.status === "Teslim Edildi" ? item.destination + " (Teslim Edildi)" : item.status === "Dağıtımda" ? item.destination + " Dağıtım Hattı" : item.origin + " Hazırlık";
                if (item.status === "Teslim Edildi") item.eta = "Teslim Edildi";
                item.history.unshift({ date: new Date().toLocaleString("tr-TR"), text: `Durum "${item.status}" olarak güncellendi.` });
                renderCargoTable();
                updateStats();
                return;
            }
            try {
                const res = await fetch(`${API_URL}?action=update_status`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ trackingNo })
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    shipments = Array.isArray(data.shipments) ? data.shipments : [];
                    // Tabloyu ve üst istatistik sayaçlarını yeniler
                    renderCargoTable();
                    updateStats();
                }
            } catch (_) {
                // Ağ hatası durumunda tabloyu mevcut haliyle koru
            }
        }

        // Tablodaki 'Sil' butonuna tıklandığında ilgili kargoyu MySQL veritabanından silen fonksiyon
        async function deleteShipment(trackingNo) {
            if (!isBackendActive && window.location.protocol !== "file:") {
                shipments = shipments.filter(s => s.trackingNo !== trackingNo);
                renderCargoTable();
                updateStats();
                return;
            }
            try {
                const res = await fetch(`${API_URL}?action=delete`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ trackingNo })
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    shipments = Array.isArray(data.shipments) ? data.shipments : [];
                    if (document.getElementById("resTrackingNo").textContent === trackingNo) {
                        document.getElementById("detailResultCard").style.display = "none";
                    }
                    renderCargoTable();
                    updateStats();
                }
            } catch (_) {
                // Ağ hatası durumunda tabloyu mevcut haliyle koru
            }
        }

        // Yeni Kargo Oluştur formundan gelen verilerle MySQL veritabanına yeni gönderi ekleyen fonksiyon
        async function handleCreateCargo(e) {
            // Sayfa yenilenmesini durdurur
            e.preventDefault();
            const tNo = document.getElementById("newTrackingNo").value.trim().toUpperCase();
            const alertBox = document.getElementById("createCargoAlert");

            const payload = {
                trackingNo: tNo,
                sender: document.getElementById("newSender").value.trim(),
                receiver: document.getElementById("newReceiver").value.trim(),
                origin: document.getElementById("newOrigin").value.trim(),
                destination: document.getElementById("newDestination").value.trim(),
                category: document.getElementById("newCategory").value,
                weight: document.getElementById("newWeight").value.trim(),
                eta: document.getElementById("newEta").value.trim()
            };

            if (!isBackendActive && window.location.protocol !== "file:") {
                if (shipments.some(s => s.trackingNo.toUpperCase() === tNo)) {
                    alertBox.innerHTML = `<div class="alert error">"${tNo}" takip numarası zaten kayıtlı.</div>`;
                    return;
                }
                shipments.unshift({ ...payload, currentHub: payload.origin + " Hazırlık", status: "Hazırlanıyor", stepIndex: 1, history: [{ date: new Date().toLocaleString("tr-TR"), text: "Yeni kargo kaydı oluşturuldu." }] });
                document.getElementById("createCargoForm").reset();
                alertBox.innerHTML = `<div class="alert success">"${tNo}" takip numaralı kargo başarıyla eklendi.</div>`;
                renderCargoTable();
                updateStats();
                return;
            }

            try {
                const res = await fetch(`${API_URL}?action=create`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();

                if (!res.ok || !data.success) {
                    alertBox.innerHTML = `<div class="alert error">${data.message || "Kargo kaydedilirken bir hata oluştu."}</div>`;
                    return;
                }

                // Güncel kargo listesini uygular, formu sıfırlar (.reset), onay mesajı gösterir ve sayaçları günceller
                shipments = Array.isArray(data.shipments) ? data.shipments : [];
                document.getElementById("createCargoForm").reset();
                alertBox.innerHTML = `<div class="alert success">"${tNo}" takip numaralı kargo başarıyla eklendi.</div>`;
                renderCargoTable();
                updateStats();
            } catch (err) {
                alertBox.innerHTML = `<div class="alert error">Sunucuya bağlanılamadı. Lütfen MySQL ve PHP sunucusunun açık olduğundan emin olun.</div>`;
            }
        }

        // Bilgi & Destek Rehberi içindeki alt sekmeler arasında geçiş yapan ve ilgili içeriği ekrana basan fonksiyon
        function setGuideSubtab(key) {
            document.querySelectorAll(".subtab-btn").forEach(btn => {
                btn.classList.toggle("active", btn.dataset.subtab === key);
            });
            document.getElementById("guideContentBox").innerHTML = guideTexts[key] || guideTexts["gonderi-rehberi"];
        }

        // Üst banner'da yer alan Toplam Kargo, Dağıtımda ve Teslim Edildi sayaçlarını dinamik hesaplayıp güncelleyen fonksiyon
        function updateStats() {
            document.getElementById("stat-total").textContent = shipments.length;
            document.getElementById("stat-transit").textContent = shipments.filter(s => s.status === "Dağıtımda").length;
            document.getElementById("stat-delivered").textContent = shipments.filter(s => s.status === "Teslim Edildi").length;
        }

        // Sayfa ilk yüklendiğinde varsayılan rehber sekmesini, oturum bilgisini ve veritabanındaki kargoları hazırlayan başlangıç çağrıları
        setGuideSubtab("gonderi-rehberi");
        checkSessionFromDB();
        loadShipmentsFromDB();
    </script>
</body>
</html>
