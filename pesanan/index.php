<?php include '../config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesanan</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Daftar Pesanan</h2>
<a href="tambah.php"><button>+ Tambah Pesanan</button></a><br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama Pelanggan</th>
    <th>Alamat</th>
    <th>Produk</th>
    <th>Jumlah</th>
    <th>Total Harga</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT pesanan.*, produk.nama_produk 
                             FROM pesanan 
                             LEFT JOIN produk ON pesanan.produk_id = produk.id");
$no = 1;
while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama_pelanggan'] ?></td>
    <td><?= $row['alamat'] ?></td>
    <td><?= $row['nama_produk'] ?></td>
    <td><?= $row['jumlah'] ?></td>
    <td>Rp<?= number_format($row['total_harga']) ?></td>
    <td><?= $row['tanggal_pesanan'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
</div>

</body>
</html>
