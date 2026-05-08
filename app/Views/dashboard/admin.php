<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<div class="welcome-box" style="margin-bottom: 32px;">
    <h1 style="font-size: 2rem; margin-bottom: 8px;">Halo, <?= $nama ?>! 👋</h1>
    <p style="color: var(--text-muted);">Selamat datang kembali di panel kontrol sistem parkir.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i data-lucide="users"></i></div>
        <div class="stat-value">124</div>
        <div class="stat-label">Total Pengguna</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--accent-emerald);"><i
                data-lucide="map-pin"></i></div>
        <div class="stat-value">12</div>
        <div class="stat-label">Area Parkir</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--accent-amber);"><i
                data-lucide="car"></i></div>
        <div class="stat-value">850</div>
        <div class="stat-label">Kendaraan Hari Ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(244, 63, 94, 0.1); color: var(--accent-rose);"><i
                data-lucide="alert-circle"></i></div>
        <div class="stat-value">3</div>
        <div class="stat-label">Log Error</div>
    </div>
</div>

<div class="data-card">
    <div class="card-header">
        <h2 class="card-title">Pengguna Terbaru</h2>
        <button class="btn btn-primary"><i data-lucide="plus"></i> Tambah User</button>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Ahmad Fauzi</td>
                    <td>ahmad@example.com</td>
                    <td>Petugas</td>
                    <td><span class="badge badge-success">Aktif</span></td>
                    <td><button class="btn" style="padding: 4px;"><i data-lucide="edit-3"
                                style="width: 16px;"></i></button></td>
                </tr>
                <tr>
                    <td>Siti Aminah</td>
                    <td>siti@example.com</td>
                    <td>Petugas</td>
                    <td><span class="badge badge-success">Aktif</span></td>
                    <td><button class="btn" style="padding: 4px;"><i data-lucide="edit-3"
                                style="width: 16px;"></i></button></td>
                </tr>
                <tr>
                    <td>Budi Santoso</td>
                    <td>budi@owner.com</td>
                    <td>Owner</td>
                    <td><span class="badge badge-warning">Pending</span></td>
                    <td><button class="btn" style="padding: 4px;"><i data-lucide="edit-3"
                                style="width: 16px;"></i></button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>