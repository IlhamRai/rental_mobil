<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Barang</title>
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
        }

        .container {
            background: #fff;
            padding: 35px;
            border-radius: 16px;
            max-width: 1200px;
            margin: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        h2 {
            color: #2d3748;
            font-size: 28px;
            font-weight: 600;
        }

        .btn-tambah {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-tambah:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .btn-tambah::before {
            content: '+';
            font-size: 20px;
            font-weight: bold;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        table th {
            color: white;
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
        }

        table tbody tr:hover {
            background: #f8f9ff;
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        table td {
            padding: 14px 16px;
            color: #4a5568;
            font-size: 14px;
        }

        table td:first-child {
            font-weight: 600;
            color: #667eea;
        }

        .aksi {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .aksi a {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            color: white;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .edit {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            box-shadow: 0 2px 8px rgba(72, 187, 120, 0.3);
        }

        .edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(72, 187, 120, 0.5);
        }

        .hapus {
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            box-shadow: 0 2px 8px rgba(245, 101, 101, 0.3);
        }

        .hapus:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 101, 101, 0.5);
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            background: #edf2f7;
            color: #4a5568;
        }

        .harga {
            font-weight: 600;
            color: #2d3748;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            table th,
            table td {
                padding: 10px 8px;
                font-size: 12px;
            }

            .aksi {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>📦 Data Master Barang</h2>
            <a href="tambah_barang.php" class="btn-tambah">Tambah Barang</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Harga Jual</th>
                        <th>Harga Beli</th>
                        <th>Satuan</th>
                        <th>Kategori</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = mysqli_query($conn, "SELECT * FROM master_barang");
                    while ($d = mysqli_fetch_array($data)) {
                    ?>
                        <tr>
                            <td><?= $d['kode_barang']; ?></td>
                            <td><?= $d['nama_barang']; ?></td>
                            <td class="harga">Rp <?= number_format($d['harga_jual'], 0, ',', '.'); ?></td>
                            <td class="harga">Rp <?= number_format($d['harga_beli'], 0, ',', '.'); ?></td>
                            <td><span class="badge"><?= $d['satuan']; ?></span></td>
                            <td><?= $d['kategori']; ?></td>
                            <td>
                                <div class="aksi">
                                    <a class="edit" href="edit_barang.php?kode=<?= $d['kode_barang']; ?>">✏️ Edit</a>
                                    <a class="hapus" href="hapus_barang.php?kode=<?= $d['kode_barang']; ?>"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>