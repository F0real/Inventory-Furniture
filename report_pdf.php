<?php
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM inventaris ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Inventaris Adiku Furniture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; background-color: #fff; color: #000; }
        .img-report { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        @page { size: A4 landscape; margin: 15mm; }
        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            table, tr, td, th { break-inside: avoid; }
        }
    </style>
    <link href="assets/theme.css" rel="stylesheet">
</head>
<body class="p-4 report-page">

    <div class="no-print mb-4 d-flex justify-content-between align-items-center bg-light p-3 rounded border">
        <span class="text-muted small">Pilih <strong>Save as PDF</strong> atau <strong>Microsoft Print to PDF</strong> pada pilihan Printer/Destination.</span>
        <div>
            <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF</button>
            <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
    </div>

    <div class="text-center mb-4">
        <h4 class="fw-bold mb-1">LAPORAN DATA INVENTARIS ADIKU FURNITURE</h4>
        <p class="text-muted mb-0">
            Dicetak pada: <?= date('d-m-Y H:i'); ?> | Oleh: <?= htmlspecialchars($_SESSION['username']); ?>
        </p>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th class="text-center">No</th>
                <th>Kode</th>
                <th class="text-center">Foto</th>
                <th>Nama Furniture</th>
                <th>Kategori</th>
                <th>Material</th>
                <th class="text-center">Stok (Qty)</th>
                <th class="text-end">Harga Satuan</th>
                <th class="text-end">Total Harga</th>
                <th>Tgl Masuk</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_aset = 0;
            if (mysqli_num_rows($query) > 0):
                while ($row = mysqli_fetch_assoc($query)):
                    $subtotal = $row['stok'] * $row['harga'];
                    $total_aset += $subtotal;
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                <td class="text-center">
                    <img src="uploads/<?= htmlspecialchars($row['foto']); ?>" alt="Foto" class="img-report" onerror="this.style.display='none'">
                </td>
                <td><?= htmlspecialchars($row['nama_furniture']); ?></td>
                <td><?= htmlspecialchars($row['kategori']); ?></td>
                <td><?= htmlspecialchars($row['material']); ?></td>
                <td class="text-center"><?= $row['stok']; ?> unit</td>
                <td class="text-end">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td class="text-end fw-semibold">Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                <td><?= $row['tanggal_masuk']; ?></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="10" class="text-center">Belum ada data inventaris.</td></tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="table-light fw-bold">
                <td colspan="8" class="text-end">Total Estimasi Nilai Inventaris</td>
                <td colspan="2" class="text-end">Rp <?= number_format($total_aset, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>

    <script>
        window.onload = function() { window.print(); };
    </script>
</body>
</html>