<?php
// config.example.php
// Bu dosyayı "config.php" adıyla kopyalayın ve kendi veritabanı bilgilerinizi yazın.
// config.php GitHub'a YÜKLENMEZ (.gitignore içinde), çünkü gerçek şifre içerir.
$host     = 'localhost';
$dbname   = 'arac_sistemi'; // Veritabanı adı
$username = 'root';         // XAMPP varsayılanı: root
$password = '';             // XAMPP varsayılanı: boş

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Hata ayrıntısı kullanıcıya gösterilmez (sunucu bilgisi sızmasın)
    error_log($e->getMessage());
    die("Veritabanına bağlanılamadı. Lütfen config.php ayarlarını kontrol edin.");
}
