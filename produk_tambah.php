<?php include "config.php"; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama_produk']);
    $kategori_id = intval($_POST['kategori_id']);
    $supplier_id = intval($_POST['supplier_id']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);

    $stmt = $koneksi->prepare("INSERT INTO produk (nama_produk, kategori_id, supplier_id, harga, stok) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("siidi", $nama, $kategori_id, $supplier_id, $harga, $stok);
    $stmt->execute();

    header("Location: produk.php?msg=ditambahkan");
    exit;
}

$kategori_list = $koneksi->query("SELECT * FROM kategori ORDER BY nama_kategori");
$supplier_list = $koneksi->query("SELECT * FROM supplier ORDER BY nama_supplier");
?>
<?php include "includes/header.php"; ?>

<h2 class="mb-4">Tambah Produk</h2>
<form method="POST" class="bg-white p-4 shadow-sm rounded">
    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while ($k = $kategori_list->fetch_assoc()): ?>
                <option value="<?php echo $k['id']; ?>"><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Supplier</label>
        <select name="supplier_id" class="form-select" required>
            <option value="">-- Pilih Supplier --</option>
            <?php while ($s = $supplier_list->fetch_assoc()): ?>
                <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['nama_supplier']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" step="0.01" name="harga" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="produk.php" class="btn btn-secondary">Batal</a>
</form>

<?php include "includes/footer.php"; ?>
