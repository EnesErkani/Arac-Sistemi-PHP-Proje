# 🚗 Gelişmiş Araç İlan ve Yönetim Sistemi

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap_5-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)

Bu proje, kullanıcıların kendi araç ilanlarını oluşturabildiği, güncelleyebildiği ve detaylı filtreleme seçenekleriyle tüm piyasadaki araçları arayabildiği modern, nesne yönelimli (OOP) mimariye sahip bir web uygulamasıdır.

## 🎥 Demo ve Tanıtım

Projenin nasıl çalıştığını, arayüzünü ve temel özelliklerini aşağıdaki videodan izleyebilirsiniz:

[![Proje Tanıtım Videosu](https://img.youtube.com/vi/iHOZfFrCkhU/maxresdefault.jpg)](https://youtu.be/iHOZfFrCkhU)

*(Görsele tıklayarak YouTube üzerinden izleyebilirsiniz.)*

> ℹ️ Proje, dönem boyunca üniversitenin sunucusunda yayındaydı. Bu sunucu artık kullanılamadığı için canlı demo kapalıdır. Projeyi aşağıdaki **Kurulum** adımlarıyla kendi bilgisayarınızda çalıştırabilirsiniz.

## 🎯 Projenin Amacı
Geleneksel ve karmaşık ilan sistemlerinin aksine, kullanıcı deneyimini ön planda tutarak; araç bilgilerinin standardize edildiği, ilişkisel veritabanı mantığıyla kurgulanmış hızlı ve güvenilir bir platform sunmaktır.

---

## ✨ Temel Özellikler

- **🔒 Güvenli Kimlik Doğrulama:** `password_hash()` ve `password_verify()` algoritmaları ile şifrelenmiş, Session tabanlı güvenli giriş/çıkış ve kayıt sistemi.

- **🛡️ Profil ve Güvenlik Yönetimi:** Kullanıcıların iletişim bilgilerini ve şifrelerini (eski şifre doğrulaması ile) güncelleyebileceği kontrol paneli.

- **📝 Tam Kapsamlı CRUD İşlemleri:** Araç ekleme (Create), listeleme (Read), düzenleme (Update) ve kalıcı silme (Delete) operasyonları.

- **🛡️ Ek Güvenlik Önlemleri:** Tüm çıktılarda `htmlspecialchars()` ile XSS koruması, girişte `session_regenerate_id()` ile oturum sabitleme koruması, silme işleminin POST ile yapılması ve sunucu tarafı form doğrulaması.

- **🔍 Gelişmiş Dinamik Filtreleme:** Sahibinden.com mimarisinde; Fiyat aralığı, Araç Durumu, Yakıt, Vites, Kasa Tipi ve Şehir bazlı anlık SQL dinamik arama motoru.

- **🔗 İlişkisel Veritabanı:** 81 ilin bağımsız bir tabloda tutularak (Foreign Key) veri tekrarının önlendiği ve performansın artırıldığı `JOIN` mimarisi.

- **📱 Mobil Uyumlu Modern Arayüz:** Bootstrap 5 Framework'ü kullanılarak tasarlanmış, tüm cihazlarda (Responsive) kusursuz çalışan kullanıcı arayüzü.

---

## 🛠️ Kullanılan Teknolojiler

* **Frontend:** HTML5, CSS3, Bootstrap 5 (UI Framework), FontAwesome (İkonlar)
* **Backend:** PHP 8.x (Nesne Yönelimli Programlama - OOP)
* **Veritabanı:** MySQL (PDO - PHP Data Objects kullanılarak SQL Injection koruması sağlanmıştır)
* **Mimari Yapı:** Modüler tasarım (`classes/Auth.php`, `classes/VehicleManager.php`)

---

## ⚙️ Kurulum (XAMPP ile)

1. [XAMPP](https://www.apachefriends.org/) kurun ve **Apache** ile **MySQL**'i başlatın.
2. Bu repoyu `C:\xampp\htdocs\arac-sistemi` klasörüne indirin.
3. `http://localhost/phpmyadmin` adresinde `arac_sistemi` adında yeni bir veritabanı oluşturun (karşılaştırma: `utf8mb4_turkish_ci`).
4. Bu veritabanını seçip **İçe Aktar** sekmesinden `database.sql` dosyasını yükleyin. 81 il ve örnek ilanlar otomatik eklenir.
5. `config.example.php` dosyasını kopyalayıp adını `config.php` yapın. XAMPP'in varsayılan ayarlarını kullanıyorsanız değişiklik gerekmez.
6. Tarayıcıda `http://localhost/arac-sistemi/login.php` adresini açın.

**Demo hesap:** kullanıcı adı `demo`, şifre `demo123`

## 📁 Dosya Yapısı

```
classes/
  Auth.php            # Giriş, kayıt, profil ve şifre işlemleri
  VehicleManager.php  # Araç CRUD işlemleri ve dinamik filtreleme
login.php / register.php / logout.php
dashboard.php         # Araç ekleme
my_vehicles.php       # Kullanıcının ilanları (düzenle / sil)
edit_vehicle.php      # İlan düzenleme
marketplace.php       # Tüm ilanlar + filtreleme
profile.php           # Profil ve şifre değiştirme
navbar.php            # Ortak menü (include)
config.example.php    # Veritabanı ayar şablonu
database.sql          # Tablo yapısı + 81 il + örnek veri
```

---

## 📸 Ekran Görüntüleri

### 1. Tüm Araçlar Ekranı
![](TümAraçlar.png)

### 2. Araç Ekle Ekranı
![](AraçEkle.png)

### 3. Araçlarım Ekranı
![](Araçlarım.png)

### 4. Profilim Ekranı
![](Profilim.png)
