<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

require_once 'config.php';
require_once 'classes/VehicleManager.php';

$manager = new VehicleManager($db);
$aktif_kullanici = $_SESSION['user_id'];
$mesaj = "";
$cities = $db->query("SELECT * FROM cities ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['arac_ekle'])) {
    if ($manager->addVehicle(
        $aktif_kullanici, trim($_POST['brand']), trim($_POST['model']), trim($_POST['year']), trim($_POST['price']),
        $_POST['type'], $_POST['vehicle_condition'], trim($_POST['km']), $_POST['fuel_type'], 
        $_POST['body_type'], $_POST['transmission'], $_POST['city_id']
    )) {
        $mesaj = "<div class='alert alert-success fw-bold'>Araç başarıyla eklendi!</div>";
    } else {
        $mesaj = "<div class='alert alert-danger fw-bold'>Araç eklenirken bir hata oluştu!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Araç Ekle</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mb-5">
    <div class="card shadow border-0 mx-auto" style="max-width: 900px;">
        <div class="card-header bg-dark text-white py-3"><h5 class="mb-0">Yeni Araç İlanı Ekle</h5></div>
        <div class="card-body p-4">
            <?= $mesaj; ?>
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label fw-bold">Marka</label><input type="text" name="brand" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Model</label><input type="text" name="model" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Yıl</label><input type="number" name="year" class="form-control" min="0" required></div>
                    <div class="col-md-4"><label class="form-label fw-bold">KM</label><input type="number" name="km" class="form-control" min="0" required></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Fiyat (TL)</label><input type="number" name="price" class="form-control" min="0" required></div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-primary">Şehir</label>
                        <select name="city_id" class="form-select" required>
                            <option value="">Seçiniz</option>
                            <?php foreach ($cities as $city): ?><option value="<?= $city['id'] ?>"><?= htmlspecialchars($city['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label fw-bold">Tür</label><select name="type" class="form-select"><option value="Satılık">Satılık</option><option value="Kiralık">Kiralık</option></select></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Durum</label><select name="vehicle_condition" class="form-select"><option value="İkinci El">İkinci El</option><option value="Sıfır">Sıfır</option></select></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Vites</label><select name="transmission" class="form-select"><option value="Manuel">Manuel</option><option value="Otomatik">Otomatik</option><option value="Yarı Otomatik">Yarı Otomatik</option></select></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Yakıt</label><select name="fuel_type" class="form-select"><option value="Benzin">Benzin</option><option value="Dizel">Dizel</option><option value="LPG">LPG</option><option value="Hibrit">Hibrit</option><option value="Elektrik">Elektrik</option></select></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Kasa</label><select name="body_type" class="form-select"><option value="Sedan">Sedan</option><option value="Hatchback">Hatchback</option><option value="SUV">SUV</option><option value="Motorsiklet">Motorsiklet</option><option value="Kamyonet">Kamyonet</option><option value="Kamyon">Kamyon</option><option value="Tır">Tır</option><option value="Traktör">Traktör</option><option value="İş Makinası">İş Makinası</option></select></div>
                </div>
                <button type="submit" name="arac_ekle" class="btn btn-dark w-100 mt-4 py-2 fw-bold">İlanı Yayınla</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>