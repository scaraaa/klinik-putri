<?php
require 'config.php';
require 'auth.php';
$error = '';
$identitas = getIdentitasKlinik($conn);

// Simpan atau perbarui identitas klinik.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_klinik = (int)($_POST['id_klinik'] ?? 0);
    $nama_klinik = trim($_POST['nama_klinik'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $kota = trim($_POST['kota'] ?? '');
    $telp = trim($_POST['telp'] ?? '');
    try {
        if ($id_klinik > 0) {
            $stmt = $conn->prepare("UPDATE identitas_klinik SET nama_klinik=?, alamat=?, kota=?, telp=? WHERE id_klinik=?");
            $stmt->bind_param("ssssi", $nama_klinik, $alamat, $kota, $telp, $id_klinik);
        } else {
            $stmt = $conn->prepare("INSERT INTO identitas_klinik (nama_klinik, alamat, kota, telp) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama_klinik, $alamat, $kota, $telp);
        }
        $stmt->execute();
        header("Location: identitas_klinik.php?msg=simpan");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = "Gagal menyimpan identitas klinik. " . $e->getMessage();
    }
}

$identitas = getIdentitasKlinik($conn);
require 'header.php';
?>
<h4 class="mb-3 fw-bold">Master Identitas Klinik</h4>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'simpan'): ?><div class="alert alert-success">Identitas klinik berhasil disimpan.</div><?php endif; ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Form Identitas Klinik</div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id_klinik" value="<?= (int)$identitas['id_klinik'] ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama Klinik</label><input type="text" name="nama_klinik" class="form-control" required value="<?= htmlspecialchars($identitas['nama_klinik']) ?>"></div>
                <div class="col-md-6"><label class="form-label">No. Telepon</label><input type="text" name="telp" class="form-control" required value="<?= htmlspecialchars($identitas['telp']) ?>"></div>
                <div class="col-md-6"><label class="form-label">Kota</label><input type="text" name="kota" class="form-control" required value="<?= htmlspecialchars($identitas['kota']) ?>"></div>
                <div class="col-12"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($identitas['alamat']) ?></textarea></div>
            </div>
            <div class="mt-3"><button type="submit" class="btn btn-primary">Simpan Identitas</button></div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Data Identitas Klinik</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <tbody>
                <tr><th style="width:220px">ID Klinik</th><td><?= (int)$identitas['id_klinik'] ?></td></tr>
                <tr><th>Nama Klinik</th><td><?= htmlspecialchars($identitas['nama_klinik']) ?></td></tr>
                <tr><th>Alamat</th><td><?= nl2br(htmlspecialchars($identitas['alamat'])) ?></td></tr>
                <tr><th>Kota</th><td><?= htmlspecialchars($identitas['kota']) ?></td></tr>
                <tr><th>Telepon</th><td><?= htmlspecialchars($identitas['telp']) ?></td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php require 'footer.php'; ?>
