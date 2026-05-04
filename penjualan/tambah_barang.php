<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(120deg, #e0eafc, #cfdef3);
            padding: 40px;
        }

        .container {
            background: #fff;
            padding: 25px;
            max-width: 500px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-top: 12px;
        }

        input {
            width: 100%;
            padding: 9px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #007bff;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 11px;
            background: #28a745;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1e7e34;
        }

        .back {
            display: block;
            margin-top: 15px;
            text-align: center;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Tambah Data Barang</h2>

        <form method="post">
            <label>Kode Barang</label>
            <input type="text" name="kode" required>

            <label>Nama Barang</label>
            <input type="text" name="nama" required>

            <label>Harga Jual</label>
            <input type="number" name="jual" required>

            <label>Harga Beli</label>
            <input type="number" name="beli" required>

            <label>Satuan</label>
            <input type="text" name="satuan" required>

            <label>Kategori</label>
            <input type="text" name="kategori" required>

            <button type="submit" name="simpan">Simpan</button>
        </form>

        <a href="master_barang.php" class="back">← Kembali ke Master Barang</a>
    </div>

    <?php
    if (isset($_POST['simpan'])) {
        mysqli_query($conn, "INSERT INTO master_barang VALUES(
        '$_POST[kode]',
        '$_POST[nama]',
        '$_POST[jual]',
        '$_POST[beli]',
        '$_POST[satuan]',
        '$_POST[kategori]'
    )");

        header("location:master_barang.php");
    }
    ?>
</body>

</html>