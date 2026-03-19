========================================
 MCsite.net — Minecraft Sunucu Sitesi
 Kurulum ve Yapilandirma Kilavuzu
========================================

VARSAYILAN GIRIS BİLGİLERİ
---------------------------
Admin Kullanici Adi : admin
Admin Sifresi       : kozdere2024
(ilk giriste mutlaka degistirin!)

KLASOR YAPISI
-------------
mc/
├── index.php              Ana sayfa
├── login.php              Uye girisi
├── kayit.php              Uye kaydı
├── logout.php             Cikis
├── profil.php             Kullanici profili
├── magaza.php             Urun magazasi
├── oyuncular.php          Oyuncu siralama
├── dunyalar.php           Dunya listesi
├── galeri.php             Fotograf galerisi
├── iletisim.php           Iletisim formu
├── admin/
│   ├── login.php          Admin girisi
│   ├── index.php          Admin dashboard
│   ├── kullanicilar.php   Kullanici yonetimi
│   ├── urunler.php        Urun yonetimi
│   ├── siparisler.php     Siparis yonetimi
│   ├── icerik.php         Haber & galeri
│   ├── ayarlar.php        Site ayarlari
│   ├── ajax.php           AJAX islemleri
│   └── sidebar.php        Ortak kenar cubugu
├── includes/
│   ├── config.php         DB + fonksiyonlar
│   ├── header.php         Ortak ustbilgi
│   └── footer.php         Ortak altbilgi
├── assets/
│   ├── css/style.css      Ana stil dosyasi
│   ├── js/script.js       JavaScript
│   └── uploads/           Yuklenen dosyalar
└── sql/
    └── database.sql       Veritabani semasi

GEREKSINIMLER
-------------
- PHP 8.1 veya uzeri
- MySQL 5.7+ veya MariaDB 10.3+
- Apache/Nginx web sunucusu
- mod_rewrite (Apache icin)

ADIM ADIM KURULUM
-----------------
1. DOSYALARI YUKLE
   Tum dosyalari web sunucunuzun kök dizinine (public_html, htdocs vb.) yukleyin.
   Ornek: /public_html/mc/ veya dogrudan /public_html/

2. VERITABANI OLUSTUR
   - cPanel > phpMyAdmin'e gidin
   - Yeni veritabani olusturun: "mcsite"
   - sql/database.sql dosyasını import edin

3. VERITABANI BAGLANTISI
   includes/config.php dosyasini acin ve su satirlari guncelleyin:
   
   define('DB_HOST', 'localhost');     // Genellikle localhost
   define('DB_NAME', 'mcsite');        // Veritabanı adiniz
   define('DB_USER', 'root');          // MySQL kullanici adiniz
   define('DB_PASS', '');              // MySQL sifreniz
   define('SITE_URL', 'https://sizinsite.com');  // Site URL

4. YETKILERI AYARLA
   assets/uploads/ klasorune yazma izni verin:
   chmod 755 assets/uploads/
   chmod 755 assets/uploads/galeri/
   chmod 755 assets/uploads/profil/

5. ADMIN PANELINE GIRIS
   Tarayicinizda aciniz: sizinsite.com/admin/login.php
   Kullanici adi: admin
   Sifre        : kozdere2024
   
   ** ILK GIRISTE SIFREYI DEGISTIRIN! **
   Admin > Ayarlar > Sifre Degistir

6. SITE AYARLARINI YAPIN
   Admin paneli > Ayarlar bolumunden:
   - Site adini degistirin
   - Sunucu IP adresini girin
   - Discord linkini ekleyin

OZELLIKLER
----------
KULLANICI SISTEMI:
✓ Kayit / Giris / Cikis
✓ Beni Hatirla ozelligi  
✓ Sifre hashleme (BCrypt)
✓ Kullanici profili
✓ Minecraft skin gosterimi (Crafatar API)
✓ Oyun istatistikleri

MAGAZA:
✓ Urun listeleme ve filtreleme
✓ Kategorilere gore filtreleme
✓ Session tabanli sepet (localStorage)
✓ Siparis olusturma

ADMIN PANELI:
✓ Dashboard (istatistikler)
✓ Kullanici yonetimi (CRUD, rank atama, ban)
✓ Urun yonetimi (CRUD, kategoriler)
✓ Siparis yonetimi (durum guncelleme)
✓ Icerik yonetimi (haberler, galeri)
✓ Site + sunucu ayarlari
✓ Admin sifre degistirme

GUVENLIK:
✓ CSRF koruması (tum formlar)
✓ XSS koruması (htmlspecialchars)
✓ SQL injection koruması (PDO prepared statements)
✓ Oturum guvenliği (session regenerate)
✓ Rol tabanli erisim kontrolu
✓ Giris denemesi sinirlamasi

TASARIM:
✓ Minecraft temalı pixel font (Press Start 2P)
✓ Karanlik mod (dark mode)
✓ Noise/grain efekti
✓ Animasyonlu hero bloklari
✓ Minecraft skin entegrasyonu (Crafatar)
✓ Mobil uyumlu (responsive)
✓ Counter animasyonlari

KULLANICI ROLLERI
-----------------
admin     : Tum yetkiler
moderator : Kullanici, icerik, siparis yonetimi (urun ekleyemez)
uye       : Profil, satin alma
misafir   : Sadece görüntüleme

NOTLAR
------
- Crafatar API internete erisim gerektiriyor (Minecraft skin gosterimi)
- Gercek odeme sistemi entegrasyonu icin Iyzico veya PayTR API'si entegre edilmeli
- Uretim ortaminda config.php'de hata gosterimini kapatin:
  error_reporting(0);
  ini_set('display_errors', 0);

DESTEK
------
Sorun yasarsaniz config.php'deki DB bilgilerini kontrol edin.
Hata mesajini gordugunuzde ilgili satirlara bakin.

========================================
