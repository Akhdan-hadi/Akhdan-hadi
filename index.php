<?php include "config.php"; ?>
<?php include "includes/header.php"; ?>

<?php
$total_kategori = $koneksi->query("SELECT COUNT(*) AS jml FROM kategori")->fetch_assoc()['jml'];
$total_supplier = $koneksi->query("SELECT COUNT(*) AS jml FROM supplier")->fetch_assoc()['jml'];
$total_produk   = $koneksi->query("SELECT COUNT(*) AS jml FROM produk")->fetch_assoc()['jml'];
?>

<h2 class="mb-4">Dashboard</h2>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card text-white bg-primary shadow">
            <div class="card-body">
                <h5 class="card-title">Kategori</h5>
                <p class="display-6"><?php echo $total_kategori; ?></p>
                <a href="kategori.php" class="text-white">Kelola Kategori &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success shadow">
            <div class="card-body">
                <h5 class="card-title">Supplier</h5>
                <p class="display-6"><?php echo $total_supplier; ?></p>
                <a href="supplier.php" class="text-white">Kelola Supplier &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning shadow">
            <div class="card-body">
                <h5 class="card-title">Produk</h5>
                <p class="display-6"><?php echo $total_produk; ?></p>
                <a href="produk.php" class="text-white">Kelola Produk &rarr;</a>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
