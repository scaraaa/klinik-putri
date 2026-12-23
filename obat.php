<?php
require 'config.php';
require 'auth.php';
$error = '';

// Simpan / Update Data Obat.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_obat = trim($_POST['nama_obat'] ?? '');
    $harga = (float)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    $mode = $_POST['mode'] ?? 'tambah';
    try {
        if ($mode === 'edit') {
            $kode_obat = trim($_POST['kode_obat'] ?? '');
            $stmt = $conn->prepare("UPDATE obat SET nama_obat=?, harga=?, stok=? WHERE kode_obat=?");
            $stmt->bind_param("sdis", $nama_obat, $harga, $stok, $kode_obat);
        } else {
            $kode_obat = generateKodeMaster($conn, 'obat', 'kode_obat', 'Obt-');
            $stmt = $conn->prepare("INSERT INTO obat (kode_obat, nama_obat, harga, stok) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssdi", $kode_obat, $nama_obat, $harga, $stok);
        }
        $stmt->execute();
        header("Location: obat.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = "Gagal menyimpan data obat. " . $e->getMessage();
    }
}

// Hapus Data Obat.
if (isset($_GET['hapus'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM obat WHERE kode_obat=?");
        $stmt->bind_param("s", $_GET['hapus']);
        $stmt->execute();
        header("Location: obat.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = "Obat tidak dapat dihapus karena sudah digunakan pada detail kwitansi.";
    }
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM obat WHERE kode_obat=?");
    $stmt->bind_param("s", $_GET['edit']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $stmtList = $conn->prepare("SELECT * FROM obat WHERE kode_obat LIKE ? OR nama_obat LIKE ? ORDER BY kode_obat ASC");
    $like = "%$cari%";
    $stmtList->bind_param("ss", $like, $like);
    $stmtList->execute();
    $obatList = $stmtList->get_result();
} else {
    $obatList = $conn->query("SELECT * FROM obat ORDER BY kode_obat ASC");
}
$nextKodeObat = generateKodeMaster($conn, 'obat', 'kode_obat', 'Obt-');
require 'header.php';
?>
<h4 class="mb-3 fw-bold">Master Obat</h4>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold"><?= $editData ? 'Edit Data Obat' : 'Tambah Data Obat' ?></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="mode" value="<?= $editData ? 'edit' : 'tambah' ?>">
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Kode Obat (Otomatis)</label><input type="text" name="kode_obat" class="form-control bg-light" readonly value="<?= htmlspecialchars($editData['kode_obat'] ?? $nextKodeObat) ?>"></div>
                <div class="col-md-3"><label class="form-label">Nama Obat</label><input type="text" name="nama_obat" class="form-control" required value="<?= htmlspecialchars($editData['nama_obat'] ?? '') ?>"></div>
                <div class="col-md-3"><label class="form-label">Harga</label><input type="number" name="harga" class="form-control" min="0" step="1" required value="<?= htmlspecialchars($editData['harga'] ?? '') ?>"></div>
                <div class="col-md-3"><label class="form-label">Stok</label><input type="number" name="stok" class="form-control" min="0" step="1" required value="<?= htmlspecialchars($editData['stok'] ?? '') ?>"></div>
            </div>
            <div class="mt-3 d-flex gap-2"><button type="submit" class="btn btn-primary">Simpan</button><?php if ($editData): ?><a href="obat.php" class="btn btn-secondary">Batal</a><?php endif; ?></div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3"><span class="fw-bold">Daftar Obat</span>
        <form method="GET" class="d-flex gap-2"><input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari obat..." value="<?= htmlspecialchars($cari) ?>"><button class="btn btn-sm btn-outline-primary">Cari</button><?php if ($cari !== ''): ?><a href="obat.php" class="btn btn-sm btn-outline-secondary">Reset</a><?php endif; ?></form>
    </div>
    <div class="card-body table-responsive"><table class="table table-striped table-hover align-middle">
        <thead class="table-light"><tr><th>Kode Obat</th><th>Nama Obat</th><th>Harga</th><th>Stok</th><th class="text-center">Aksi</th></tr></thead><tbody>
        <?php if ($obatList->num_rows > 0): while ($row = $obatList->fetch_assoc()): ?>
            <tr><td class="fw-bold"><?= htmlspecialchars($row['kode_obat']) ?></td><td><?= htmlspecialchars($row['nama_obat']) ?></td><td><?= rupiah($row['harga']) ?></td><td><?= (int)$row['stok'] ?></td><td class="text-center text-nowrap"><a href="obat.php?edit=<?= urlencode($row['kode_obat']) ?>" class="btn btn-sm btn-warning">Edit</a> <a href="obat.php?hapus=<?= urlencode($row['kode_obat']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus obat ini?')">Hapus</a></td></tr>
        <?php endwhile; else: ?><tr><td colspan="5" class="text-center text-muted py-3">Data obat tidak ditemukan.</td></tr><?php endif; ?>
        </tbody></table></div>
</div>
<?php require 'footer.php'; ?>
