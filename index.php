<?php
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

//Tambah data
if (isset($_POST['tambah'])) {
    $kode     = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_furniture']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $material = mysqli_real_escape_string($conn, $_POST['material']);
    $stok     = (int) $_POST['stok'];
    $harga    = (float) $_POST['harga'];
    $tanggal  = $_POST['tanggal_masuk'];

    $ext       = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $foto_baru = time() . '_' . rand(100, 999) . '.' . $ext;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto_baru)) {
        mysqli_query($conn, "INSERT INTO inventaris (kode_barang, nama_furniture, kategori, material, stok, harga, tanggal_masuk, foto) 
                             VALUES ('$kode', '$nama', '$kategori', '$material', '$stok', '$harga', '$tanggal', '$foto_baru')");
        echo "<script>alert('Data furniture berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengunggah gambar!');</script>";
    }
}

//Edit data
if (isset($_POST['update'])) {
    $id        = (int) $_POST['id'];
    $kode      = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_furniture']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $material  = mysqli_real_escape_string($conn, $_POST['material']);
    $stok      = (int) $_POST['stok'];
    $harga     = (float) $_POST['harga'];
    $tanggal   = $_POST['tanggal_masuk'];
    $foto_lama = $_POST['foto_lama'];

    if ($_FILES['foto']['error'] === 0) {
        $ext       = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_baru = time() . '_' . rand(100, 999) . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto_baru);
        if ($foto_lama != 'default.jpg' && file_exists('uploads/' . $foto_lama)) {
            unlink('uploads/' . $foto_lama);
        }
    } else {
        $foto_baru = $foto_lama;
    }

    mysqli_query($conn, "UPDATE inventaris SET kode_barang='$kode', nama_furniture='$nama', kategori='$kategori', 
                         material='$material', stok='$stok', harga='$harga', tanggal_masuk='$tanggal', foto='$foto_baru' WHERE id=$id");
    echo "<script>alert('Data furniture berhasil diperbarui!'); window.location='index.php';</script>";
}

//Delete
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $d  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM inventaris WHERE id=$id"));
    if ($d['foto'] != 'default.jpg' && file_exists('uploads/' . $d['foto'])) {
        unlink('uploads/' . $d['foto']);
    }
    mysqli_query($conn, "DELETE FROM inventaris WHERE id=$id");
    echo "<script>alert('Data furniture berhasil dihapus!'); window.location='index.php';</script>";
}

//Search
$keyword = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$result  = mysqli_query($conn, "SELECT * FROM inventaris WHERE kode_barang LIKE '%$keyword%' OR nama_furniture LIKE '%$keyword%' 
                                OR kategori LIKE '%$keyword%' OR material LIKE '%$keyword%' ORDER BY id DESC");

include 'header.php';
?>

<h2 class="text-center mb-4">Data Furniture</h2>

<div class="card shadow-sm border-0 p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <button class="btn btn-info text-white fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Add Data</button>
            <a href="report_pdf.php" target="_blank" class="btn btn-success fw-semibold">Report Data (PDF)</a>
        </div>

        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari barang/material..." value="<?= htmlspecialchars($keyword); ?>">
            <button type="submit" class="btn btn-outline-primary">Search</button>
            <?php if ($keyword): ?>
                <a href="index.php" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Foto</th>
                    <th>Nama Furniture</th>
                    <th>Kategori</th>
                    <th>Material</th>
                    <th>Stok (Qty)</th>
                    <th>Harga Satuan</th>
                    <th>Total Harga</th>
                    <th>Tgl Masuk</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $grand_total = 0;
                if (mysqli_num_rows($result) > 0): 
                    while ($row = mysqli_fetch_assoc($result)): 
                        $total_harga = $row['stok'] * $row['harga'];
                        $grand_total += $total_harga;
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode_barang']); ?></span></td>
                    <td><img src="uploads/<?= htmlspecialchars($row['foto']); ?>" alt="Foto" class="img-thumb" onerror="this.src='https://via.placeholder.com/60?text=No+Img'"></td>
                    <td><?= htmlspecialchars($row['nama_furniture']); ?></td>
                    <td><?= htmlspecialchars($row['kategori']); ?></td>
                    <td><?= htmlspecialchars($row['material']); ?></td>
                    <td><?= $row['stok']; ?> unit</td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td class="fw-semibold text-primary">Rp <?= number_format($total_harga, 0, ',', '.'); ?></td>
                    <td><?= $row['tanggal_masuk']; ?></td>
                    <td>
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id']; ?>">Edit</button>
                        <a href="index.php?hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data <?= htmlspecialchars($row['nama_furniture']); ?>?')">Delete</a>
                    </td>
                </tr>

                <div class="modal fade" id="modalEdit<?= $row['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Data Furniture</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <input type="hidden" name="foto_lama" value="<?= $row['foto']; ?>">
                                    <div class="mb-2">
                                        <label class="form-label">Kode Barang</label>
                                        <input type="text" name="kode_barang" class="form-control" value="<?= htmlspecialchars($row['kode_barang']); ?>" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Nama Furniture</label>
                                        <input type="text" name="nama_furniture" class="form-control" value="<?= htmlspecialchars($row['nama_furniture']); ?>" required>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Kategori</label>
                                            <select name="kategori" class="form-select" required>
                                                <option value="Kursi" <?= $row['kategori']=='Kursi'?'selected':''; ?>>Kursi</option>
                                                <option value="Meja" <?= $row['kategori']=='Meja'?'selected':''; ?>>Meja</option>
                                                <option value="Lemari" <?= $row['kategori']=='Lemari'?'selected':''; ?>>Lemari</option>
                                                <option value="Sofa" <?= $row['kategori']=='Sofa'?'selected':''; ?>>Sofa</option>
                                                <option value="Rak" <?= $row['kategori']=='Rak'?'selected':''; ?>>Rak</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Material Utama</label>
                                            <input type="text" name="material" class="form-control" value="<?= htmlspecialchars($row['material']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Stok (Quantity)</label>
                                            <input type="number" name="stok" class="form-control" value="<?= $row['stok']; ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Harga Satuan (Rp)</label>
                                            <input type="number" name="harga" class="form-control" value="<?= $row['harga']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Tanggal Masuk</label>
                                        <input type="date" name="tanggal_masuk" class="form-control" value="<?= $row['tanggal_masuk']; ?>" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Ganti Foto (Opsional)</label>
                                        <input type="file" name="foto" class="form-control" accept="image/*">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <tr><td colspan="11" class="text-center text-muted">Belum ada data inventaris furniture.</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if ($grand_total > 0): ?>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="8" class="text-end">Total Keseluruhan Aset Inventaris:</td>
                    <td colspan="3" class="text-primary">Rp <?= number_format($grand_total, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Furniture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: FRN-003" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Furniture</label>
                        <input type="text" name="nama_furniture" class="form-control" placeholder="Contoh: Sofa L Minimalis" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="Kursi">Kursi</option>
                                <option value="Meja">Meja</option>
                                <option value="Lemari">Lemari</option>
                                <option value="Sofa">Sofa</option>
                                <option value="Rak">Rak</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Material Utama</label>
                            <input type="text" name="material" class="form-control" placeholder="Kayu Jati / Besi / Rotan" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Stok (Quantity)</label>
                            <input type="number" name="stok" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Harga Satuan (Rp)</label>
                            <input type="number" name="harga" class="form-control" min="0" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Upload Foto Furniture</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>