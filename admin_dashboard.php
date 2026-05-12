<?php
session_start();
include 'koneksi.php'; 

// 1. PROTEKSI HALAMAN
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit();
}

// Logika Query tetap di sini (atau bisa dipisah ke file khusus logika)
$query_reminder = mysqli_query($conn, "SELECT penghuni.*, kamar.nomor_kamar FROM penghuni JOIN kamar ON penghuni.id_kamar = kamar.id_kamar WHERE penghuni.status_pembayaran = 'Belum Bayar'");
$total_kamar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kamar"))['total'];
$total_penghuni = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM penghuni"))['total'];

// Logika simpan data
if (isset($_POST['simpan_kamar'])) {
    $nomor = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe_kamar']);
    $harga = str_replace('.', '', $_POST['harga_per_bulan']);
    $query = "INSERT INTO kamar (nomor_kamar, tipe_kamar, harga_per_bulan, status) VALUES ('$nomor', '$tipe', '$harga', 'tersedia')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Kamar $nomor berhasil ditambah!'); window.location='admin_dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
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

    <div class="main-wrapper">
        
        <?php 
if (file_exists('includes/header.php')) {
    include_once('includes/header.php');
}
?>

        <main class="main-content">
            
            <div class="stats-container">
                <div class="card">
                    <i class="fas fa-door-open" style="background: #e0e7ff; color: #4338ca; padding: 10px; border-radius: 8px;"></i>
                    <h3 style="font-size: 14px; color: #64748b; margin: 10px 0;">Total Kamar</h3>
                    <p style="font-size: 24px; font-weight: 700; margin: 0;"><?= $total_kamar; ?></p>
                </div>
                <div class="card">
                    <i class="fas fa-user-check" style="background: #dcfce7; color: #16a34a; padding: 10px; border-radius: 8px;"></i>
                    <h3 style="font-size: 14px; color: #64748b; margin: 10px 0;">Penyewa Aktif</h3>
                    <p style="font-size: 24px; font-weight: 700; margin: 0;"><?= $total_penghuni; ?></p>
                </div>
                <div class="card">
                    <i class="fas fa-clock" style="background: #fef3c7; color: #d97706; padding: 10px; border-radius: 8px;"></i>
                    <h3 style="font-size: 14px; color: #64748b; margin: 10px 0;">Pembayaran Pending</h3>
                    <p style="font-size: 24px; font-weight: 700; margin: 0;">0</p>
                </div>
                <div class="card">
                    <i class="fas fa-comment-dots" style="background: #fee2e2; color: #dc2626; padding: 10px; border-radius: 8px;"></i>
                    <h3 style="font-size: 14px; color: #64748b; margin: 10px 0;">Laporan Baru</h3>
                    <p style="font-size: 24px; font-weight: 700; margin: 0;">0</p>
                </div>
            </div>

            <div class="data-section">
                <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-bell" style="color: #f59e0b; font-size: 20px;"></i>
                        <h2 style="margin:0;">Pengingat Pembayaran</h2>
                    </div>
                    <span class="badge" style="background: #fef3c7; color: #d97706; font-weight: 700;">
                        <?= mysqli_num_rows($query_reminder); ?> Perlu Ditagih
                    </span>
                </div>

                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Penghuni</th>
                                <th>No. Kamar</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($query_reminder) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($query_reminder)): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; flex-direction: column;">
                                            <strong><?= $row['nama_lengkap']; ?></strong>
                                            <span style="font-size: 12px; color: #94a3b8;"><?= $row['no_hp']; ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge" style="background:#e0e7ff; color:#4338ca;">Kamar <?= $row['nomor_kamar']; ?></span></td>
                                    <td>Tiap Tanggal <?= date('d', strtotime($row['tgl_masuk'])); ?></td>
                                    <td><span class="badge" style="background: #fee2e2; color: #dc2626;">Belum Bayar</span></td>
                                    <td>
                                        <div style="display: flex; gap: 10px;">
                                            <a href="https://wa.me/<?= $row['no_hp']; ?>?text=Halo%20<?= urlencode($row['nama_lengkap']); ?>..." 
                                               target="_blank" class="btn-add" style="background: #22c55e; padding: 8px 12px; font-size: 12px; text-decoration: none;">
                                                <i class="fab fa-whatsapp"></i> Tagih
                                            </a>
                                            <button class="btn-add" style="padding: 8px 12px; font-size: 12px;">Bayar</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">
                                        <i class="fas fa-check-circle" style="font-size: 30px; margin-bottom: 10px; display: block; color: #22c55e;"></i>
                                        Semua penghuni sudah membayar bulan ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="data-section" style="margin-top: 30px;">
                <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-chart-line" style="color: #4f46e5; font-size: 20px;"></i>
                        <h2 style="margin:0;">Arus Kas (Cashflow)</h2>
                    </div>
                    <select id="filterTahun" style="padding: 5px 10px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <option>2024</option>
                        <option>2025</option>
                        <option>2026</option>
                    </select>
                </div>
                <div style="height: 300px;">
                    <canvas id="cashflowChart"></canvas>
                </div>
            </div>

        </main>

        <?php include 'includes/footer.php'; ?>
    </div>

    <div id="modalKamar" class="modal">...</div>
    <script>
        function konfirmasiLogout() { ... }
        // script lainnya...
    </script>
</body>
</html>