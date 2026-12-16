# 🐾 PAWPAW

### Her can için sevgi dolu bir yuva.

PAWPAW, kedi ve köpeklerine yeni bir yuva arayanlarla hayvan sahiplenmek isteyenleri buluşturan ücretsiz bir sahiplendirme platformudur. İlanlar yayınlanmadan önce yönetici incelemesinden geçer; ilk iletişim site içi başvuru ve mesajlaşma üzerinden yürür.

**PHP 8.1+** · **MySQL** · **HTML/CSS/JavaScript** · **XAMPP** · **Türkçe**

## Özellikler

- Kedi ve köpek ilanları; yaş, cinsiyet, şehir ve tür filtreleri
- İlan oluşturma, düzenleme ve silme; admin onay kuyruğu
- Hayvanın cinsi, net yaşı, sağlık ve kısırlaştırma bilgilerinin gösterimi
- Güvenli fotoğraf yükleme (JPG, PNG, WebP; en fazla 5 MB)
- E-posta doğrulamalı üyelik ve parola yenileme akışı
- Favoriler, sahiplenme başvuruları ve site içi mesajlaşma
- Kullanıcı profili ve yönetici kullanıcı denetimi
- Ücretsiz sahiplendirme yaklaşımı; platformda satış yoktur

## Yerel kurulum

### Gereksinimler

- XAMPP: Apache, MySQL/MariaDB ve PHP 8.1 veya üzeri
- PHP `PDO MySQL`, `fileinfo` ve `mbstring` uzantıları

### Başlatma

1. XAMPP Control Panel'de Apache ve MySQL'i başlatın.
2. phpMyAdmin'de `pawpaw` adlı veritabanı oluşturun; karakter seti `utf8mb4` olsun.
3. `database/schema.sql` dosyasını `pawpaw` veritabanına aktarın.
4. `app/config/config.php` içindeki host, veritabanı adı ve kullanıcı bilgilerini yerel XAMPP ayarlarınıza göre kontrol edin.
5. Siteyi açın: `http://localhost/PAWPAW/PAWPAW/public/`

Depo, mevcut XAMPP klasör yerleşiminde `C:\xampp\htdocs\PAWPAW\PAWPAW` yolundadır; bu nedenle URL'de `PAWPAW` iki kez görünür.

XAMPP'nin varsayılan `root` ve boş parola ayarını yalnızca yerel geliştirmede kullanın. Gerçek sunucuya geçerken ayrı ve kısıtlı yetkili bir veritabanı hesabı, HTTPS ve SMTP yapılandırın.

## İlk admin hesabı

1. Kayıt sayfasından normal bir kullanıcı hesabı oluşturun.
2. Yerel e-posta doğrulama bağlantısı proje kökündeki `storage/mail.log` dosyasına yazılır; bağlantıyı açıp e-postayı doğrulayın.
3. phpMyAdmin'de yalnızca kendi hesabınız için rolü admin olarak değiştirin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'kendi-adresiniz@example.com';
```

Kayıt formu üzerinden admin rolü seçilemez.

## E-posta gönderimi

Doğrulama ve parola yenileme akışları hazırdır. Yerel geliştirme ortamında e-posta gönderimi yerine bağlantılar `storage/mail.log` dosyasına kaydedilir. Gerçek e-posta teslimi için SMTP sağlayıcısı henüz bağlanmamıştır.

## Proje yapısı

```text
public/                 Tarayıcı sayfaları ve statik dosyalar
public/admin/           Yönetici ekranları
public/assets/          CSS ve JavaScript
public/uploads/         İlan fotoğrafları
app/                    Uygulama ayarları ve ortak PHP kodu
database/schema.sql     MySQL tabloları ve ilişkileri
storage/                Yerel e-posta günlüğü (web erişimine kapalı)
```

Kullanıcı yüklemeleri ve yerel e-posta günlüğü `.gitignore` kurallarıyla Git dışında tutulur. GitHub'a kaynak kod ve şema yüklenir; yerel veritabanı içeriği yüklenmez.
