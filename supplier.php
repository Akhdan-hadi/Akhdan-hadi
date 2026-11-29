<?php include "config.php"; ?>
<?php
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $koneksi->query("DELETE FROM supplier WHERE id=$id");
    header("Location: supplier.php?msg=hapus");
    exit;
}
$data = $koneksi->query("SELECT * FROM supplier ORDER BY id DESC");
?>
<?php include "includes/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Supplier</h2>
    <a href="supplier_tambah.php" class="btn btn-primary">+ Tambah Supplier</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Data berhasil <?php echo htmlspecialchars($_GET['msg']); ?>!</div>
<?php endif; ?>

<table class="table table-bordered table-striped bg-white shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Supplier</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['nama_supplier']); ?></td>
            <td><?php echo htmlspecialchars($row['alamat']); ?></td>
            <td><?php echo htmlspecialchars($row['telepon']); ?></td>
            <td>
                <a href="supplier_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="supplier.php?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include "includes/footer.php"; ?>
