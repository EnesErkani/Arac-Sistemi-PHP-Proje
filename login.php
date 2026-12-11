<?php
// login.php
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

    if ($auth->login($kullanici_adi, $sifre)) {
        header("Location: dashboard.php");
        exit;
    } else {
        $mesaj = "<div class='alert alert-danger'>Kullanıcı adı veya şifre hatalı!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Araç Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px;">
        <h3 class="text-center mb-4">Sisteme Giriş</h3>
        
        <?= $mesaj; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label font-weight-bold">Kullanıcı Adı</label>
                <input type="text" name="username" class="form-control" placeholder="Kullanıcı adınızı girin" required>
            </div>
            <div class="mb-4">
                <label class="form-label font-weight-bold">Şifre</label>
                <input type="password" name="password" class="form-control" placeholder="Şifrenizi girin" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">Giriş Yap</button>
        </form>
        
        <div class="text-center mt-3">
            <a href="register.php" class="text-decoration-none text-dark">Hesabın yok mu? <strong>Kayıt Ol</strong></a>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>