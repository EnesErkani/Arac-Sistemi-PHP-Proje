<?php
// marketplace.php - Gelişmiş Piyasa Ekranı
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

require_once 'config.php';
require_once 'classes/VehicleManager.php';

$manager = new VehicleManager($db);

// Şehirleri dropdown için çekiyoruz
$cities = $db->query("SELECT * FROM cities ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// GET Parametrelerini Yakala (Filtreler)
$minPrice = isset($_GET['min_price']) ? trim($_GET['min_price']) : '';
$maxPrice = isset($_GET['max_price']) ? trim($_GET['max_price']) : '';
$type = isset($_GET['type']) ? $_GET['type'] : 'Hepsi';
$vehicle_condition = isset($_GET['vehicle_condition']) ? $_GET['vehicle_condition'] : 'Hepsi';
$fuel_type = isset($_GET['fuel_type']) ? $_GET['fuel_type'] : 'Hepsi';
$body_type = isset($_GET['body_type']) ? $_GET['body_type'] : 'Hepsi';
$transmission = isset($_GET['transmission']) ? $_GET['transmission'] : 'Hepsi';
$city_id = isset($_GET['city_id']) ? $_GET['city_id'] : 'Hepsi';
$sortOrder = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'desc';

// Dinamik SQL Sorgusunu Çalıştır
$piyasa_araclari = $manager->getMarketplaceVehicles($minPrice, $maxPrice, $type, $vehicle_condition, $fuel_type, $body_type, $transmission, $city_id, $sortOrder);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Araç Pazarı | Tüm İlanlar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mb-5">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-dark text-white fw-bold">Detaylı Arama & Filtreleme</div>
        <div class="card-body bg-white">
            <form method="GET" action="marketplace.php" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Min Fiyat</label>
                    <input type="number" name="min_price" class="form-control" value="<?= htmlspecialchars($minPrice) ?>" placeholder="Örn: 500000">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Max Fiyat</label>
                    <input type="number" name="max_price" class="form-control" value="<?= htmlspecialchars($maxPrice) ?>" placeholder="Örn: 2000000">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Durum</label>
                    <select name="vehicle_condition" class="form-select">
                        <option value="Hepsi">Tüm Durumlar</option>
                        <option value="Sıfır" <?= $vehicle_condition == 'Sıfır' ? 'selected' : '' ?>>Sıfır</option>
                        <option value="İkinci El" <?= $vehicle_condition == 'İkinci El' ? 'selected' : '' ?>>İkinci El</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-primary">Şehir</label>
                    <select name="city_id" class="form-select">
                        <option value="Hepsi">Tüm Şehirler</option>
                        <?php foreach ($cities as $city): ?>
                            <option value="<?= $city['id'] ?>" <?= $city_id == $city['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($city['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold">Yakıt Tipi</label>
                    <select name="fuel_type" class="form-select">
                        <option value="Hepsi">Tüm Yakıtlar</option>
                        <option value="Benzin" <?= $fuel_type == 'Benzin' ? 'selected' : '' ?>>Benzin</option>
                        <option value="Dizel" <?= $fuel_type == 'Dizel' ? 'selected' : '' ?>>Dizel</option>
                        <option value="LPG" <?= $fuel_type == 'LPG' ? 'selected' : '' ?>>LPG</option>
                        <option value="Hibrit" <?= $fuel_type == 'Hibrit' ? 'selected' : '' ?>>Hibrit</option>
                        <option value="Elektrik" <?= $fuel_type == 'Elektrik' ? 'selected' : '' ?>>Elektrik</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Vites</label>
                    <select name="transmission" class="form-select">
                        <option value="Hepsi">Tüm Vitesler</option>
                        <option value="Manuel" <?= $transmission == 'Manuel' ? 'selected' : '' ?>>Manuel</option>
                        <option value="Otomatik" <?= $transmission == 'Otomatik' ? 'selected' : '' ?>>Otomatik</option>
                        <option value="Yarı Otomatik" <?= $transmission == 'Yarı Otomatik' ? 'selected' : '' ?>>Yarı Otomatik</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Kasa Tipi</label>
                    <select name="body_type" class="form-select">
                        <option value="Hepsi">Tüm Kasalar</option>
                        <option value="Sedan" <?= $body_type == 'Sedan' ? 'selected' : '' ?>>Sedan</option>
                        <option value="Hatchback" <?= $body_type == 'Hatchback' ? 'selected' : '' ?>>Hatchback</option>
                        <option value="SUV" <?= $body_type == 'SUV' ? 'selected' : '' ?>>SUV</option>
                        <option value="Motorsiklet" <?= $body_type == 'Motorsiklet' ? 'selected' : '' ?>>Motorsiklet</option>
                        <option value="Kamyonet" <?= $body_type == 'Kamyonet' ? 'selected' : '' ?>>Kamyonet</option>
                        <option value="Kamyon" <?= $body_type == 'Kamyon' ? 'selected' : '' ?>>Kamyon</option>
                        <option value="Tır" <?= $body_type == 'Tır' ? 'selected' : '' ?>>Tır</option>
                        <option value="Traktör" <?= $body_type == 'Traktör' ? 'selected' : '' ?>>Traktör</option>
                        <option value="İş Makinası" <?= $body_type == 'İş Makinası' ? 'selected' : '' ?>>İş Makinası</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">İlan Türü</label>
                    <select name="type" class="form-select">
                        <option value="Hepsi" <?= $type == 'Hepsi' ? 'selected' : '' ?>>Satılık & Kiralık</option>
                        <option value="Satılık" <?= $type == 'Satılık' ? 'selected' : '' ?>>Sadece Satılık</option>
                        <option value="Kiralık" <?= $type == 'Kiralık' ? 'selected' : '' ?>>Sadece Kiralık</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Sıralama Ölçütü</label>
                    <select name="sort_order" class="form-select">
                        <option value="desc" <?= $sortOrder == 'desc' ? 'selected' : '' ?>>Önce En Yüksek Fiyat</option>
                        <option value="asc" <?= $sortOrder == 'asc' ? 'selected' : '' ?>>Önce En Düşük Fiyat</option>
                    </select>
                </div>
                <div class="col-12 text-end mt-3 border-top pt-3">
                    <a href="marketplace.php" class="btn btn-secondary me-2 fw-bold">Filtreleri Temizle</a>
                    <button type="submit" class="btn btn-success px-5 fw-bold"><i class="fa-solid fa-magnifying-glass"></i> İlanları Ara</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0 text-nowrap">
                <thead class="table-dark">
                    <tr>
                        <th>Satıcı</th>
                        <th>Araç Bilgisi</th>
                        <th>Teknik Detaylar</th>
                        <th>Yıl / KM</th>
                        <th>Konum</th>
                        <th>Fiyat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($piyasa_araclari) > 0): ?>
                        <?php foreach ($piyasa_araclari as $arac): ?>
                            <tr>
                                <td><span class="badge bg-dark py-2 px-3"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($arac['owner_name']) ?></span></td>
                                
                                <td>
                                    <span class="fw-bold text-dark fs-6"><?= htmlspecialchars($arac['brand']) ?></span> 
                                    <span class="text-muted"><?= htmlspecialchars($arac['model']) ?></span>
                                    <div class="mt-1">
                                        <span class="badge bg-secondary"><?= htmlspecialchars($arac['vehicle_condition']) ?></span>
                                        <span class="badge <?= $arac['type'] == 'Satılık' ? 'bg-warning text-dark' : 'bg-primary' ?>"><?= htmlspecialchars($arac['type']) ?></span>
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

                                <td><strong class="text-primary"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($arac['city_name'] ?? 'Bilinmiyor') ?></strong></td>
                                
                                <td><strong class="text-danger fs-5"><?= number_format($arac['price'], 0, ',', '.') ?> TL</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted py-5 fw-bold fs-5"><i class="fa-solid fa-car-burst text-danger mb-2" style="font-size: 2rem;"></i><br>Aradığınız kriterlerde hiçbir araç ilanı bulunamadı.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>