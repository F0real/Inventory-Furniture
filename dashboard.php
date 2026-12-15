<?php
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

//Statistik
$total_jenis   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM inventaris"))['total'] ?? 0;
$total_stok    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok) AS total FROM inventaris"))['total'] ?? 0;
$total_aset    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok * harga) AS total FROM inventaris"))['total'] ?? 0;
$total_menipis = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM inventaris WHERE stok <= 5"))['total'] ?? 0;
$q_terbaru     = mysqli_query($conn, "SELECT * FROM inventaris ORDER BY id DESC LIMIT 5");

include 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Dashboard Overview</h2>
    </div>
    <a href="index.php" class="btn btn-primary">Kelola Data Inventaris &rarr;</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white shadow-sm p-3">
            <div class="small text-uppercase opacity-75">Total katalog terdaftar</div>
            <h3 class="fw-bold my-1"><?= $total_jenis; ?> <span class="fs-6 fw-normal">Item</span></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white shadow-sm p-3">
            <div class="small text-uppercase opacity-75">Total Unit Stok</div>
            <h3 class="fw-bold my-1"><?= number_format($total_stok, 0, ',', '.'); ?> <span class="fs-6 fw-normal">Unit</span></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-info text-white shadow-sm p-3">
            <div class="small text-uppercase opacity-75">Estimasi Nilai Aset</div>
            <h4 class="fw-bold my-1">Rp <?= number_format($total_aset, 0, ',', '.'); ?></h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-dark shadow-sm p-3">
            <div class="small text-uppercase opacity-75">Stok yang Menipis (&le; 5)</div>
            <h3 class="fw-bold my-1"><?= $total_menipis; ?> <span class="fs-6 fw-normal">Item</span></h3>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-bold">Furniture Terbaru Ditambahkan</h5>
        <a href="report_pdf.php" target="_blank" class="btn btn-outline-success btn-sm">Cetak Laporan PDF</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Foto</th>
                    <th>Nama Furniture</th>
                    <th>Kategori</th>
                    <th>Material</th>
                    <th>Stok</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($q_terbaru) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($q_terbaru)): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode_barang']); ?></span></td>
                        <td><img src="uploads/<?= htmlspecialchars($row['foto']); ?>" alt="Foto" class="img-thumb" onerror="this.src='https://via.placeholder.com/45?text=No+Img'"></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama_furniture']); ?></td>
                        <td><?= htmlspecialchars($row['kategori']); ?></td>
                        <td><?= htmlspecialchars($row['material']); ?></td>
                        <td>
                            <?php if ($row['stok'] <= 5): ?>
                                <span class="badge bg-danger"><?= $row['stok']; ?> unit (Menipis)</span>
                            <?php else: ?>
                                <span class="badge bg-success"><?= $row['stok']; ?> unit</span>
                            <?php endif; ?>
                        </td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data inventaris.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>