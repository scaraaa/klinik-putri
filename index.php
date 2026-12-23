<?php
require 'config.php';
require 'auth.php';

// Ringkasan jumlah data master dan transaksi.
$jmlPasien = $conn->query("SELECT COUNT(*) AS total FROM pasien")->fetch_assoc()['total'];
$jmlDokter = $conn->query("SELECT COUNT(*) AS total FROM dokter")->fetch_assoc()['total'];
$jmlObat = $conn->query("SELECT COUNT(*) AS total FROM obat")->fetch_assoc()['total'];
$jmlKwitansi = $conn->query("SELECT COUNT(*) AS total FROM kwitansi")->fetch_assoc()['total'];

require 'header.php';
?>
<h4 class="fw-bold mb-1">Dashboard</h4>
<p class="text-muted mb-4">Ringkasan data <?= htmlspecialchars($klinik['nama_klinik']) ?>.</p>
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3"><div class="card border-0 shadow-sm text-bg-primary"><div class="card-body"><h6 class="card-title mb-1">Total Pasien</h6><h3 class="fw-bold mb-0"><?= (int)$jmlPasien ?></h3><a href="pasien.php" class="text-white small">Lihat data pasien</a></div></div></div>
    <div class="col-md-6 col-xl-3"><div class="card border-0 shadow-sm text-bg-success"><div class="card-body"><h6 class="card-title mb-1">Total Dokter</h6><h3 class="fw-bold mb-0"><?= (int)$jmlDokter ?></h3><a href="dokter.php" class="text-white small">Lihat data dokter</a></div></div></div>
    <div class="col-md-6 col-xl-3"><div class="card border-0 shadow-sm text-bg-warning"><div class="card-body"><h6 class="card-title mb-1">Jenis Obat</h6><h3 class="fw-bold mb-0"><?= (int)$jmlObat ?></h3><a href="obat.php" class="text-dark small">Lihat data obat</a></div></div></div>
    <div class="col-md-6 col-xl-3"><div class="card border-0 shadow-sm text-bg-info text-white"><div class="card-body"><h6 class="card-title mb-1">Total Kwitansi</h6><h3 class="fw-bold mb-0"><?= (int)$jmlKwitansi ?></h3></div></div></div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Menu Data Master</div>
    <div class="card-body"><div class="row g-3">
        <div class="col-md-3"><a href="pasien.php" class="btn btn-outline-primary w-100 py-3"><i class="bi bi-people fs-4 d-block mb-2"></i>Data Pasien</a></div>
        <div class="col-md-3"><a href="dokter.php" class="btn btn-outline-primary w-100 py-3"><i class="bi bi-person-badge fs-4 d-block mb-2"></i>Data Dokter</a></div>
        <div class="col-md-3"><a href="obat.php" class="btn btn-outline-primary w-100 py-3"><i class="bi bi-capsule fs-4 d-block mb-2"></i>Data Obat</a></div>
        <div class="col-md-3"><a href="identitas_klinik.php" class="btn btn-outline-primary w-100 py-3"><i class="bi bi-hospital fs-4 d-block mb-2"></i>Identitas Klinik</a></div>
    </div></div>
</div>
<?php require 'footer.php'; ?>
