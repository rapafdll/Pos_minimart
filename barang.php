<?php
require_once 'config/config.php';
requireRole(['admin', 'gudang']);

require_once 'models/Barang.php';
require_once 'models/KategoriBarang.php';

$database = new Database();
$db = $database->getConnection();

$barang = new Barang($db);
$kategori = new KategoriBarang($db);

// Preserve active query parameters on PRG redirect
$query_params = [];
foreach (['q', 'kategori', 'status', 'page'] as $param) {
    if (isset($_GET[$param]) && $_GET[$param] !== '') {
        $query_params[$param] = $_GET[$param];
    }
}
$redirect_url = 'barang.php' . (!empty($query_params) ? '?' . http_build_query($query_params) : '');

// Handle form submission (Post-Redirect-Get)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $flash_message = '';
    $flash_type = 'error';

    switch ($_POST['action']) {
        case 'create':
            $barang->kode_barang = sanitizeInput($_POST['kode_barang']);
            $barang->nama_barang = sanitizeInput($_POST['nama_barang']);
            $barang->kategori_id = sanitizeInput($_POST['kategori_id']);
            $barang->satuan = sanitizeInput($_POST['satuan']);
            $barang->harga_beli = sanitizeInput($_POST['harga_beli']);
            $barang->harga_jual = sanitizeInput($_POST['harga_jual']);
            $barang->diskon = sanitizeInput($_POST['diskon'] ?? 0);
            $barang->stok = sanitizeInput($_POST['stok']);
            $barang->stok_minimum = sanitizeInput($_POST['stok_minimum']);
            $barang->tanggal_expired = sanitizeInput($_POST['tanggal_expired']);
            $barang->deskripsi = sanitizeInput($_POST['deskripsi']);

            if ($barang->create()) {
                $flash_message = 'Data barang berhasil ditambahkan!';
                $flash_type = 'success';
            } else {
                $flash_message = 'Gagal menambahkan data barang!';
            }
            break;

        case 'update':
            $barang->id = sanitizeInput($_POST['id']);
            $barang->kode_barang = sanitizeInput($_POST['kode_barang']);
            $barang->nama_barang = sanitizeInput($_POST['nama_barang']);
            $barang->kategori_id = sanitizeInput($_POST['kategori_id']);
            $barang->satuan = sanitizeInput($_POST['satuan']);
            $barang->harga_beli = sanitizeInput($_POST['harga_beli']);
            $barang->harga_jual = sanitizeInput($_POST['harga_jual']);
            $barang->diskon = sanitizeInput($_POST['diskon'] ?? 0);
            $barang->stok = sanitizeInput($_POST['stok']);
            $barang->stok_minimum = sanitizeInput($_POST['stok_minimum']);
            $barang->tanggal_expired = sanitizeInput($_POST['tanggal_expired']);
            $barang->deskripsi = sanitizeInput($_POST['deskripsi']);

            if ($barang->update()) {
                $flash_message = 'Data barang berhasil diperbarui!';
                $flash_type = 'success';
            } else {
                $flash_message = 'Gagal memperbarui data barang!';
            }
            break;

        case 'delete':
            $barang->id = sanitizeInput($_POST['id']);
            if ($barang->delete()) {
                $flash_message = 'Data barang berhasil dihapus!';
                $flash_type = 'success';
            } else {
                $flash_message = 'Gagal menghapus data barang!';
            }
            break;
    }

    $_SESSION['flash_message'] = $flash_message;
    $_SESSION['flash_type'] = $flash_type;
    header('Location: ' . $redirect_url);
    exit();
}

// Read & clear flash message
$message = $_SESSION['flash_message'] ?? '';
$message_type = $_SESSION['flash_type'] ?? '';
unset($_SESSION['flash_message'], $_SESSION['flash_type']);

// Search, filter & pagination parameters
$search = trim($_GET['q'] ?? '');
$filter_kategori = trim($_GET['kategori'] ?? '');
$filter_status = trim($_GET['status'] ?? '');
$per_page = 10;
$current_page_num = max(1, (int) ($_GET['page'] ?? 1));

$total_items = $barang->countFiltered($search, $filter_kategori, $filter_status);
$total_pages = max(1, (int) ceil($total_items / $per_page));
if ($current_page_num > $total_pages) {
    $current_page_num = $total_pages;
}
$offset = ($current_page_num - 1) * $per_page;

