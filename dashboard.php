<?php
require_once 'config/config.php';
requireLogin();

// Include models
require_once 'models/User.php';
require_once 'models/Barang.php';
require_once 'models/Penjualan.php';
require_once 'models/Pembelian.php';

$database = new Database();
$db = $database->getConnection();

// Get dashboard data based on user role
$role = $_SESSION['user_role'];
$stats = [];

if ($role === 'admin' || $role === 'kasir') {
    // Get penjualan stats
    $penjualan = new Penjualan($db);
    $total_penjualan_hari = $penjualan->getTotalPenjualanHari();
    $total_penjualan_bulan = $penjualan->getTotalPenjualanBulan();
    $total_transaksi_hari = $penjualan->getTotalTransaksiHari();
}

if ($role === 'admin' || $role === 'gudang') {
    // Get barang stats
    $barang = new Barang($db);
    $total_barang = $barang->getTotalbarang();
    $barang_expired = $barang->getbarangExpired();
    $stok_minimum = $barang->getStokMinimum();
    
    // Get pembelian stats
    $pembelian = new Pembelian($db);
    $total_pembelian_bulan = $pembelian->getTotalPembelianBulan();
}

// Get recent activities
$recent_penjualan = [];
$recent_pembelian = [];

if ($role === 'admin' || $role === 'kasir') {
    $stmt = $penjualan->readRecent(5);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $recent_penjualan[] = $row;
    }
}

if ($role === 'admin' || $role === 'gudang') {
    $stmt = $pembelian->readRecent(5);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $recent_pembelian[] = $row;
    }
}

// Admin chart data
$chart_7d_labels = [];
$chart_7d_values = [];
$chart_6m_labels = [];
$chart_6m_penjualan = [];
$chart_6m_pembelian = [];

