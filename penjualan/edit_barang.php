<?php
include 'koneksi.php';

// ambil kode barang
if (!isset($_GET['kode'])) {
    header("location: master_barang.php");
    exit;
}

$kode = $_GET['kode'];

// ambil data lama
$data = mysqli_query($conn, "SELECT * FROM master_barang WHERE kode_barang='$kode'");
$d = mysqli_fetch_assoc($data);

// jika tombol update ditekan
if (isset($_POST['update'])) {
    $nama     = $_POST['nama_barang'];
    $jual     = $_POST['harga_jual'];
    $beli     = $_POST['harga_beli'];
    $satuan   = $_POST['satuan'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn, "UPDATE master_barang SET
        nama_barang='$nama',
        harga_jual='$jual',
        harga_beli='$beli',
        satuan='$satuan',
        kategori='$kategori'
        WHERE kode_barang='$kode'
    ");

    header("location: master_barang.php");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 30px;
        }

        .container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
        }

        input,
        button {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }

        button {
            background: #28a745;
            color: white;
            border: none;
            margin-top: 15px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Edit Barang</h2>

        <form method="post">
            <label>Kode Barang</label>
            <input type="text" value="<?= $d['kode_barang']; ?>" disabled>

            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="<?= $d['nama_barang']; ?>" required>

            <label>Harga Jual</label>
            <input type="number" name="harga_jual" value="<?= $d['harga_jual']; ?>" required>

            <label>Harga Beli</label>
            <input type="number" name="harga_beli" value="<?= $d['harga_beli']; ?>" required>

            <label>Satuan</label>
            <input type="text" name="satuan" value="<?= $d['satuan']; ?>" required>

            <label>Kategori</label>
            <input type="text" name="kategori" value="<?= $d['kategori']; ?>" required>

            <button type="submit" name="update">Update</button>
            <a href="master_barang.php">Batal</a>
        </form>
    </div>

</body>

</html>