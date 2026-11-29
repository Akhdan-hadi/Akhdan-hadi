<?php include "config.php"; ?>
<?php
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $koneksi->query("DELETE FROM produk WHERE id=$id");
    header("Location: produk.php?msg=hapus");
    exit;
}

$sql = "SELECT produk.*, kategori.nama_kategori, supplier.nama_supplier
        FROM produk
        JOIN kategori ON produk.kategori_id = kategori.id
        JOIN supplier ON produk.supplier_id = supplier.id
        ORDER BY produk.id DESC";
$data = $koneksi->query($sql);
?>
<?php include "includes/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Produk</h2>
    <a href="produk_tambah.php" class="btn btn-primary">+ Tambah Produk</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Data berhasil <?php echo htmlspecialchars($_GET['msg']); ?>!</div>
<?php endif; ?>

<table class="table table-bordered table-striped bg-white shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Supplier</th>
            <th>Harga</th>
            <th>Stok</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
            <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
            <td><?php echo htmlspecialchars($row['nama_supplier']); ?></td>
            <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
            <td><?php echo $row['stok']; ?></td>
            <td>
                <a href="produk_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="produk.php?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include "includes/footer.php"; ?>
