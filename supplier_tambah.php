<?php include "config.php"; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $koneksi->real_escape_string($_POST['nama_supplier']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);
    $telepon = $koneksi->real_escape_string($_POST['telepon']);

    $koneksi->query("INSERT INTO supplier (nama_supplier, alamat, telepon) VALUES ('$nama', '$alamat', '$telepon')");
    header("Location: supplier.php?msg=ditambahkan");
    exit;
}
?>
<?php include "includes/header.php"; ?>

<h2 class="mb-4">Tambah Supplier</h2>
<form method="POST" class="bg-white p-4 shadow-sm rounded">
    <div class="mb-3">
        <label class="form-label">Nama Supplier</label>
        <input type="text" name="nama_supplier" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="2"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Telepon</label>
        <input type="text" name="telepon" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="supplier.php" class="btn btn-secondary">Batal</a>
</form>

<?php include "includes/footer.php"; ?>