if ($role === 'admin') {
    // 1. Penjualan 7 hari terakhir
    $sales_7d_map = [];
    for ($i = 6; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-{$i} days"));
        $sales_7d_map[$d] = 0;
    }
    $stmt7d = $db->prepare("SELECT DATE(tanggal_penjualan) as tgl, COALESCE(SUM(total_harga), 0) as total
                            FROM penjualan
                            WHERE DATE(tanggal_penjualan) >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                            GROUP BY DATE(tanggal_penjualan)");
    $stmt7d->execute();
    while ($r = $stmt7d->fetch(PDO::FETCH_ASSOC)) {
        if (isset($sales_7d_map[$r['tgl']])) {
            $sales_7d_map[$r['tgl']] = (float) $r['total'];
        }
    }
    foreach ($sales_7d_map as $tgl => $total) {
        $chart_7d_labels[] = date('d M', strtotime($tgl));
        $chart_7d_values[] = $total;
    }

    // 2. Penjualan vs Pembelian 6 bulan terakhir
    $months_map = [];
    for ($i = 5; $i >= 0; $i--) {
        $ym = date('Y-m', strtotime("-{$i} months"));
        $months_map[$ym] = ['label' => date('M Y', strtotime($ym . '-01')), 'penjualan' => 0, 'pembelian' => 0];
    }
    $stmt6m_sales = $db->prepare("SELECT DATE_FORMAT(tanggal_penjualan, '%Y-%m') as ym, COALESCE(SUM(total_harga), 0) as total
                                  FROM penjualan
                                  WHERE tanggal_penjualan >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-01')
                                  GROUP BY DATE_FORMAT(tanggal_penjualan, '%Y-%m')");
    $stmt6m_sales->execute();
    while ($r = $stmt6m_sales->fetch(PDO::FETCH_ASSOC)) {
        if (isset($months_map[$r['ym']])) {
            $months_map[$r['ym']]['penjualan'] = (float) $r['total'];
        }
    }

    $stmt6m_buy = $db->prepare("SELECT DATE_FORMAT(tanggal_pembelian, '%Y-%m') as ym, COALESCE(SUM(total_harga), 0) as total
                                FROM pembelian
                                WHERE tanggal_pembelian >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-01')
                                GROUP BY DATE_FORMAT(tanggal_pembelian, '%Y-%m')");
    $stmt6m_buy->execute();
    while ($r = $stmt6m_buy->fetch(PDO::FETCH_ASSOC)) {
        if (isset($months_map[$r['ym']])) {
            $months_map[$r['ym']]['pembelian'] = (float) $r['total'];
        }
    }

    foreach ($months_map as $m) {
        $chart_6m_labels[] = $m['label'];
        $chart_6m_penjualan[] = $m['penjualan'];
        $chart_6m_pembelian[] = $m['pembelian'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
        <?php 
        require_once 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <header class="top-nav">
                <div class="top-nav-left">
                    <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar" title="Sembunyikan / Tampilkan Sidebar">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <h1>Dashboard</h1>
                </div>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo $_SESSION['nama_lengkap']; ?></div>
                        <div class="user-role"><?php echo ucfirst($_SESSION['user_role']); ?></div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="content">
                <!-- Welcome Message -->
                <div class="alert alert-info">
                    Selamat datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong>! 
                    Anda login sebagai <strong><?php echo ucfirst($_SESSION['user_role']); ?></strong>.
                </div>

                <!-- Dashboard Cards -->
                <div class="dashboard-grid">
                    <?php if ($role === 'admin' || $role === 'kasir'): ?>
                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon primary">
                                <i><?php echo minimartIcon('money', 24); ?></i>
                            </div>
                            <div class="card-title">Penjualan Hari Ini</div>
                        </div>
                        <div class="card-value"><?php echo formatCurrency($total_penjualan_hari ?? 0); ?></div>
                        <div class="card-subtitle">Total pendapatan hari ini</div>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon success">
                                <i><?php echo minimartIcon('receipt', 24); ?></i>
                            </div>
                            <div class="card-title">Transaksi Hari Ini</div>
                        </div>
                        <div class="card-value"><?php echo $total_transaksi_hari ?? 0; ?></div>
                        <div class="card-subtitle">Jumlah transaksi hari ini</div>
                    </div>
                    <?php endif; ?>

                    <?php if ($role === 'admin' || $role === 'gudang'): ?>
                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon warning">
                                <i><?php echo minimartIcon('goods', 24); ?></i>
                            </div>
                            <div class="card-title">Total barang</div>
                        </div>
                        <div class="card-value"><?php echo $total_barang ?? 0; ?></div>
                        <div class="card-subtitle">Jumlah jenis barang</div>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon danger">
                                <i><?php echo minimartIcon('alert', 24); ?></i>
                            </div>
                            <div class="card-title">Stok Minimum</div>
                        </div>
                        <div class="card-value"><?php echo $stok_minimum ?? 0; ?></div>
                        <div class="card-subtitle">barang dengan stok minimum</div>
                    </div>
                    <?php endif; ?>

                    <?php if ($role === 'admin'): ?>
                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon info">
                                <i><?php echo minimartIcon('sales_report', 24); ?></i>
                            </div>
                            <div class="card-title">Penjualan Bulan Ini</div>
                        </div>
                        <div class="card-value"><?php echo formatCurrency($total_penjualan_bulan ?? 0); ?></div>
                        <div class="card-subtitle">Total pendapatan bulan ini</div>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon primary">
                                <i><?php echo minimartIcon('purchase', 24); ?></i>
                            </div>
                            <div class="card-title">Pembelian Bulan Ini</div>
                        </div>
                        <div class="card-value"><?php echo formatCurrency($total_pembelian_bulan ?? 0); ?></div>
                        <div class="card-subtitle">Total pembelian bulan ini</div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Admin Charts -->
                <?php if ($role === 'admin'): ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 20px; margin-bottom: 30px;">
                    <div class="table-container" style="padding: 20px 25px;">
                        <h3 class="table-title" style="margin-bottom: 16px;">Penjualan 7 Hari Terakhir</h3>
                        <div style="position: relative; height: 260px;">
                            <canvas id="sales7DaysChart"></canvas>
                        </div>
                    </div>
                    <div class="table-container" style="padding: 20px 25px;">
                        <h3 class="table-title" style="margin-bottom: 16px;">Penjualan vs Pembelian (6 Bulan)</h3>
                        <div style="position: relative; height: 260px;">
                            <canvas id="salesVsPurchaseChart"></canvas>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Recent Activities -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
                    <?php if ($role === 'admin' || $role === 'kasir'): ?>
                    <div class="table-container">
                        <div class="table-header">
                            <h3 class="table-title">Penjualan Terbaru</h3>
                        </div>
                        <div style="padding: 0;">
                            <?php if (empty($recent_penjualan)): ?>
                                <p style="padding: 20px; text-align: center; color: #666;">Tidak ada data penjualan</p>
                            <?php else: ?>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No. Transaksi</th>
                                            <th>Total</th>
                                            <th>Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_penjualan as $row): ?>
                                        <tr>
                                            <td><?php echo $row['no_transaksi']; ?></td>
                                            <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_penjualan'])); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($role === 'admin' || $role === 'gudang'): ?>
                    <div class="table-container">
                        <div class="table-header">
                            <h3 class="table-title">Pembelian Terbaru</h3>
                        </div>
                        <div style="padding: 0;">
                            <?php if (empty($recent_pembelian)): ?>
                                <p style="padding: 20px; text-align: center; color: #666;">Tidak ada data pembelian</p>
                            <?php else: ?>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No. Faktur</th>
                                            <th>Total</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_pembelian as $row): ?>
                                        <tr>
                                            <td><?php echo $row['no_faktur']; ?></td>
                                            <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($row['tanggal_pembelian'])); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <?php if ($role === 'admin'): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            function formatRupiah(value) {
                return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
            }

            var ctx7d = document.getElementById('sales7DaysChart');
            if (ctx7d) {
                new Chart(ctx7d, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($chart_7d_labels); ?>,
                        datasets: [{
                            label: 'Penjualan',
                            data: <?php echo json_encode($chart_7d_values); ?>,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(56, 189, 248, 0.18)',
                            borderWidth: 2.5,
                            pointBackgroundColor: '#2563eb',
                            pointRadius: 4,
                            fill: true,
                            tension: 0.35
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function (ctx) { return 'Total: ' + formatRupiah(ctx.parsed.y); }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (val) { return formatRupiah(val); }
                                }
                            }
                        }
                    }
                });
            }

            var ctx6m = document.getElementById('salesVsPurchaseChart');
            if (ctx6m) {
                new Chart(ctx6m, {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode($chart_6m_labels); ?>,
                        datasets: [
                            {
                                label: 'Penjualan',
                                data: <?php echo json_encode($chart_6m_penjualan); ?>,
                                backgroundColor: '#2563eb',
                                borderRadius: 6
                            },
                            {
                                label: 'Pembelian',
                                data: <?php echo json_encode($chart_6m_pembelian); ?>,
                                backgroundColor: '#38bdf8',
                                borderRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function (ctx) { return ctx.dataset.label + ': ' + formatRupiah(ctx.parsed.y); }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (val) { return formatRupiah(val); }
                                }
                            }
                        }
                    }
                });
            }
        })();
    </script>
    <?php endif; ?>
</body>
</html>
