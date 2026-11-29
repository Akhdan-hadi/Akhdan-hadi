<?php include "config.php"; ?>
<?php
$id = intval($_GET['id']);
$row = $koneksi->query("SELECT * FROM kategori WHERE id=$id")->fetch_assoc();

if (!$row) {
    header("Location: kategori.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $koneksi->real_escape_string($_POST['nama_kategori']);
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi']);

    $koneksi->query("UPDATE kategori SET nama_kategori='$nama', deskripsi='$deskripsi' WHERE id=$id");
    header("Location: kategori.php?msg=diupdate");
    exit;
}
?>
<?php include "includes/header.php"; ?>

<h2 class="mb-4">Edit Kategori</h2>
<form method="POST" class="bg-white p-4 shadow-sm rounded">
    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" value="<?php echo htmlspecialchars($row['nama_kategori']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3"><?php echo htmlspecialchars($row['deskripsi']); ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="kategori.php" class="btn btn-secondary">Batal</a>
</form>

<?php include "includes/footer.php"; ?>
