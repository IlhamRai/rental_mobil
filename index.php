<?php
session_start();
$conn = mysqli_connect("localhost","root","","rental_mobil");

// ================= LOGIN =================
if(isset($_POST['login'])){
    $u=$_POST['username'];
    $p=$_POST['password'];

    $cek=mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($cek)>0){
        $_SESSION['login']=true;
    }
}

// ================= LOGOUT =================
if(isset($_GET['logout'])){
    session_destroy();
    header("Location:index.php");
}

// ================= BELUM LOGIN =================
if(!isset($_SESSION['login'])){
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rental Mobil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-500 to-blue-700">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl p-8 w-full max-w-md transform transition-all duration-300 hover:scale-105">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 rounded-full mb-4">
                    <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">Selamat Datang</h2>
                <p class="text-gray-500 mt-2">Silakan login untuk melanjutkan</p>
            </div>
            <form method="POST" class="space-y-4">.
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Username</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <input name="username" type="text" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="Masukkan username" required>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Password</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <input name="password" type="password" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="Masukkan password" required>
                    </div>
                </div>
                <button name="login" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Masuk
                </button>
            </form>
        </div>
    </div>
</body>
</html>
<?php exit; }

// ================= TAMBAH =================
if(isset($_POST['tambah_jenis'])){
mysqli_query($conn,"INSERT INTO jenis_mobil VALUES('$_POST[id]','$_POST[nama]','$_POST[harga]','tersedia')");
}

if(isset($_POST['tambah_pelanggan'])){
mysqli_query($conn,"INSERT INTO pelanggan VALUES('$_POST[id]','$_POST[nama]','$_POST[alamat]','$_POST[hp]')");
}

