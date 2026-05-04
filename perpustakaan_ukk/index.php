<?php
session_start();
$conn = mysqli_connect("localhost","root","","perpustakaan_ukk");

// ================= LOGIN =================
if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $cek = mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($cek) > 0){
        $d = mysqli_fetch_assoc($cek);
        $_SESSION['login'] = true;
        $_SESSION['role'] = $d['role'];
    } else {
        $error = "Login gagal!";
    }
}

// ================= LOGOUT =================
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php");
}

// ================= TAMBAH BUKU =================
if(isset($_POST['tambah_buku'])){
    mysqli_query($conn,"INSERT INTO buku (judul,penulis,stok)
    VALUES ('$_POST[judul]','$_POST[penulis]','$_POST[stok]')");
}

// ================= TAMBAH ANGGOTA =================
if(isset($_POST['tambah_anggota'])){
    mysqli_query($conn,"INSERT INTO anggota (nama,kelas)
    VALUES ('$_POST[nama]','$_POST[kelas]')");
}

// ================= PINJAM =================
if(isset($_POST['pinjam'])){
    mysqli_query($conn,"INSERT INTO transaksi 
    (id_buku,id_anggota,tanggal_pinjam,status)
    VALUES ('$_POST[buku]','$_POST[anggota]',NOW(),'pinjam')");
}

// ================= KEMBALI =================
if(isset($_GET['kembali'])){
    mysqli_query($conn,"UPDATE transaksi 
    SET status='kembali', tanggal_kembali=NOW() 
    WHERE id_transaksi='$_GET[id]'");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Perpustakaan UKK</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="container mx-auto p-6">

<?php if(!isset($_SESSION['login'])){ ?>

<!-- LOGIN -->
<div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>

    <?php if(isset($error)){ ?>
        <p class="text-red-500"><?= $error ?></p>
    <?php } ?>

    <form method="POST" class="space-y-3">
        <input type="text" name="username" placeholder="Username"
        class="w-full border p-2 rounded">

        <input type="password" name="password" placeholder="Password"
        class="w-full border p-2 rounded">

        <button name="login"
        class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">
        Login
        </button>
    </form>
</div>

<?php } else { ?>

<!-- NAVBAR -->
<div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-bold">Perpustakaan UKK</h1>
    <a href="?logout=true" class="bg-red-500 text-white px-4 py-2 rounded">Logout</a>
</div>

<?php if($_SESSION['role']=='admin'){ ?>

<!-- ADMIN -->
<h2 class="text-lg font-semibold mb-2">Dashboard Admin</h2>

<div class="grid md:grid-cols-2 gap-6">

<!-- TAMBAH BUKU -->
<div class="bg-white p-4 rounded shadow">
<h3 class="font-bold mb-2">Tambah Buku</h3>
<form method="POST" class="space-y-2">
<input type="text" name="judul" placeholder="Judul" class="w-full border p-2 rounded">
<input type="text" name="penulis" placeholder="Penulis" class="w-full border p-2 rounded">
<input type="number" name="stok" placeholder="Stok" class="w-full border p-2 rounded">
<button name="tambah_buku" class="bg-green-500 text-white px-3 py-2 rounded">Tambah</button>
</form>
</div>

<!-- TAMBAH ANGGOTA -->
<div class="bg-white p-4 rounded shadow">
<h3 class="font-bold mb-2">Tambah Anggota</h3>
<form method="POST" class="space-y-2">
<input type="text" name="nama" placeholder="Nama" class="w-full border p-2 rounded">
<input type="text" name="kelas" placeholder="Kelas" class="w-full border p-2 rounded">
<button name="tambah_anggota" class="bg-green-500 text-white px-3 py-2 rounded">Tambah</button>
</form
</div>

</div>

<!-- DATA BUKU -->
<div class="bg-white p-4 rounded shadow mt-6">
<h3 class="font-bold mb-2">Data Buku</h3>
<table class="w-full border">
<tr class="bg-gray-200">
<th>No</th><th>Judul</th><th>Penulis</th><th>Stok</th>
</tr>
<?php
$data = mysqli_query($conn,"SELECT * FROM buku");
$no=1;
while($d=mysqli_fetch_array($data)){
?>
<tr class="text-center border">
<td><?= $no++ ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['penulis'] ?></td>
<td><?= $d['stok'] ?></td>
</tr>
<?php } ?>
</table>
</div>

<!-- DATA ANGGOTA -->
<div class="bg-white p-4 rounded shadow mt-6">
<h3 class="font-bold mb-2">Data Anggota</h3>
<table class="w-full border">
<tr class="bg-gray-200">
<th>No</th><th>Nama</th><th>Kelas</th>
</tr>
<?php
$data = mysqli_query($conn,"SELECT * FROM anggota");
$no=1;
while($d=mysqli_fetch_array($data)){
?>
<tr class="text-center border">
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['kelas'] ?></td>
</tr>
<?php } ?>
</table>
</div>

<!-- TRANSAKSI -->
<div class="bg-white p-4 rounded shadow mt-6">
<h3 class="font-bold mb-2">Data Transaksi</h3>
<table class="w-full border">
<tr class="bg-gray-200">
<th>No</th><th>Buku</th><th>Anggota</th><th>Status</th><th>Aksi</th>
</tr>
<?php
$data = mysqli_query($conn,"
SELECT transaksi.*, buku.judul, anggota.nama 
FROM transaksi 
JOIN buku ON transaksi.id_buku=buku.id_buku
JOIN anggota ON transaksi.id_anggota=anggota.id_anggota
");
$no=1;
while($d=mysqli_fetch_array($data)){
?>
<tr class="text-center border">
<td><?= $no++ ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['status'] ?></td>
<td>
<?php if($d['status']=='pinjam'){ ?>
<a href="?kembali=true&id=<?= $d['id_transaksi'] ?>"
class="bg-blue-500 text-white px-2 py-1 rounded">Kembalikan</a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>
</div>

<?php } else { ?>

<!-- USER -->
<h2 class="text-lg font-semibold mb-2">Dashboard User</h2>

<div class="bg-white p-4 rounded shadow">
<h3 class="font-bold mb-2">Pinjam Buku</h3>
<form method="POST" class="space-y-2">

<select name="buku" class="w-full border p-2 rounded">
<?php
$buku = mysqli_query($conn,"SELECT * FROM buku");
while($b=mysqli_fetch_array($buku)){
echo "<option value='$b[id_buku]'>$b[judul]</option>";
}
?>
</select>

<select name="anggota" class="w-full border p-2 rounded">
<?php
$anggota = mysqli_query($conn,"SELECT * FROM anggota");
while($a=mysqli_fetch_array($anggota)){
echo "<option value='$a[id_anggota]'>$a[nama]</option>";
}
?>
</select>

<button name="pinjam"
class="bg-blue-500 text-white px-3 py-2 rounded">Pinjam</button>

</form>
</div>

<!-- RIWAYAT -->
<div class="bg-white p-4 rounded shadow mt-6">
<h3 class="font-bold mb-2">Riwayat</h3>
<table class="w-full border">
<tr class="bg-gray-200">
<th>No</th><th>Buku</th><th>Status</th>
</tr>
<?php
$data = mysqli_query($conn,"
SELECT transaksi.*, buku.judul 
FROM transaksi 
JOIN buku ON transaksi.id_buku=buku.id_buku
");
$no=1;
while($d=mysqli_fetch_array($data)){
?>
<tr class="text-center border">
<td><?= $no++ ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['status'] ?></td>
</tr>
<?php } ?>
</table>
</div>

<?php } ?>

<?php } ?>

</div>
</body>
</html>