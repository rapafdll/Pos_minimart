<?php
// Deteksi halaman saat ini
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand">
                    <span class="sidebar-logo"><?php echo minimartLogo(34); ?></span>
                    <h2><?php echo APP_NAME; ?></h2>
                </div>
            </div>
            
            <ul class="sidebar-nav">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link <?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('dashboard'); ?></i> Dashboard
                    </a>
                </li>
                
                <?php if ($role === 'admin' || $role === 'kasir'): ?>
                <li class="nav-item">
                    <a href="penjualan.php" class="nav-link <?php echo ($current_page === 'penjualan.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('cart'); ?></i> Penjualan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="laporan_penjualan.php" class="nav-link <?php echo ($current_page === 'laporan_penjualan.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('sales_report'); ?></i> Laporan Penjualan
                    </a>
                </li>
                <?php endif; ?>
                
                <?php if ($role === 'admin' || $role === 'gudang'): ?>
                <li class="nav-item">
                    <a href="barang.php" class="nav-link <?php echo ($current_page === 'barang.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('goods'); ?></i> Data barang
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pembelian.php" class="nav-link <?php echo ($current_page === 'pembelian.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('purchase'); ?></i> Pembelian
                    </a>
                </li>
                <li class="nav-item">
                    <a href="laporan_pembelian.php" class="nav-link <?php echo ($current_page === 'laporan_pembelian.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('purchase_report'); ?></i> Laporan Pembelian
                    </a>
                </li>
                <li class="nav-item">
                    <a href="stok.php" class="nav-link <?php echo ($current_page === 'stok.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('stock'); ?></i> Manajemen Stok
                    </a>
                </li>
                <?php endif; ?>
                
                <?php if ($role === 'admin'): ?>
                <li class="nav-item">
                    <a href="kategori.php" class="nav-link <?php echo ($current_page === 'kategori.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('category'); ?></i> Kategori barang
                    </a>
                </li>
                <li class="nav-item">
                    <a href="vendor.php" class="nav-link <?php echo ($current_page === 'vendor.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('vendor'); ?></i> Vendor
                    </a>
                </li>
                <li class="nav-item">
                    <a href="customer.php" class="nav-link <?php echo ($current_page === 'customer.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('customer'); ?></i> Customer
                    </a>
                </li>
                <li class="nav-item">
                    <a href="users.php" class="nav-link <?php echo ($current_page === 'users.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('users'); ?></i> Manajemen User
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pengaturan.php" class="nav-link <?php echo ($current_page === 'pengaturan.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('settings'); ?></i> Pengaturan
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a href="logout.php" class="nav-link <?php echo ($current_page === 'logout.php') ? 'active' : ''; ?>">
                        <i><?php echo minimartIcon('logout'); ?></i> Logout
                    </a>
                </li>
            </ul>
        </nav>
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <script>
        (function () {
            var container = document.querySelector('.main-container');
            var storageKey = 'posMinimartSidebarCollapsed';

            function isMobile() {
                return window.innerWidth <= 768;
            }

            // Apply saved desktop state immediately before main-content renders
            if (container && !isMobile() && localStorage.getItem(storageKey) === 'true') {
                container.classList.add('sidebar-collapsed');
            }

            document.addEventListener('DOMContentLoaded', function () {
                var toggleBtn = document.getElementById('sidebarToggle');
                var overlay = document.getElementById('sidebarOverlay');
                if (!container || !toggleBtn) return;

                function syncAriaExpanded() {
                    var expanded = isMobile()
                        ? container.classList.contains('sidebar-open')
                        : !container.classList.contains('sidebar-collapsed');
                    toggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                }

                toggleBtn.addEventListener('click', function () {
                    if (isMobile()) {
                        container.classList.toggle('sidebar-open');
                    } else {
                        var collapsed = container.classList.toggle('sidebar-collapsed');
                        localStorage.setItem(storageKey, collapsed ? 'true' : 'false');
                    }
                    syncAriaExpanded();
                });

                if (overlay) {
                    overlay.addEventListener('click', function () {
                        container.classList.remove('sidebar-open');
                        syncAriaExpanded();
                    });
                }

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && isMobile() && container.classList.contains('sidebar-open')) {
                        container.classList.remove('sidebar-open');
                        syncAriaExpanded();
                    }
                });

                window.addEventListener('resize', syncAriaExpanded);
                syncAriaExpanded();
            });
        })();
        </script>