// ================= UPDATE =================
if(isset($_POST['update_jenis'])){
mysqli_query($conn,"UPDATE jenis_mobil SET
nama_jenis='$_POST[nama]',
harga_sewa='$_POST[harga]'
WHERE id_jenis='$_POST[id]'");
}

if(isset($_POST['update_pelanggan'])){
mysqli_query($conn,"UPDATE pelanggan SET
nama='$_POST[nama]',
alamat='$_POST[alamat]',
no_hp='$_POST[hp]'
WHERE id_pelanggan='$_POST[id]'");
}

// ================= HAPUS =================
if(isset($_GET['hapus_jenis'])){
mysqli_query($conn,"DELETE FROM jenis_mobil WHERE id_jenis='$_GET[id]'");
}

if(isset($_GET['hapus_pelanggan'])){
mysqli_query($conn,"DELETE FROM pelanggan WHERE id_pelanggan='$_GET[id]'");
}

// ================= TRANSAKSI =================
if(isset($_POST['pinjam'])){
$id=$_POST['mobil'];
$q=mysqli_query($conn,"SELECT * FROM jenis_mobil WHERE id_jenis='$id'");
$d=mysqli_fetch_assoc($q);

$t1=strtotime($_POST['tgl1']);
$t2=strtotime($_POST['tgl2']);
$lama=($t2-$t1)/86400;

$denda=0;
if($lama>3){ $denda=50000; }

$total=($lama*$d['harga_sewa'])+$denda;

mysqli_query($conn,"INSERT INTO peminjaman VALUES(
'$_POST[id_pinjam]',
'$_POST[pelanggan]',
'$id',
'$_POST[tgl1]',
'$_POST[tgl2]',
'$total',
'dipinjam'
)");

mysqli_query($conn,"UPDATE jenis_mobil SET status='dipinjam' WHERE id_jenis='$id'");
}

// ================= KEMBALIKAN =================
if(isset($_GET['kembali'])){
$id=$_GET['id'];

$q=mysqli_query($conn,"SELECT * FROM peminjaman WHERE id_peminjaman='$id'");
$d=mysqli_fetch_assoc($q);

mysqli_query($conn,"UPDATE peminjaman SET status='kembali' WHERE id_peminjaman='$id'");
mysqli_query($conn,"UPDATE jenis_mobil SET status='tersedia' WHERE id_jenis='$d[id_jenis]'");
}

// ================= NAV =================
$page=isset($_GET['page'])?$_GET['page']:'dashboard';
$cari=isset($_GET['cari'])?$_GET['cari']:'';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Rental Mobil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, rgba(14,165,233,0.12), transparent 30%),
                        linear-gradient(180deg, #f8fafc 0%, #e2e8f0 35%, #f8fafc 100%);
            color: #0f172a;
            min-height: 100vh;
        }
        .sidebar-item {
            transition: transform .25s ease, background-color .25s ease, color .25s ease;
        }
        .sidebar-item:hover {
            transform: translateX(6px);
        }
        .card-hover {
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 25px 40px -20px rgba(15,23,42,0.25);
        }
        .btn-action {
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .btn-action:hover {
            transform: scale(1.04);
            box-shadow: 0 10px 24px rgba(15,23,42,.12);
        }
        .page-header {
            position: sticky;
            top: 0;
            z-index: 10;
            backdrop-filter: blur(14px);
            background: rgba(255,255,255,.88);
            border: 1px solid rgba(148,163,184,.18);
        }
        .section-card {
            background: rgba(255,255,255,.92);
            border: 1px solid rgba(148,163,184,.16);
        }
        .table-custom th,
        .table-custom td {
            padding: 1rem 1.25rem;
        }
        .table-custom thead th {
            background: #f8fafc;
            color: #334155;
        }
        .table-custom tbody tr:hover {
            background: #f8fafc;
        }
        .input-base {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 1rem;
            padding: .95rem 1rem;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .input-base:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(59,130,246,.12);
        }
    </style>
</head>
<body>

<div class="flex">

<!-- SIDEBAR ELEGANT -->
<div class="w-72 bg-gradient-to-b from-blue-800 to-blue-900 text-white min-h-screen p-6 shadow-2xl">
    <div class="mb-10 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-white/10 rounded-2xl mb-4 backdrop-blur">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
            </svg>
        </div>
        <h2 class="text-2xl font-bold">Rental Mobil</h2>
        <p class="text-blue-200 text-sm mt-1">Administration Panel</p>
    </div>
    
    <nav class="space-y-2">
        <a href="?page=dashboard" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all <?= $page=='dashboard'?'bg-white/20 shadow-lg':'' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="font-medium">Dashboard</span>
        </a>
        <a href="?page=jenis" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all <?= $page=='jenis'?'bg-white/20 shadow-lg':'' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            <span class="font-medium">Jenis Mobil</span>
        </a>
        <a href="?page=pelanggan" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all <?= $page=='pelanggan'?'bg-white/20 shadow-lg':'' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span class="font-medium">Pelanggan</span>
        </a>
        <a href="?page=transaksi" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all <?= $page=='transaksi'?'bg-white/20 shadow-lg':'' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
            </svg>
            <span class="font-medium">Transaksi</span>
        </a>
        <a href="?page=laporan" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all <?= $page=='laporan'?'bg-white/20 shadow-lg':'' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span class="font-medium">Laporan</span>
        </a>
        <div class="pt-6 mt-6 border-t border-white/20">
            <a href="?logout=true" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-red-500/20 transition-all text-red-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span class="font-medium">Logout</span>
            </a>
        </div>
    </nav>
</div>

<!-- CONTENT -->
<div class="flex-1 p-8 min-h-screen">
    <div class="page-header rounded-[1.75rem] mb-8 p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.24em] text-sky-600 font-semibold">Sistem Rental Mobil</p>
                <h1 class="text-3xl font-bold text-slate-900">Panel Admin</h1>
                <p class="mt-2 text-slate-600 max-w-2xl">Kelola data jenis mobil, pelanggan, transaksi, dan laporan dengan antarmuka yang lebih bersih dan responsif.</p>
            </div>
            <div class="inline-flex items-center gap-2 rounded-full bg-sky-100 px-4 py-2 text-sky-700 font-semibold shadow-sm">
                <span class="h-3 w-3 rounded-full bg-sky-600"></span>
                UI Modern dan Jelas
            </div>
        </div>
    </div>

<?php if($page=='dashboard'){ ?>
<div class="section-card rounded-[2rem] shadow-[0_30px_80px_-50px_rgba(15,23,42,0.2)] p-8 card-hover">
    <div class="flex items-center space-x-3 mb-6">
        <div class="p-3 bg-blue-100 rounded-xl">
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    </div>
    <p class="text-gray-600 text-lg">Selamat datang di Sistem Rental Mobil</p>
    <div class="mt-6 grid grid-cols-3 gap-4">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white">
            <p class="text-sm">Total Jenis Mobil</p>
            <p class="text-2xl font-bold"><?= mysqli_num_rows(mysqli_query($conn,"SELECT * FROM jenis_mobil")) ?></p>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white">
            <p class="text-sm">Total Pelanggan</p>
            <p class="text-2xl font-bold"><?= mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pelanggan")) ?></p>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-4 text-white">
            <p class="text-sm">Total Transaksi</p>
            <p class="text-2xl font-bold"><?= mysqli_num_rows(mysqli_query($conn,"SELECT * FROM peminjaman")) ?></p>
        </div>
    </div>
</div>
<?php } ?>

<!-- JENIS -->
<?php if($page=='jenis'){ ?>
<div class="section-card rounded-[2rem] shadow-[0_30px_80px_-50px_rgba(15,23,42,0.2)] p-8">
    <div class="flex items-center space-x-3 mb-6">
        <div class="p-3 bg-blue-100 rounded-xl">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Jenis Mobil</h2>
    </div>

    <div class="mb-6 flex justify-between items-center">
        <form method="GET" class="flex items-center space-x-2">
            <input type="hidden" name="page" value="jenis">
            <input name="cari" placeholder="Cari jenis mobil..." value="<?= htmlspecialchars($cari) ?>" class="border border-gray-300 rounded-xl px-4 py-2 w-80 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-xl hover:bg-gray-700 transition">Cari</button>
        </form>
    </div>

    <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-3">Tambah Jenis Mobil Baru</h3>
        <form method="POST" class="grid grid-cols-4 gap-3">
            <input name="id" placeholder="ID Jenis" required class="border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input name="nama" placeholder="Nama Jenis" required class="border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input name="harga" placeholder="Harga Sewa" required class="border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button name="tambah_jenis" class="bg-blue-600 text-white rounded-xl px-4 py-2 hover:bg-blue-700 transition transform hover:scale-105">+ Tambah</button>
        </form>
    </div>

    <?php if(isset($_GET['edit'])){ 
    $id=$_GET['edit'];
    $e=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM jenis_mobil WHERE id_jenis='$id'"));
    ?>
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mb-6">
        <h3 class="font-semibold text-yellow-800 mb-3">Edit Jenis Mobil</h3>
        <form method="POST" class="grid grid-cols-4 gap-3">
            <input type="hidden" name="id" value="<?= $e['id_jenis'] ?>">
            <input name="nama" value="<?= $e['nama_jenis'] ?>" class="border border-gray-300 rounded-xl px-4 py-2">
            <input name="harga" value="<?= $e['harga_sewa'] ?>" class="border border-gray-300 rounded-xl px-4 py-2">
            <button name="update_jenis" class="bg-yellow-500 text-white rounded-xl px-4 py-2 hover:bg-yellow-600 transition">Update</button>
        </form>
    </div>
    <?php } ?>

    <div class="overflow-x-auto rounded-[1.5rem] shadow-sm border border-slate-200">
        <table class="table-custom w-full min-w-full text-sm">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-200">
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">ID</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Nama Jenis</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Harga Sewa</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $d=mysqli_query($conn,"SELECT * FROM jenis_mobil WHERE nama_jenis LIKE '%$cari%'");
            while($r=mysqli_fetch_array($d)){
            ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                <td class="py-3 px-4"><?= $r['id_jenis'] ?></td>
                <td class="py-3 px-4 font-medium"><?= $r['nama_jenis'] ?></td>
                <td class="py-3 px-4">Rp <?= number_format($r['harga_sewa'],0,',','.') ?></td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $r['status']=='tersedia'?'bg-green-100 text-green-700':'bg-red-100 text-red-700' ?>">
                        <?= $r['status'] ?>
                    </span>
                </td>
                <td class="py-3 px-4 space-x-2">
                    <a href="?page=jenis&edit=<?= $r['id_jenis'] ?>" class="btn-action inline-block bg-blue-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-600">Edit</a>
                    <a href="?page=jenis&hapus_jenis&id=<?= $r['id_jenis'] ?>" class="btn-action inline-block bg-red-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-red-600" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php } ?>

<!-- PELANGGAN -->
<?php if($page=='pelanggan'){ ?>
<div class="section-card rounded-[2rem] shadow-[0_30px_80px_-50px_rgba(15,23,42,0.2)] p-8">
    <div class="flex items-center space-x-3 mb-6">
        <div class="p-3 bg-green-100 rounded-xl">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Pelanggan</h2>
    </div>

    <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-3">Tambah Pelanggan Baru</h3>
        <form method="POST" class="grid grid-cols-4 gap-3">
            <input name="id" placeholder="ID Pelanggan" required class="border border-gray-300 rounded-xl px-4 py-2">
            <input name="nama" placeholder="Nama Lengkap" required class="border border-gray-300 rounded-xl px-4 py-2">
            <input name="alamat" placeholder="Alamat" required class="border border-gray-300 rounded-xl px-4 py-2">
            <input name="hp" placeholder="No. HP" required class="border border-gray-300 rounded-xl px-4 py-2">
            <button name="tambah_pelanggan" class="bg-green-600 text-white rounded-xl px-4 py-2 hover:bg-green-700 transition col-span-4 md:col-span-1">+ Tambah</button>
        </form>
    </div>

    <?php if(isset($_GET['edit'])){ 
    $id=$_GET['edit'];
    $e=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pelanggan WHERE id_pelanggan='$id'"));
    ?>
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mb-6">
        <h3 class="font-semibold text-yellow-800 mb-3">Edit Pelanggan</h3>
        <form method="POST" class="grid grid-cols-4 gap-3">
            <input type="hidden" name="id" value="<?= $e['id_pelanggan'] ?>">
            <input name="nama" value="<?= $e['nama'] ?>" class="border border-gray-300 rounded-xl px-4 py-2">
            <input name="alamat" value="<?= $e['alamat'] ?>" class="border border-gray-300 rounded-xl px-4 py-2">
            <input name="hp" value="<?= $e['no_hp'] ?>" class="border border-gray-300 rounded-xl px-4 py-2">
            <button name="update_pelanggan" class="bg-yellow-500 text-white rounded-xl px-4 py-2 hover:bg-yellow-600 transition">Update</button>
        </form>
    </div>
    <?php } ?>

    <div class="overflow-x-auto rounded-[1.5rem] shadow-sm border border-slate-200">
        <table class="table-custom w-full min-w-full text-sm">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-200">
                    <th class="text-left py-3 px-4">ID</th>
                    <th class="text-left py-3 px-4">Nama</th>
                    <th class="text-left py-3 px-4">Alamat</th>
                    <th class="text-left py-3 px-4">No. HP</th>
                    <th class="text-left py-3 px-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $d=mysqli_query($conn,"SELECT * FROM pelanggan");
            while($r=mysqli_fetch_array($d)){
            ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="py-3 px-4"><?= $r['id_pelanggan'] ?></td>
                <td class="py-3 px-4 font-medium"><?= $r['nama'] ?></td>
                <td class="py-3 px-4"><?= $r['alamat'] ?></td>
                <td class="py-3 px-4"><?= $r['no_hp'] ?></td>
                <td class="py-3 px-4 space-x-2">
                    <a href="?page=pelanggan&edit=<?= $r['id_pelanggan'] ?>" class="btn-action inline-block bg-blue-500 text-white px-3 py-1 rounded-lg text-sm">Edit</a>
                    <a href="?page=pelanggan&hapus_pelanggan&id=<?= $r['id_pelanggan'] ?>" class="btn-action inline-block bg-red-500 text-white px-3 py-1 rounded-lg text-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php } ?>

<!-- TRANSAKSI -->
<?php if($page=='transaksi'){ ?>
<div class="section-card rounded-[2rem] shadow-[0_30px_80px_-50px_rgba(15,23,42,0.2)] p-8">
    <div class="flex items-center space-x-3 mb-6">
        <div class="p-3 bg-purple-100 rounded-xl">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Transaksi Peminjaman</h2>
    </div>

    <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-3">Form Peminjaman</h3>
        <form method="POST" class="grid grid-cols-2 gap-4">
            <input name="id_pinjam" placeholder="ID Transaksi" required class="border border-gray-300 rounded-xl px-4 py-2">
            <select name="pelanggan" class="border border-gray-300 rounded-xl px-4 py-2">
                <option value="">Pilih Pelanggan</option>
                <?php
                $p=mysqli_query($conn,"SELECT * FROM pelanggan");
                while($pl=mysqli_fetch_array($p)){
                    echo "<option value='$pl[id_pelanggan]'>$pl[nama]</option>";
                }
                ?>
            </select>
            <select name="mobil" class="border border-gray-300 rounded-xl px-4 py-2">
                <option value="">Pilih Mobil</option>
                <?php
                $j=mysqli_query($conn,"SELECT * FROM jenis_mobil WHERE status='tersedia'");
                while($jm=mysqli_fetch_array($j)){
                    echo "<option value='$jm[id_jenis]'>$jm[nama_jenis]</option>";
                }
                ?>
            </select>
            <input type="date" name="tgl1" required class="border border-gray-300 rounded-xl px-4 py-2">
            <input type="date" name="tgl2" required class="border border-gray-300 rounded-xl px-4 py-2">
            <button name="pinjam" class="bg-purple-600 text-white rounded-xl px-4 py-2 hover:bg-purple-700 transition col-span-2">Proses Peminjaman</button>
        </form>
    </div>

    <div class="overflow-x-auto rounded-[1.5rem] shadow-sm border border-slate-200">
        <table class="table-custom w-full min-w-full text-sm">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-200">
                    <th class="text-left py-3 px-4">ID</th>
                    <th class="text-left py-3 px-4">Pelanggan</th>
                    <th class="text-left py-3 px-4">Mobil</th>
                    <th class="text-left py-3 px-4">Total Bayar</th>
                    <th class="text-left py-3 px-4">Status</th>
                    <th class="text-left py-3 px-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $d=mysqli_query($conn,"
                SELECT p.*, pl.nama, j.nama_jenis 
                FROM peminjaman p
                JOIN pelanggan pl ON p.id_pelanggan=pl.id_pelanggan
                JOIN jenis_mobil j ON p.id_jenis=j.id_jenis
            ");
            while($r=mysqli_fetch_array($d)){
            ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="py-3 px-4"><?= $r['id_peminjaman'] ?></td>
                <td class="py-3 px-4"><?= $r['nama'] ?></td>
                <td class="py-3 px-4"><?= $r['nama_jenis'] ?></td>
                <td class="py-3 px-4 font-semibold">Rp <?= number_format($r['total_bayar'],0,',','.') ?></td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $r['status']=='dipinjam'?'bg-yellow-100 text-yellow-700':'bg-green-100 text-green-700' ?>">
                        <?= $r['status'] ?>
                    </span>
                </td>
                <td class="py-3 px-4">
                    <?php if($r['status']=='dipinjam'){ ?>
                    <a href="?page=transaksi&kembali&id=<?= $r['id_peminjaman'] ?>" class="btn-action inline-block bg-green-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-green-600" onclick="return confirm('Kembalikan mobil?')">Kembalikan</a>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php } ?>

<!-- LAPORAN -->
<?php if($page=='laporan'){ ?>
<div class="section-card rounded-[2rem] shadow-[0_30px_80px_-50px_rgba(15,23,42,0.2)] p-8">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center space-x-3">
            <div class="p-3 bg-red-100 rounded-xl">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Transaksi</h2>
        </div>
        <button onclick="window.print()" class="bg-gray-800 text-white px-6 py-2 rounded-xl hover:bg-gray-900 transition flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            <span>Cetal Laporan</span>
        </button>
    </div>

    <div class="overflow-x-auto rounded-[1.5rem] shadow-sm border border-slate-200">
        <table class="table-custom w-full min-w-full text-sm">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-200">
                    <th class="text-left py-3 px-4">ID</th>
                    <th class="text-left py-3 px-4">Pelanggan</th>
                    <th class="text-left py-3 px-4">Mobil</th>
                    <th class="text-left py-3 px-4">Total Bayar</th>
                    <th class="text-left py-3 px-4">Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $total_keseluruhan = 0;
            $d=mysqli_query($conn,"
                SELECT p.*, pl.nama, j.nama_jenis 
                FROM peminjaman p
                JOIN pelanggan pl ON p.id_pelanggan=pl.id_pelanggan
                JOIN jenis_mobil j ON p.id_jenis=j.id_jenis
            ");
            while($r=mysqli_fetch_array($d)){
                $total_keseluruhan += $r['total_bayar'];
            ?>
            <tr class="border-b border-gray-100">
                <td class="py-3 px-4"><?= $r['id_peminjaman'] ?></td>
                <td class="py-3 px-4"><?= $r['nama'] ?></td>
                <td class="py-3 px-4"><?= $r['nama_jenis'] ?></td>
                <td class="py-3 px-4 font-semibold">Rp <?= number_format($r['total_bayar'],0,',','.') ?></td>
                <td class="py-3 px-4"><?= $r['status'] ?></td>
            </tr>
            <?php } ?>
            <tr class="bg-gray-50 font-bold border-t-2 border-gray-300">
                <td colspan="3" class="py-3 px-4 text-right">Total Pendapatan:</td>
                <td class="py-3 px-4 text-green-600">Rp <?= number_format($total_keseluruhan,0,',','.') ?></td>
                <td></td>
            </tr>
            </tbody>
</table>
    </div>
</div>
<?php } ?>

</div>
</div>
</body>
</html>