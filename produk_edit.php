<?php include "config.php"; ?>
<?php
$id = intval($_GET['id']);
$row = $koneksi->query("SELECT * FROM produk WHERE id=$id")->fetch_assoc();

if (!$row) {
    header("Location: produk.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama_produk']);
    $kategori_id = intval($_POST['kategori_id']);
    $supplier_id = intval($_POST['supplier_id']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);

    $stmt = $koneksi->prepare("UPDATE produk SET nama_produk=?, kategori_id=?, supplier_id=?, harga=?, stok=? WHERE id=?");
    $stmt->bind_param("siidii", $nama, $kategori_id, $supplier_id, $harga, $stok, $id);
    $stmt->execute();

    header("Location: produk.php?msg=diupdate");
    exit;
}

$kategori_list = $koneksi->query("SELECT * FROM kategori ORDER BY nama_kategori");
$supplier_list = $koneksi->query("SELECT * FROM supplier ORDER BY nama_supplier");
?>
<?php include "includes/header.php"; ?>

<h2 class="mb-4">Edit Produk</h2>
<form method="POST" class="bg-white p-4 shadow-sm rounded">
    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" value="<?php echo htmlspecialchars($row['nama_produk']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori_id" class="form-select" required>
            <?php while ($k = $kategori_list->fetch_assoc()): ?>
                <option value="<?php echo $k['id']; ?>" <?php echo ($k['id'] == $row['kategori_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($k['nama_kategori']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Supplier</label>
        <select name="supplier_id" class="form-select" required>
            <?php while ($s = $supplier_list->fetch_assoc()): ?>
                <option value="<?php echo $s['id']; ?>" <?php echo ($s['id'] == $row['supplier_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($s['nama_supplier']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" step="0.01" name="harga" class="form-control" value="<?php echo $row['harga']; ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" value="<?php echo $row['stok']; ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="produk.php" class="btn btn-secondary">Batal</a>
</form>

<?php include "includes/footer.php"; ?>
