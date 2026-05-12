<?php
session_start();
include 'koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit();
}
// Query untuk mengambil data penghuni, nomor kamar, dan tanggal jatuh tempo
$query = "SELECT nama_lengkap, no_hp, jatuh_tempo, 
          DATEDIFF(jatuh_tempo, CURDATE()) as sisa_hari 
          FROM PENGHUNI 
          ORDER BY sisa_hari ASC";
$tampil = mysqli_query($conn, $query);
?>
<DOCTYPE html>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - KostManager</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* (Sertakan CSS internal kamu di sini atau pindahkan ke file style.css) */
        :root { --sidebar-width: 260px; --navbar-height: 70px; --primary-color: #4f46e5; }
        body { margin: 0; display: flex; background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .sidebar { width: var(--sidebar-width); background: #1e293b; color: white; position: fixed; height: 100vh; display: flex; flex-direction: column; justify-content: space-between; z-index: 1001; }
        .main-wrapper { flex: 1; margin-left: var(--sidebar-width); display: flex; flex-direction: column; min-height: 100vh; }
        .navbar { height: var(--navbar-height); background: white; display: flex; align-items: center; justify-content: space-between; padding: 0 30px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
        .main-content { padding: 30px; flex: 1; }
        .footer { padding: 20px 30px; background: white; border-top: 1px solid #e2e8f0; text-align: center; color: #64748b; font-size: 14px; }
        /* ... teruskan sisa CSS kamu ... */
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Tipe</th>
                                <th>Harga/Bulan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

    <div class="main-wrapper">
        
        <?php 
if (file_exists('includes/header.php')) {
    include_once('includes/header.php');
}
?>

</body>