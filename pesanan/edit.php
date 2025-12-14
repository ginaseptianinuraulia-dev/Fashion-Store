<?php
include '../config.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pesanan WHERE id='$id'"));
?>

<link rel="stylesheet" href="../style.css">

<div class="container">
<h2>Edit Pesanan</h2>
<a href="index.php"><button>Kembali</button></a><br><br>

<form method="POST">
    Nama Pelanggan: <br>
    <input type="text" name="nama_pelanggan" value="<?= $data['nama_pelanggan'] ?>" required><br><br>

    Alamat: <br>
    <textarea name="alamat" required><?= $data['alamat'] ?></textarea><br><br>

    Jumlah: <br>
    <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" min="1" required><br><br>

    Produk: <br>
    <select name="produk_id" required>
        <?php
        $produk_list = mysqli_query($conn, "SELECT * FROM produk");
        while($p = mysqli_fetch_assoc($produk_list)){
            $sel = ($p['id'] == $data['produk_id']) ? "selected" : "";
            echo "<option value='{$p['id']}' $sel>{$p['nama_produk']} (Rp".number_format($p['harga']).")</option>";
        }
        ?>
    </select><br><br>

    <button type="submit" name="update">Update</button>
</form>
</div>

<?php
if(isset($_POST['update'])){
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $produk_id = $_POST['produk_id'];
    $jumlah = $_POST['jumlah'];

    // Ambil harga produk terbaru
    $produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga FROM produk WHERE id='$produk_id'"));
    $total = $produk['harga'] * $jumlah;

    mysqli_query($conn, "UPDATE pesanan SET 
                         nama_pelanggan='$nama', 
                         alamat='$alamat', 
                         produk_id='$produk_id', 
                         jumlah='$jumlah',
                         total_harga='$total'
                         WHERE id='$id'");
    header("Location: index.php");
}
?>
