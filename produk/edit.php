<?php include '../config.php'; ?>

<link rel="stylesheet" href="../style.css">

<?php
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<div class="container">
<h2>Edit Produk</h2>

<form method="POST">
    Nama Produk:
    <input type="text" name="nama" value="<?= $row['nama'] ?>"><br><br>

    Foto (URL):
    <input type="text" name="foto" value="<?= $row['foto'] ?>"><br><br>

    Harga:
    <input type="number" name="harga" value="<?= $row['harga'] ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>
</div>

<?php
if(isset($_POST['update'])){
    $nama  = $_POST['nama'];
    $foto  = $_POST['foto'];
    $harga = $_POST['harga'];

    mysqli_query($conn, "UPDATE produk SET nama='$nama', foto='$foto', harga=$harga WHERE id=$id");
    header("Location: index.php");
}
?>
