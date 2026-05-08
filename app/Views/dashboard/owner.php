<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<?php
$db = \Config\Database::connect();

// Revenue Today
$todayRevenue = $db->table('tb_transaksi')
    ->selectSum('biaya_total')
    ->where('DATE(waktu_keluar)', date('Y-m-d'))
    ->get()->getRow()->biaya_total ?? 0;

// Monthly Vehicles
$monthVehicles = $db->table('tb_transaksi')
    ->where('MONTH(waktu_masuk)', date('m'))
    ->where('YEAR(waktu_masuk)', date('Y'))
    ->countAllResults();

// Growth (Simplified)
$yesterdayRevenue = $db->table('tb_transaksi')
    ->selectSum('biaya_total')
    ->where('DATE(waktu_keluar)', date('Y-m-d', strtotime('-1 day')))
    ->get()->getRow()->biaya_total ?? 0;

$growth = 0;
if ($yesterdayRevenue > 0) {
    $growth = (($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100;
}
?>

<div class="welcome-box" style="margin-bottom: 32px;">
    <h1 style="font-size: 2rem; margin-bottom: 8px;">Ringkasan Bisnis, <?= $nama ?> 📈</h1>
    <p style="color: var(--text-muted);">Pantau pendapatan dan kinerja operasional parkir Anda.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--accent-emerald);"><i
                data-lucide="banknote"></i></div>
        <div class="stat-value">Rp <?= number_format($todayRevenue, 0, ',', '.') ?></div>
        <div class="stat-label">Pendapatan Hari Ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i data-lucide="trending-up"></i></div>
        <div class="stat-value"><?= ($growth >= 0 ? '+' : '') . number_format($growth, 1) ?>%</div>
        <div class="stat-label">Pertumbuhan (vs Kemarin)</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--accent-amber);"><i
                data-lucide="car"></i></div>
        <div class="stat-value"><?= number_format($monthVehicles, 0, ',', '.') ?></div>
        <div class="stat-label">Total Kendaraan (Bulan Ini)</div>
    </div>
</div>

<div class="data-card" style="margin-top: 32px; text-align: center; padding: 40px;">
    <i data-lucide="file-text" style="width: 48px; height: 48px; color: var(--primary); margin-bottom: 20px;"></i>
    <h2 style="margin-bottom: 12px;">Laporan Transaksi Lengkap</h2>
    <p style="color: var(--text-muted); margin-bottom: 24px;">Lihat rincian transaksi harian, total bulanan, dan cetak
        laporan resmi untuk arsip Anda.</p>
    <a href="<?= base_url('owner/laporan') ?>" class="btn btn-primary" style="padding: 12px 24px;">
        Buka Laporan Rekap <i data-lucide="arrow-right" style="margin-left: 8px;"></i>
    </a>
</div>
<?= $this->endSection() ?>