<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<div class="data-card">
    <div class="card-header" style="justify-content: space-between; align-items: center;">
        <h2 class="card-title">Rekap Transaksi Bulanan</h2>
        <div style="display: flex; gap: 10px;" class="no-print">
            <form action="" method="get" id="filterForm" style="display: flex; gap: 5px;">
                <input type="month" name="bulan" value="<?= $tahun_ini ?>-<?= $bulan_ini ?>"
                    onchange="document.getElementById('filterForm').submit()"
                    style="padding: 8px; border-radius: 8px; background: var(--bg-main); color: white; border: 1px solid var(--border); cursor: pointer;">
            </form>
            <button class="btn btn-primary" onclick="window.print()">
                <i data-lucide="printer" style="width: 16px;"></i> Print
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>JUMLAH KENDARAAN</th>
                    <th>PENDAPATAN</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_global_kendaraan = 0;
                $total_global_pendapatan = 0;
                if (empty($rekap)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 40px;">Tidak ada data
                            transaksi di bulan ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rekap as $r):
                        $total_global_kendaraan += $r['jumlah_kendaraan'];
                        $total_global_pendapatan += $r['pendapatan'];
                        $isToday = ($r['tanggal'] == date('Y-m-d'));
                        ?>
                        <tr>
                            <td>
                                <?= date('d M Y', strtotime($r['tanggal'])) ?>
                            </td>
                            <td>
                                <?= number_format($r['jumlah_kendaraan'], 0, ',', '.') ?>
                            </td>
                            <td>Rp
                                <?= number_format($r['pendapatan'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <?php if ($isToday): ?>
                                    <span class="badge"
                                        style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.2);">Processing</span>
                                <?php else: ?>
                                    <span class="badge"
                                        style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">Closed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($rekap)): ?>
                <tfoot style="border-top: 2px solid var(--border);">
                    <tr style="font-weight: 800; background: rgba(59, 130, 246, 0.05);">
                        <td>TOTAL BULAN INI</td>
                        <td>
                            <?= number_format($total_global_kendaraan, 0, ',', '.') ?>
                        </td>
                        <td colspan="2" style="color: var(--primary);">Rp
                            <?= number_format($total_global_pendapatan, 0, ',', '.') ?>
                        </td>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<style>
    @media print {

        .sidebar,
        .top-bar,
        .no-print,
        .btn,
        .card-header form {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
            padding: 0 !important;
        }

        .data-card {
            border: none !important;
            background: white !important;
            color: black !important;
        }

        .table th,
        .table td {
            color: black !important;
            border-color: #ddd !important;
        }

        .card-title {
            color: black !important;
            text-align: center;
            width: 100%;
            margin-bottom: 30px;
        }

        .badge {
            border: 1px solid #ddd !important;
            color: black !important;
            background: none !important;
        }
    }
</style>
<?= $this->endSection() ?>