<?php
include '../config.php';
?>

<link rel="stylesheet" href="../style.css">

<div class="container">
<h2>Tambah Produk (Otomatis)</h2>

<form method="POST">
    Pilih Produk:<br>
    <select name="nama" required>
        <option value="Rok Rempel">Rok Rempel</option>
        <option value="Rok Pensil">Rok Pensil</option>
        <option value="Celana Jeans">Celana Jeans</option>
        <option value="Celana Kulot">Celana Kulot</option>
        <option value="Kemeja Garis">Kemeja Garis</option>
        <option value="Jaket">Jaket</option>
        <option value="Tas Selempang">Tas Selempang</option>
        <option value="Sepatu Converse">Sepatu Converse</option>
        <option value="Sepatu Flatshoese">Sepatu Flatshoese</option>
    </select><br><br>

    <button type="submit" name="save">Simpan</button>
</form>
</div>

<?php
// DATA PRODUK OTOMATIS
$produk_data = [
    'Rok Rempel' => ['harga' => 200000, 'foto' => 'https://image2url.com/images/1765366110173-95328105-90e6-48af-8336-011d0df20c8c.jpg'],
    'Rok Pensil' => ['harga' => 50000, 'foto' => 'https://image2url.com/images/1765366857544-5c76cdf4-6b3e-4e93-9c09-d40eb3f83f72.jpg'],
    'Celana Jeans' => ['harga' => 90000, 'foto' => 'https://image2url.com/images/1765367086940-5e8bc72d-2f2b-4298-85f3-b4b9f20f210e.jpg'],
    'Celana Kulot' => ['harga' => 850000, 'foto' => 'https://image2url.com/images/1765367188318-e672ae86-fe14-4530-8a56-e5bc6879b0df.jpg'],
    'Kemeja Garis' => ['harga' => 77000, 'foto' => 'https://image2url.com/images/1765367415285-4360f8bf-74ea-45a7-aa96-07551e40f479.jpg'],
    'Jaket' => ['harga' => 100000, 'foto' => 'https://image2url.com/images/1765367550887-df70119a-7db0-4ab1-87ad-7454675fa023.jpg'],
    'Tas Selempang' => ['harga' => 340000, 'foto' => 'https://image2url.com/images/1765370711671-70808f9f-ba76-4e14-bd0e-d6f913d24151.jpg'],
    'Sepatu Converse' => ['harga' => 962000, 'foto' => 'https://image2url.com/images/1765367789501-0d3d31ed-f849-40f7-b642-027448d8233e.jpg'],
    'Sepatu Flatshoese' => ['harga' => 68000, 'foto' => 'https://image2url.com/images/1765368093034-14c8700d-3b7b-4b93-97b5-0fb22d628b04.jpg'],
];

if(isset($_POST['save'])){
    $nama = $_POST['nama'];

    // Ambil harga & foto otomatis dari array
    $harga = $produk_data[$nama]['harga'];
    $foto  = $produk_data[$nama]['foto'];

    // Masukkan ke database
    mysqli_query($conn, "INSERT INTO produk (nama_produk, foto, harga) 
                         VALUES ('$nama', '$foto', '$harga')");

    // Redirect ke index
    header("Location: index.php");
}
?>
