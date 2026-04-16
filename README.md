# BiPencere Clone - Online Pencere Fiyat Hesaplama Sistemi

Bu proje, bipencere.com web sitesinin işlevselliğini ve tasarımını taklit eden bir PVC pencere fiyat hesaplama ve e-ticaret platformudur.

## Özellikler
- **Dinamik Fiyat Hesaplayıcı**: Genişlik, yükseklik ve seçilen opsiyonlara (cam, renk, kol vb.) göre anlık fiyat hesaplama.
- **Yönetici Paneli**: Kategoriler, ürünler ve fiyatlandırma kurallarını yönetme.
- **Sipariş Sistemi**: Kullanıcıların hesapladıkları ürünleri sepete ekleyip sipariş oluşturabilmesi.
- **Responsive Tasarım**: Mobil ve tablet uyumlu arayüz.

## Kurulum (cPanel / Shared Hosting)

1. **Dosyaları Yükleyin**: Tüm proje dosyalarını `public_html` veya istediğiniz bir alt dizine yükleyin.
2. **Veritabanı Oluşturun**: cPanel üzerinden bir MySQL veritabanı ve kullanıcısı oluşturun.
3. **SQL İçe Aktarın**: `db_schema.sql` dosyasını phpMyAdmin üzerinden oluşturduğunuz veritabanına aktarın.
4. **Yapılandırma**: `includes/db.php` dosyasını açın ve veritabanı bilgilerinizi girin:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'veritabani_adi');
   define('DB_USER', 'veritabani_kullanicisi');
   define('DB_PASS', 'sifreniz');
   ```
5. **Giriş**: Yönetici paneline `siteniz.com/admin` adresinden ulaşabilirsiniz.
   - Varsayılan Giriş: `admin` / `admin123` (Lütfen giriş yaptıktan sonra veritabanından şifrenizi güncelleyin).

## Teknolojiler
- PHP 7.4+
- MySQL / MariaDB
- Bootstrap 4
- jQuery & Vanilla JS
- FontAwesome