$stmt = $barang->readPaginated($search, $filter_kategori, $filter_status, $per_page, $offset);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all kategori once for filter & modals
$kategori_list = $kategori->readAll()->fetchAll(PDO::FETCH_ASSOC);
$has_active_filter = ($search !== '' || $filter_kategori !== '' || $filter_status !== '');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
    <style>
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            padding: 18px 25px;
            background: #f8fafc;
            border-bottom: 1px solid #ecf0f1;
        }
        .filter-bar input[type="text"],
        .filter-bar select {
            padding: 9px 12px;
            border: 1.5px solid #dce1e7;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }
        .filter-bar input[type="text"] {
            flex: 1;
            min-width: 220px;
        }
        .filter-bar select {
            min-width: 170px;
        }
        .table-footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 16px 25px;
            border-top: 1px solid #ecf0f1;
            background: #fafafa;
        }
        .table-footer .pagination {
            margin-top: 0;
        }
        .pagination-info {
            font-size: 13px;
            color: #64748b;
        }
        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: #64748b;
        }
        .empty-state-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: #eff6ff;
            color: var(--color-primary, #2563eb);
            margin-bottom: 14px;
        }
        .empty-state h4 {
            font-size: 17px;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .empty-state p {
            font-size: 14px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
        <?php 
        $role = $_SESSION['user_role'];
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
                    <h1>Data Barang</h1>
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
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($message_type); ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <!-- Data barang Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Daftar Barang</h3>
                        <button type="button" class="btn btn-primary btn-sm" onclick="openCreateModal()">+ Tambah Barang</button>
                    </div>

                    <!-- Search & Filter Bar -->
                    <form method="GET" class="filter-bar">
                        <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari kode atau nama barang...">
                        <select name="kategori">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($kategori_list as $kat): ?>
                                <option value="<?php echo $kat['id']; ?>" <?php echo ((string)$filter_kategori === (string)$kat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <select name="status">
                            <option value="">Semua Status Stok</option>
                            <option value="aman" <?php echo ($filter_status === 'aman') ? 'selected' : ''; ?>>Stok Aman</option>
                            <option value="menipis" <?php echo ($filter_status === 'menipis') ? 'selected' : ''; ?>>Stok Menipis / Habis</option>
                            <option value="expired" <?php echo ($filter_status === 'expired') ? 'selected' : ''; ?>>Sudah Expired</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Cari / Filter</button>
                        <?php if ($has_active_filter): ?>
                            <a href="barang.php" class="btn btn-secondary btn-sm">Reset</a>
                        <?php endif; ?>
                    </form>

                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th>Diskon</th>
                                <th>Stok</th>
                                <th>Stok Min</th>
                                <th>Expired</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($items)): ?>
                                <tr>
                                    <td colspan="11">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><?php echo minimartIcon('goods', 30); ?></div>
                                            <?php if ($has_active_filter): ?>
                                                <h4>Barang tidak ditemukan</h4>
                                                <p>Tidak ada data barang yang sesuai dengan pencarian atau filter Anda.</p>
                                                <a href="barang.php" class="btn btn-secondary btn-sm">Reset Filter</a>
                                            <?php else: ?>
                                                <h4>Belum ada data barang</h4>
                                                <p>Mulai tambahkan produk minimart pertama Anda ke dalam sistem.</p>
                                                <button type="button" class="btn btn-primary btn-sm" onclick="openCreateModal()">+ Tambah Barang</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($items as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['kode_barang']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_kategori'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($row['satuan']); ?></td>
                                    <td><?php echo formatCurrency($row['harga_beli']); ?></td>
                                    <td><?php echo formatCurrency($row['harga_jual']); ?></td>
                                    <td><?php echo formatCurrency($row['diskon'] ?? 0); ?></td>
                                    <td>
                                        <span class="badge <?php echo $row['stok'] <= $row['stok_minimum'] ? 'badge-danger' : 'badge-success'; ?>">
                                            <?php echo $row['stok']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $row['stok_minimum']; ?></td>
                                    <td>
                                        <?php 
                                        if ($row['tanggal_expired']) {
                                            $expired = strtotime($row['tanggal_expired']);
                                            $now = time();
                                            $days_left = ($expired - $now) / (60 * 60 * 24);
                                            
                                            if ($days_left < 0) {
                                                echo '<span class="badge badge-danger">Expired</span>';
                                            } elseif ($days_left <= 30) {
                                                echo '<span class="badge badge-warning">' . date('d/m/Y', $expired) . '</span>';
                                            } else {
                                                echo date('d/m/Y', $expired);
                                            }
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <button onclick="editbarang(<?php echo htmlspecialchars(json_encode($row)); ?>)" 
                                                class="btn btn-warning btn-sm">Edit</button>
                                        <button onclick="deletebarang(<?php echo $row['id']; ?>, <?php echo htmlspecialchars(json_encode($row['nama_barang'])); ?>)" 
                                                class="btn btn-danger btn-sm">Hapus</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <?php if ($total_items > 0): ?>
                    <div class="table-footer">
                        <div class="pagination-info">
                            Menampilkan <?php echo $offset + 1; ?>–<?php echo min($offset + $per_page, $total_items); ?> dari <?php echo $total_items; ?> barang
                        </div>
                        <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php
                            $base_params = array_filter([
                                'q' => $search,
                                'kategori' => $filter_kategori,
                                'status' => $filter_status,
                            ], function ($v) { return $v !== ''; });
                            $pageUrl = function ($p) use ($base_params) {
                                return 'barang.php?' . http_build_query(array_merge($base_params, ['page' => $p]));
                            };
                            ?>
                            <?php if ($current_page_num > 1): ?>
                                <a href="<?php echo htmlspecialchars($pageUrl($current_page_num - 1)); ?>">&laquo; Prev</a>
                            <?php endif; ?>

                            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                                <?php if ($p === $current_page_num): ?>
                                    <span class="current"><?php echo $p; ?></span>
                                <?php else: ?>
                                    <a href="<?php echo htmlspecialchars($pageUrl($p)); ?>"><?php echo $p; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($current_page_num < $total_pages): ?>
                                <a href="<?php echo htmlspecialchars($pageUrl($current_page_num + 1)); ?>">Next &raquo;</a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Tambah Barang Baru</h2>
                <button type="button" class="modal-close" onclick="closeCreateModal()" aria-label="Tutup">&times;</button>
            </div>
            <form method="POST" id="createForm">
                <input type="hidden" name="action" value="create">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="kode_barang">Kode Barang</label>
                        <input type="text" id="kode_barang" name="kode_barang" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" id="nama_barang" name="nama_barang" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kategori_id">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($kategori_list as $row): ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['nama_kategori']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="satuan">Satuan</label>
                        <input type="text" id="satuan" name="satuan" required placeholder="cth: pcs, dus, pack, botol">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="harga_beli">Harga Beli</label>
                        <input type="number" id="harga_beli" name="harga_beli" required min="0" step="1">
                    </div>
                    <div class="form-group">
                        <label for="harga_jual">Harga Jual</label>
                        <input type="number" id="harga_jual" name="harga_jual" required min="0" step="1">
                        <small id="create_harga_warning" class="input-warning">Peringatan: Harga jual lebih kecil dari harga beli.</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="diskon">Diskon Default (Rp)</label>
                        <input type="number" id="diskon" name="diskon" min="0" step="1" value="0">
                        <small id="create_diskon_warning" class="input-warning">Peringatan: Diskon melebihi harga jual.</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" required min="0">
                    </div>
                    <div class="form-group">
                        <label for="stok_minimum">Stok Minimum</label>
                        <input type="number" id="stok_minimum" name="stok_minimum" required min="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tanggal_expired">Tanggal Expired</label>
                        <input type="date" id="tanggal_expired" name="tanggal_expired">
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Simpan Barang</button>
                    <button type="button" onclick="closeCreateModal()" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Barang</h2>
                <button type="button" class="modal-close" onclick="closeEditModal()" aria-label="Tutup">&times;</button>
            </div>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_kode_barang">Kode Barang</label>
                        <input type="text" id="edit_kode_barang" name="kode_barang" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_nama_barang">Nama Barang</label>
                        <input type="text" id="edit_nama_barang" name="nama_barang" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_kategori_id">Kategori</label>
                        <select id="edit_kategori_id" name="kategori_id" required>
                            <?php foreach ($kategori_list as $row): ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['nama_kategori']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_satuan">Satuan</label>
                        <input type="text" id="edit_satuan" name="satuan" required placeholder="cth: pcs, dus, pack, botol">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_harga_beli">Harga Beli</label>
                        <input type="number" id="edit_harga_beli" name="harga_beli" required min="0" step="1">
                    </div>
                    <div class="form-group">
                        <label for="edit_harga_jual">Harga Jual</label>
                        <input type="number" id="edit_harga_jual" name="harga_jual" required min="0" step="1">
                        <small id="edit_harga_warning" class="input-warning">Peringatan: Harga jual lebih kecil dari harga beli.</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_diskon">Diskon Default (Rp)</label>
                        <input type="number" id="edit_diskon" name="diskon" min="0" step="1" value="0">
                        <small id="edit_diskon_warning" class="input-warning">Peringatan: Diskon melebihi harga jual.</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_stok">Stok</label>
                        <input type="number" id="edit_stok" name="stok" required min="0">
                    </div>
                    <div class="form-group">
                        <label for="edit_stok_minimum">Stok Minimum</label>
                        <input type="number" id="edit_stok_minimum" name="stok_minimum" required min="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_tanggal_expired">Tanggal Expired</label>
                        <input type="date" id="edit_tanggal_expired" name="tanggal_expired">
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_deskripsi">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal-content modal-sm">
            <div class="modal-header">
                <h2>Konfirmasi Hapus</h2>
                <button type="button" class="modal-close" onclick="closeDeleteModal()" aria-label="Tutup">&times;</button>
            </div>
            <p style="margin-bottom: 20px; color: #475569; line-height: 1.5;">
                Yakin ingin menghapus barang <strong id="delete_nama_barang"></strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <form method="POST" id="deleteForm">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" id="delete_id">
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" onclick="closeDeleteModal()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bindPriceValidation(beliId, jualId, diskonId, hargaWarnId, diskonWarnId) {
            var beliEl = document.getElementById(beliId);
            var jualEl = document.getElementById(jualId);
            var diskonEl = document.getElementById(diskonId);
            var hargaWarn = document.getElementById(hargaWarnId);
            var diskonWarn = document.getElementById(diskonWarnId);

            function validate() {
                var beli = parseFloat(beliEl.value);
                var jual = parseFloat(jualEl.value);
                var diskon = parseFloat(diskonEl.value);

                hargaWarn.style.display = (!isNaN(beli) && !isNaN(jual) && jual < beli) ? 'block' : 'none';
                diskonWarn.style.display = (!isNaN(jual) && !isNaN(diskon) && diskon > jual) ? 'block' : 'none';
            }

            beliEl.addEventListener('input', validate);
            jualEl.addEventListener('input', validate);
            diskonEl.addEventListener('input', validate);
            return validate;
        }

        var validateCreatePrices = bindPriceValidation('harga_beli', 'harga_jual', 'diskon', 'create_harga_warning', 'create_diskon_warning');
        var validateEditPrices = bindPriceValidation('edit_harga_beli', 'edit_harga_jual', 'edit_diskon', 'edit_harga_warning', 'edit_diskon_warning');

        function openCreateModal() {
            document.getElementById('createForm').reset();
            validateCreatePrices();
            document.getElementById('createModal').style.display = 'block';
        }

        function closeCreateModal() {
            document.getElementById('createModal').style.display = 'none';
        }

        function editbarang(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_kode_barang').value = data.kode_barang;
            document.getElementById('edit_nama_barang').value = data.nama_barang;
            document.getElementById('edit_kategori_id').value = data.kategori_id;
            document.getElementById('edit_satuan').value = data.satuan;
            document.getElementById('edit_harga_beli').value = data.harga_beli;
            document.getElementById('edit_harga_jual').value = data.harga_jual;
            document.getElementById('edit_diskon').value = data.diskon || 0;
            document.getElementById('edit_stok').value = data.stok;
            document.getElementById('edit_stok_minimum').value = data.stok_minimum;
            document.getElementById('edit_tanggal_expired').value = data.tanggal_expired || '';
            document.getElementById('edit_deskripsi').value = data.deskripsi || '';
            validateEditPrices();
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deletebarang(id, nama) {
            document.getElementById('delete_id').value = id;
            document.getElementById('delete_nama_barang').textContent = '"' + (nama || '') + '"';
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        // Close modals when clicking outside
        ['createModal', 'editModal', 'deleteModal'].forEach(function(modalId) {
            document.getElementById(modalId).addEventListener('click', function(e) {
                if (e.target === this) {
                    this.style.display = 'none';
                }
            });
        });

        // Close modals on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCreateModal();
                closeEditModal();
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
