<?php include "config.php"; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $koneksi->real_escape_string($_POST['nama_kategori']);
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi']);

    $koneksi->query("INSERT INTO kategori (nama_kategori, deskripsi) VALUES ('$nama', '$deskripsi')");
    header("Location: kategori.php?msg=ditambahkan");
    exit;
}
?>
<?php include "includes/header.php"; ?>

<h2 class="mb-4">Tambah Kategori</h2>
<form method="POST" class="bg-white p-4 shadow-sm rounded">
    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="kategori.php" class="btn btn-secondary">Batal</a>
</form>

<?php include "includes/footer.php"; ?>
