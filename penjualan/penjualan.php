<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Penjualan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: #ffffff;
            max-width: 550px;
            width: 100%;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2d3748;
            font-size: 28px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4a5568;
            font-size: 14px;
        }

        input,
        select {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f7fafc;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        select {
            cursor: pointer;
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        button:active {
            transform: translateY(0);
        }

        .success {
            margin-top: 25px;
            padding: 16px;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: #ffffff;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(72, 187, 120, 0.3);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .total {
            margin-top: 10px;
            font-size: 18px;
            font-weight: 700;
            padding-top: 10px;
            border-top: 2px solid rgba(255, 255, 255, 0.3);
        }

        /* Responsive */
        @media (max-width: 600px) {
            .container {
                padding: 25px;
            }

            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>💳 Transaksi Penjualan</h2>

        <form method="post">
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tgl" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label>No Faktur</label>
                <input type="text" name="faktur" placeholder="Masukkan nomor faktur" required>
            </div>

            <div class="form-group">
                <label>Nama Konsumen</label>
                <input type="text" name="konsumen" placeholder="Masukkan nama konsumen" required>
            </div>

            <div class="form-group">
                <label>Barang</label>
                <select name="kode" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php
                    $barang = mysqli_query($conn, "SELECT * FROM master_barang ORDER BY nama_barang");
                    while ($b = mysqli_fetch_array($barang)) {
                        echo "<option value='" . htmlspecialchars($b['kode_barang']) . "-" . htmlspecialchars($b['harga_jual']) . "'>
                            " . htmlspecialchars($b['nama_barang']) . " (Rp " . number_format($b['harga_jual'], 0, ',', '.') . ")
                          </option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" min="1" value="1" placeholder="Masukkan jumlah" required>
            </div>

            <button type="submit" name="simpan">💾 Simpan Transaksi</button>
        </form>

        <?php
        if (isset($_POST['simpan'])) {
            // Sanitasi input
            $tgl = mysqli_real_escape_string($conn, $_POST['tgl']);
            $faktur = mysqli_real_escape_string($conn, $_POST['faktur']);
            $konsumen = mysqli_real_escape_string($conn, $_POST['konsumen']);
            $jumlah = (int)$_POST['jumlah'];

            $exp = explode("-", $_POST['kode']);
            $kode = mysqli_real_escape_string($conn, $exp[0]);
            $harga = (float)$exp[1];
            $total = $jumlah * $harga;

            $query = "INSERT INTO penjualan VALUES(
                null,
                '$tgl',
                '$faktur',
                '$konsumen',
                '$kode',
                '$jumlah',
                '$harga',
                '$total'
            )";

            if (mysqli_query($conn, $query)) {
                echo "<div class='success'>
                    ✅ Transaksi berhasil disimpan
                    <div class='total'>Total: Rp " . number_format($total, 0, ',', '.') . "</div>
                  </div>";
            }
        }
        ?>
    </div>
</body>

</html>