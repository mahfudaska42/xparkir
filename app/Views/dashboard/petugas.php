<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<div class="welcome-box" style="margin-bottom: 32px;">
    <h1 style="font-size: 2rem; margin-bottom: 8px;">Semangat Kerja, <?= $nama ?>! 🛠️</h1>
    <p style="color: var(--text-muted);">Kelola transaksi masuk dan keluar kendaraan dengan cepat.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i data-lucide="arrow-down-right"></i></div>
        <div class="stat-value">45</div>
        <div class="stat-label">Masuk (Jam Ini)</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--accent-emerald);"><i
                data-lucide="arrow-up-right"></i></div>
        <div class="stat-value">32</div>
        <div class="stat-label">Keluar (Jam Ini)</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--accent-amber);"><i
                data-lucide="parking-square"></i></div>
        <div class="stat-value">128</div>
        <div class="stat-label">Slot Terisi</div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
    <div class="data-card">
        <div class="card-header">
            <h2 class="card-title">Input Kendaraan Masuk</h2>
        </div>
        <div style="padding: 24px;">
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.875rem; color: var(--text-muted); margin-bottom: 8px;">Plat
                    Nomor</label>
                <input type="text" placeholder="B 1234 ABC"
                    style="width: 100%; padding: 12px; background: var(--bg-main); border: 1px solid var(--border); border-radius: 8px; color: white; text-transform: uppercase; font-size: 1.25rem; font-weight: 700;">
            </div>
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 0.875rem; color: var(--text-muted); margin-bottom: 8px;">Jenis
                    Kendaraan</label>
                <select
                    style="width: 100%; padding: 12px; background: var(--bg-main); border: 1px solid var(--border); border-radius: 8px; color: white;">
                    <option>Motor</option>
                    <option>Mobil</option>
                    <option>Truk/Bus</option>
                </select>
            </div>
            <button class="btn btn-primary" style="width: 100%; justify-content: center; padding: 14px;"><i
                    data-lucide="plus-circle"></i> Catat Masuk & Cetak Struk</button>
        </div>
    </div>

    <div class="data-card">
        <div class="card-header">
            <h2 class="card-title">Transaksi Terakhir</h2>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Plat</th>
                        <th>Waktu Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>B 4567 XYZ</strong></td>
                        <td>09:45</td>
                        <td><button class="btn btn-primary"
                                style="padding: 4px 12px; font-size: 0.75rem;">Selesai</button></td>
                    </tr>
                    <tr>
                        <td><strong>D 8821 PP</strong></td>
                        <td>09:30</td>
                        <td><button class="btn btn-primary"
                                style="padding: 4px 12px; font-size: 0.75rem;">Selesai</button></td>
                    </tr>
                    <tr>
                        <td><strong>F 123 AA</strong></td>
                        <td>09:12</td>
                        <td><button class="btn btn-primary"
                                style="padding: 4px 12px; font-size: 0.75rem;">Selesai</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>