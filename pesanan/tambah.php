<?php
include '../config.php';
?>

<link rel="stylesheet" href="../style.css">

<div class="container">
<h2>Tambah Pesanan</h2>
<a href="index.php"><button>Kembali</button></a><br><br>

<form method="POST">
    Nama Pelanggan: <br>
    <input type="text" name="nama_pelanggan" required><br><br>

    Alamat: <br>
    <textarea name="alamat" required></textarea><br><br>

    Produk: <br>
    <select name="produk_id" required>
        <?php
        $produk = mysqli_query($conn, "SELECT * FROM produk");
        while($p = mysqli_fetch_assoc($produk)){
            echo "<option value='{$p['id']}'>{$p['nama_produk']} (Rp".number_format($p['harga']).")</option>";
        }
        ?>
    </select><br><br>

    Jumlah: <br>
    <input type="number" name="jumlah" value="1" min="1" required><br><br>

    <button type="submit" name="save">Simpan</button>
</form>
</div>

<?php
if(isset($_POST['save'])){
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $produk_id = $_POST['produk_id'];
    $jumlah = $_POST['jumlah'];

    // Ambil harga produk
    $produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga FROM produk WHERE id='$produk_id'"));
    $total = $produk['harga'] * $jumlah;

    // Simpan ke tabel pesanan
    mysqli_query($conn, "INSERT INTO pesanan (nama_pelanggan, alamat, produk_id, jumlah, total_harga) 
                         VALUES('$nama', '$alamat', '$produk_id', '$jumlah', '$total')");

    header("Location: index.php");
}
?>
