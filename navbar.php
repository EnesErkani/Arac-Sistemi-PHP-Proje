<?php
$aktif_sayfa = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">Araç Sistemi</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link <?= ($aktif_sayfa == 'dashboard.php') ? 'active text-warning fw-bold' : '' ?>" href="dashboard.php">Araç Ekle</a></li>
        <li class="nav-item"><a class="nav-link <?= ($aktif_sayfa == 'my_vehicles.php') ? 'active text-warning fw-bold' : '' ?>" href="my_vehicles.php">Araçlarım</a></li>
        <li class="nav-item"><a class="nav-link <?= ($aktif_sayfa == 'marketplace.php') ? 'active text-warning fw-bold' : '' ?>" href="marketplace.php">Tüm Araçlar</a></li>
        <li class="nav-item"><a class="nav-link <?= ($aktif_sayfa == 'profile.php') ? 'active text-warning fw-bold' : '' ?>" href="profile.php">Profilim</a></li>
      </ul>
      <a href="logout.php" class="btn btn-sm btn-outline-danger">Güvenli Çıkış</a>
    </div>
  </div>
</nav>