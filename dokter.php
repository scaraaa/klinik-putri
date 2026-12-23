<?php
require 'config.php';
require 'auth.php';
$error = '';

// Simpan / Update Data Dokter.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_dokter = trim($_POST['nama_dokter'] ?? '');
    $spesialis = trim($_POST['spesialis'] ?? '');
    $tarif = (float)($_POST['tarif'] ?? 0);
    $mode = $_POST['mode'] ?? 'tambah';
    try {
        if ($mode === 'edit') {
            $kode_dokter = trim($_POST['kode_dokter'] ?? '');
            $stmt = $conn->prepare("UPDATE dokter SET nama_dokter=?, spesialis=?, tarif=? WHERE kode_dokter=?");
            $stmt->bind_param("ssds", $nama_dokter, $spesialis, $tarif, $kode_dokter);
        } else {
            $kode_dokter = generateKodeMaster($conn, 'dokter', 'kode_dokter', 'Dr-');
            $stmt = $conn->prepare("INSERT INTO dokter (kode_dokter, nama_dokter, spesialis, tarif) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssd", $kode_dokter, $nama_dokter, $spesialis, $tarif);
        }
        $stmt->execute();
        header("Location: dokter.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = "Gagal menyimpan data dokter. " . $e->getMessage();
    }
}

// Hapus Data Dokter.
if (isset($_GET['hapus'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM dokter WHERE kode_dokter=?");
        $stmt->bind_param("s", $_GET['hapus']);
        $stmt->execute();
        header("Location: dokter.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = "Dokter tidak dapat dihapus karena sudah digunakan pada data kwitansi.";
    }
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM dokter WHERE kode_dokter=?");
    $stmt->bind_param("s", $_GET['edit']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $stmtList = $conn->prepare("SELECT * FROM dokter WHERE kode_dokter LIKE ? OR nama_dokter LIKE ? OR spesialis LIKE ? ORDER BY kode_dokter ASC");
    $like = "%$cari%";
    $stmtList->bind_param("sss", $like, $like, $like);
    $stmtList->execute();
    $dokterList = $stmtList->get_result();
} else {
    $dokterList = $conn->query("SELECT * FROM dokter ORDER BY kode_dokter ASC");
}
$nextKodeDokter = generateKodeMaster($conn, 'dokter', 'kode_dokter', 'Dr-');
require 'header.php';
?>
<h4 class="mb-3 fw-bold">Master Dokter</h4>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold"><?= $editData ? 'Edit Data Dokter' : 'Tambah Data Dokter' ?></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="mode" value="<?= $editData ? 'edit' : 'tambah' ?>">
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Kode Dokter (Otomatis)</label><input type="text" name="kode_dokter" class="form-control bg-light" readonly value="<?= htmlspecialchars($editData['kode_dokter'] ?? $nextKodeDokter) ?>"></div>
                <div class="col-md-3"><label class="form-label">Nama Dokter</label><input type="text" name="nama_dokter" class="form-control" required value="<?= htmlspecialchars($editData['nama_dokter'] ?? '') ?>"></div>
                <div class="col-md-3"><label class="form-label">Spesialis</label><input type="text" name="spesialis" class="form-control" required value="<?= htmlspecialchars($editData['spesialis'] ?? '') ?>"></div>
                <div class="col-md-3"><label class="form-label">Tarif</label><input type="number" name="tarif" class="form-control" min="0" step="1" required value="<?= htmlspecialchars($editData['tarif'] ?? '') ?>"></div>
            </div>
            <div class="mt-3 d-flex gap-2"><button type="submit" class="btn btn-primary">Simpan</button><?php if ($editData): ?><a href="dokter.php" class="btn btn-secondary">Batal</a><?php endif; ?></div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3"><span class="fw-bold">Daftar Dokter</span>
        <form method="GET" class="d-flex gap-2"><input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari dokter..." value="<?= htmlspecialchars($cari) ?>"><button class="btn btn-sm btn-outline-primary">Cari</button><?php if ($cari !== ''): ?><a href="dokter.php" class="btn btn-sm btn-outline-secondary">Reset</a><?php endif; ?></form>
    </div>
    <div class="card-body table-responsive"><table class="table table-striped table-hover align-middle">
        <thead class="table-light"><tr><th>Kode Dokter</th><th>Nama Dokter</th><th>Spesialis</th><th>Tarif</th><th class="text-center">Aksi</th></tr></thead><tbody>
        <?php if ($dokterList->num_rows > 0): while ($row = $dokterList->fetch_assoc()): ?>
            <tr><td class="fw-bold"><?= htmlspecialchars($row['kode_dokter']) ?></td><td><?= htmlspecialchars($row['nama_dokter']) ?></td><td><?= htmlspecialchars($row['spesialis']) ?></td><td><?= rupiah($row['tarif']) ?></td><td class="text-center text-nowrap"><a href="dokter.php?edit=<?= urlencode($row['kode_dokter']) ?>" class="btn btn-sm btn-warning">Edit</a> <a href="dokter.php?hapus=<?= urlencode($row['kode_dokter']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus dokter ini?')">Hapus</a></td></tr>
        <?php endwhile; else: ?><tr><td colspan="5" class="text-center text-muted py-3">Data dokter tidak ditemukan.</td></tr><?php endif; ?>
        </tbody></table></div>
</div>
<?php require 'footer.php'; ?>
