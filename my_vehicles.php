<?php
// my_vehicles.php - Benim Garajım
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

require_once 'config.php';
require_once 'classes/VehicleManager.php';

$manager = new VehicleManager($db);
$aktif_kullanici = $_SESSION['user_id'];

// SİLME İŞLEMİ TETİKLEYİCİSİ
// Silme GET linki yerine POST ile yapılır: bir link tıklatılarak ilan silinemez (CSRF önlemi)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sil']) && is_numeric($_POST['sil'])) {
    $manager->deleteVehicle($_POST['sil'], $aktif_kullanici);
    header("Location: my_vehicles.php");
    exit;
}

// Kullanıcının araçlarını veritabanından çek
$araclarim = $manager->getUserVehicles($aktif_kullanici);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benim Garajım</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Garajımdaki İlanlar (<?= count($araclarim) ?>)</h4>
        <a href="dashboard.php" class="btn btn-dark fw-bold"><i class="fa-solid fa-plus"></i> Yeni İlan Ekle</a>
    </div>

    <?php if (count($araclarim) > 0): ?>
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-dark">
                    <tr>
                        <th>Araç Bilgisi</th>
                        <th>Teknik Detaylar</th>
                        <th>Yıl / KM</th>
                        <th>Konum</th>
                        <th>Fiyat</th>
                        <th class="text-center">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($araclarim as $arac): ?>
                        <tr>
                            <td>
                                <span class="fw-bold fs-5 text-dark"><?= htmlspecialchars($arac['brand']) ?></span> 
                                <span class="text-muted fs-6"><?= htmlspecialchars($arac['model']) ?></span>
                                <div class="mt-1">
                                    <span class="badge bg-secondary"><?= htmlspecialchars($arac['vehicle_condition']) ?></span>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($arac['type']) ?></span>
                                </div>
                            </td>
                            
                            <td>
                                <span class="d-block fw-bold text-dark"><i class="fa-solid fa-gas-pump"></i> <?= htmlspecialchars($arac['fuel_type']) ?></span>
                                <span class="d-block text-muted small"><i class="fa-solid fa-gear"></i> <?= htmlspecialchars($arac['transmission']) ?></span>
                                <span class="badge bg-light text-dark border mt-1"><?= htmlspecialchars($arac['body_type']) ?></span>
                            </td>

                            <td>
                                <span class="fw-bold d-block"><?= htmlspecialchars($arac['year']) ?></span>
                                <span class="text-muted small"><?= number_format($arac['km'], 0, ',', '.') ?> km</span>
                            </td>

                            <td>
                                <strong class="text-primary"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($arac['city_name'] ?? 'Bilinmiyor') ?></strong>
                            </td>

                            <td>
                                <strong class="text-success fs-5"><?= number_format($arac['price'], 0, ',', '.') ?> TL</strong>
                            </td>

                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="edit_vehicle.php?id=<?= $arac['id'] ?>" class="btn btn-warning fw-bold">Düzenle</a>
                                    <form method="POST" action="my_vehicles.php" class="d-inline" onsubmit="return confirm('Bu ilanı kalıcı olarak silmek istediğinize emin misiniz?');">
                                        <input type="hidden" name="sil" value="<?= $arac['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold">Sil</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
        <div class="alert alert-warning text-center fw-bold py-4">Sistemde henüz aktif bir ilanınız bulunmuyor.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>