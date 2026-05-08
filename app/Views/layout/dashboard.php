<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $title ?? 'Dashboard Parkir' ?> - SmartParking
    </title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i data-lucide="parking-circle"></i>
                    <span>ParkirPro</span>
                </div>
            </div>

            <div class="sidebar-menu">
                <p class="menu-label">Main Menu</p>
                <a href="<?= base_url('dashboard') ?>"
                    class="menu-item <?= ($segment == 'dashboard') ? 'active' : '' ?>">
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </a>

                <?php if ($role == 'Admin'): ?>
                    <p class="menu-label">Data Master</p>
                    <a href="<?= base_url('admin/users') ?>" class="menu-item <?= ($segment == 'users') ? 'active' : '' ?>">
                        <i data-lucide="users"></i>
                        <span>CRUD User</span>
                    </a>
                    <a href="<?= base_url('admin/tarif') ?>" class="menu-item <?= ($segment == 'tarif') ? 'active' : '' ?>">
                        <i data-lucide="banknote"></i>
                        <span>Tarif Parkir</span>
                    </a>
                    <a href="<?= base_url('admin/area') ?>" class="menu-item <?= ($segment == 'area') ? 'active' : '' ?>">
                        <i data-lucide="map-pin"></i>
                        <span>Area Parkir</span>
                    </a>
                    <a href="<?= base_url('admin/kendaraan') ?>"
                        class="menu-item <?= ($segment == 'kendaraan') ? 'active' : '' ?>">
                        <i data-lucide="car"></i>
                        <span>Data Kendaraan</span>
                    </a>
                    <p class="menu-label">System</p>
                    <a href="<?= base_url('admin/logs') ?>" class="menu-item <?= ($segment == 'logs') ? 'active' : '' ?>">
                        <i data-lucide="history"></i>
                        <span>Log Aktifitas</span>
                    </a>
                <?php endif; ?>

                <?php if ($role == 'Petugas'): ?>
                    <p class="menu-label">Layanan</p>
                    <a href="<?= base_url('petugas/kendaraan-masuk') ?>" target="_blank"
                        class="menu-item <?= ($segment == 'kendaraan_masuk') ? 'active' : '' ?>">
                        <i data-lucide="car"></i>
                        <span>Kendaraan Masuk</span>
                    </a>
                    <a href="<?= base_url('petugas/transaksi') ?>"
                        class="menu-item <?= ($segment == 'transaksi') ? 'active' : '' ?>">
                        <i data-lucide="arrow-right-left"></i>
                        <span>Checkout (Keluar)</span>
                    </a>
                <?php endif; ?>

                <?php if ($role == 'Owner'): ?>
                    <p class="menu-label">Laporan</p>
                    <a href="<?= base_url('owner/laporan') ?>"
                        class="menu-item <?= ($segment == 'laporan') ? 'active' : '' ?>">
                        <i data-lucide="file-text"></i>
                        <span>Rekap Transaksi</span>
                    </a>
                <?php endif; ?>

                <p class="menu-label">Akun</p>
                <a href="<?= base_url('logout') ?>" class="menu-item">
                    <i data-lucide="log-out"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <div class="search-bar">
                    <i data-lucide="search" style="color: var(--text-muted); width: 18px;"></i>
                    <input type="text" placeholder="Cari data...">
                </div>

                <div class="user-profile">
                    <div class="user-info">
                        <span class="user-name"><?= $nama ?></span>
                        <span class="user-role">
                            <?= $role ?>
                        </span>
                    </div>
                    <div class="avatar">
                        <?= substr($role, 0, 1) ?>
                    </div>
                </div>
            </header>

            <div class="content-wrapper fade-in">
                <?= $this->renderSection('content') ?>
            </div>
        </main>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('success') ?>',
                timer: 3000,
                showConfirmButton: false
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '<?= session()->getFlashdata('error') ?>',
            });
        <?php endif; ?>
    </script>
</body>

</html>