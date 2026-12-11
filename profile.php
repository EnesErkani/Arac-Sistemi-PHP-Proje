<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once 'config.php'; require_once 'classes/Auth.php';

$auth = new Auth($db); $aktif_kullanici = $_SESSION['user_id'];
$mesaj_profil = ""; $mesaj_sifre = "";
$cities = $db->query("SELECT * FROM cities ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['profil_guncelle'])) {
    if ($auth->updateProfile($aktif_kullanici, trim($_POST['username']), trim($_POST['email']), trim($_POST['phone']), $_POST['city_id'])) {
        $mesaj_profil = "<div class='alert alert-success fw-bold'>Profil güncellendi!</div>";
    } else { $mesaj_profil = "<div class='alert alert-danger fw-bold'>Kullanıcı adı alınmış!</div>"; }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sifre_guncelle'])) {
    if ($_POST['new_password'] !== $_POST['new_password_confirm']) { $mesaj_sifre = "<div class='alert alert-warning fw-bold'>Şifreler uyuşmuyor!</div>"; }
    elseif (mb_strlen($_POST['new_password']) < 6) { $mesaj_sifre = "<div class='alert alert-warning fw-bold'>Yeni şifre en az 6 karakter olmalı!</div>"; }
    else {
        if ($auth->updatePassword($aktif_kullanici, $_POST['old_password'], $_POST['new_password'])) { $mesaj_sifre = "<div class='alert alert-success fw-bold'>Şifre değiştirildi!</div>"; }
        else { $mesaj_sifre = "<div class='alert alert-danger fw-bold'>Eski şifre yanlış!</div>"; }
    }
}
$user_data = $auth->getUserData($aktif_kullanici);
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Profilim</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mb-5"><div class="row">
    <div class="col-md-7 mb-4"><div class="card shadow-sm border-0"><div class="card-header bg-primary text-white fw-bold py-3">Kişisel Bilgilerim</div><div class="card-body p-4">
        <?= $mesaj_profil; ?>
        <form method="POST">
            <div class="mb-3"><label class="form-label fw-bold">Kullanıcı Adı</label><input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user_data['username']) ?>" required></div>
            <div class="row mb-3">
                <div class="col-md-6"><label class="form-label fw-bold">E-Posta</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user_data['email'] ?? '') ?>"></div>
                <div class="col-md-6"><label class="form-label fw-bold">Telefon</label><input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user_data['phone'] ?? '') ?>" maxlength="11"></div>
            </div>
            <div class="mb-4"><label class="form-label fw-bold">Şehir</label>
                <select name="city_id" class="form-select"><option value="">Şehir Seçin</option>
                    <?php foreach ($cities as $city): ?><option value="<?= $city['id'] ?>" <?= ($user_data['city_id'] == $city['id']) ? 'selected' : '' ?>><?= htmlspecialchars($city['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <button type="submit" name="profil_guncelle" class="btn btn-primary w-100 fw-bold">Kaydet</button>
        </form>
    </div></div></div>
    
    <div class="col-md-5"><div class="card shadow-sm border-0"><div class="card-header bg-danger text-white fw-bold py-3">Güvenlik & Şifre</div><div class="card-body p-4">
        <?= $mesaj_sifre; ?>
        <form method="POST">
            <div class="mb-3"><label class="form-label fw-bold">Mevcut Şifre</label><input type="password" name="old_password" class="form-control" required></div><hr>
            <div class="mb-3"><label class="form-label fw-bold text-danger">Yeni Şifre</label><input type="password" name="new_password" class="form-control" required></div>
            <div class="mb-4"><label class="form-label fw-bold text-danger">Yeni Şifre (Tekrar)</label><input type="password" name="new_password_confirm" class="form-control" required></div>
            <button type="submit" name="sifre_guncelle" class="btn btn-dark w-100 fw-bold">Şifremi Değiştir</button>
        </form>
    </div></div></div>
</div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>