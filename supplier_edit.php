<?php include "config.php"; ?>
<?php
$id = intval($_GET['id']);
$row = $koneksi->query("SELECT * FROM supplier WHERE id=$id")->fetch_assoc();

if (!$row) {
    header("Location: supplier.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $koneksi->real_escape_string($_POST['nama_supplier']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);
    $telepon = $koneksi->real_escape_string($_POST['telepon']);

    $koneksi->query("UPDATE supplier SET nama_supplier='$nama', alamat='$alamat', telepon='$telepon' WHERE id=$id");
    header("Location: supplier.php?msg=diupdate");
    exit;
}
?>
<?php include "includes/header.php"; ?>

<h2 class="mb-4">Edit Supplier</h2>
<form method="POST" class="bg-white p-4 shadow-sm rounded">
    <div class="mb-3">
        <label class="form-label">Nama Supplier</label>
        <input type="text" name="nama_supplier" class="form-control" value="<?php echo htmlspecialchars($row['nama_supplier']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="2"><?php echo htmlspecialchars($row['alamat']); ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Telepon</label>
        <input type="text" name="telepon" class="form-control" value="<?php echo htmlspecialchars($row['telepon']); ?>">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="supplier.php" class="btn btn-secondary">Batal</a>
</form>

<?php include "includes/footer.php"; ?>
