<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once 'config.php';
require_once 'classes/VehicleManager.php';

$manager = new VehicleManager($db);
$aktif_kullanici = $_SESSION['user_id'];
$vehicle_id = isset($_GET['id']) ? $_GET['id'] : 0;
$arac = $manager->getVehicleById($vehicle_id, $aktif_kullanici);

if (!$arac) { header("Location: my_vehicles.php"); exit; }
$cities = $db->query("SELECT * FROM cities ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['guncelle'])) {
    if ($manager->updateVehicle($vehicle_id, $aktif_kullanici, trim($_POST['brand']), trim($_POST['model']), trim($_POST['year']), trim($_POST['price']), $_POST['type'], $_POST['vehicle_condition'], trim($_POST['km']), $_POST['fuel_type'], $_POST['body_type'], $_POST['transmission'], $_POST['city_id'])) {
        header("Location: my_vehicles.php"); exit;
    }
    $mesaj = "<div class='alert alert-danger fw-bold'>İlan güncellenirken bir hata oluştu! Girdiğiniz değerleri kontrol edin.</div>";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Araç Düzenle</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mb-5">
    <div class="card shadow border-0 mx-auto" style="max-width: 900px;">
        <div class="card-header bg-warning text-dark py-3"><h5 class="mb-0 fw-bold">İlanı Düzenle: <?= htmlspecialchars($arac['brand'] . ' ' . $arac['model']) ?></h5></div>
        <div class="card-body p-4">
            <?= $mesaj; ?>
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label fw-bold">Marka</label><input type="text" name="brand" class="form-control" value="<?= htmlspecialchars($arac['brand']) ?>" required></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Model</label><input type="text" name="model" class="form-control" value="<?= htmlspecialchars($arac['model']) ?>" required></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Yıl</label><input type="number" name="year" class="form-control" min="0" value="<?= $arac['year'] ?>" required></div>
                    <div class="col-md-4"><label class="form-label fw-bold">KM</label><input type="number" name="km" class="form-control" min="0" value="<?= $arac['km'] ?>" required></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Fiyat (TL)</label><input type="number" name="price" class="form-control" min="0" value="<?= $arac['price'] ?>" required></div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-primary">Şehir</label>
                        <select name="city_id" class="form-select" required>
                            <?php foreach ($cities as $city): ?><option value="<?= $city['id'] ?>" <?= ($arac['city_id'] == $city['id']) ? 'selected' : '' ?>><?= htmlspecialchars($city['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label fw-bold">Tür</label><select name="type" class="form-select"><option value="Satılık" <?= $arac['type']=='Satılık'?'selected':'' ?>>Satılık</option><option value="Kiralık" <?= $arac['type']=='Kiralık'?'selected':'' ?>>Kiralık</option></select></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Durum</label><select name="vehicle_condition" class="form-select"><option value="İkinci El" <?= $arac['vehicle_condition']=='İkinci El'?'selected':'' ?>>İkinci El</option><option value="Sıfır" <?= $arac['vehicle_condition']=='Sıfır'?'selected':'' ?>>Sıfır</option></select></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Vites</label><select name="transmission" class="form-select"><option value="Manuel" <?= $arac['transmission']=='Manuel'?'selected':'' ?>>Manuel</option><option value="Otomatik" <?= $arac['transmission']=='Otomatik'?'selected':'' ?>>Otomatik</option><option value="Yarı Otomatik" <?= $arac['transmission']=='Yarı Otomatik'?'selected':'' ?>>Yarı Otomatik</option></select></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Yakıt</label><select name="fuel_type" class="form-select"><option value="Benzin" <?= $arac['fuel_type']=='Benzin'?'selected':'' ?>>Benzin</option><option value="Dizel" <?= $arac['fuel_type']=='Dizel'?'selected':'' ?>>Dizel</option><option value="LPG" <?= $arac['fuel_type']=='LPG'?'selected':'' ?>>LPG</option><option value="Hibrit" <?= $arac['fuel_type']=='Hibrit'?'selected':'' ?>>Hibrit</option><option value="Elektrik" <?= $arac['fuel_type']=='Elektrik'?'selected':'' ?>>Elektrik</option></select></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Kasa</label><select name="body_type" class="form-select"><option value="Sedan" <?= $arac['body_type']=='Sedan'?'selected':'' ?>>Sedan</option><option value="Hatchback" <?= $arac['body_type']=='Hatchback'?'selected':'' ?>>Hatchback</option><option value="SUV" <?= $arac['body_type']=='SUV'?'selected':'' ?>>SUV</option><option value="Motorsiklet" <?= $arac['body_type']=='Motorsiklet'?'selected':'' ?>>Motorsiklet</option><option value="Kamyonet" <?= $arac['body_type']=='Kamyonet'?'selected':'' ?>>Kamyonet</option><option value="Kamyon" <?= $arac['body_type']=='Kamyon'?'selected':'' ?>>Kamyon</option><option value="Tır" <?= $arac['body_type']=='Tır'?'selected':'' ?>>Tır</option><option value="Traktör" <?= $arac['body_type']=='Traktör'?'selected':'' ?>>Traktör</option><option value="İş Makinası" <?= $arac['body_type']=='İş Makinası'?'selected':'' ?>>İş Makinası</option></select></div>
                </div>
                <button type="submit" name="guncelle" class="btn btn-warning w-100 mt-4 py-2 fw-bold">Değişiklikleri Kaydet</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>