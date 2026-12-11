<?php
// register.php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

require_once 'config.php';
require_once 'classes/Auth.php';

$auth = new Auth($db);
$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kullanici_adi = trim($_POST['username']);
    $sifre = $_POST['password']; // Şifre trim edilmez: boşluk da şifrenin parçasıdır

    // Sunucu tarafı doğrulama (HTML'deki "required" tarayıcıda kolayca atlanabilir)
    if ($kullanici_adi === '' || mb_strlen($sifre) < 6) {
        $mesaj = "<div class='alert alert-warning'>Kullanıcı adı boş olamaz, şifre en az 6 karakter olmalı.</div>";
    } elseif ($auth->register($kullanici_adi, $sifre)) {
        $mesaj = "<div class='alert alert-success'>Kayıt başarılı! <a href='login.php'>Giriş yapabilirsiniz</a>.</div>";
    } else {
        $mesaj = "<div class='alert alert-danger'>Kayıt başarısız! Bu kullanıcı adı alınmış olabilir.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Araç Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px;">
        <h3 class="text-center mb-4">Yeni Hesap Oluştur</h3>
        
        <?= $mesaj; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label font-weight-bold">Kullanıcı Adı Seçin</label>
                <input type="text" name="username" class="form-control" placeholder="Kullanıcı adı" required>
            </div>
            <div class="mb-4">
                <label class="form-label font-weight-bold">Şifre Belirleyin</label>
                <input type="password" name="password" class="form-control" placeholder="En az 6 karakter" minlength="6" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Kayıt Ol</button>
        </form>
        
        <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none text-dark">Zaten hesabın var mı? <strong>Giriş Yap</strong></a>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>