<?php include "config.php"; ?>
<?php
// Proses hapus data
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $koneksi->query("DELETE FROM kategori WHERE id=$id");
    header("Location: kategori.php?msg=hapus");
    exit;
}
$data = $koneksi->query("SELECT * FROM kategori ORDER BY id DESC");
?>
<?php include "includes/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Kategori</h2>
    <a href="kategori_tambah.php" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Data berhasil <?php echo htmlspecialchars($_GET['msg']); ?>!</div>
<?php endif; ?>

<table class="table table-bordered table-striped bg-white shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
            <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
            <td>
                <a href="kategori_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="kategori.php?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include "includes/footer.php"; ?>
