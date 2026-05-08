<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<div class="data-card">
    <div class="card-header" style="justify-content: space-between; align-items: center;">
        <h2 class="card-title">Daftar Transaksi Parkir</h2>
        <a href="<?= base_url('petugas/kendaraan-masuk') ?>" class="btn btn-primary">
            <i data-lucide="plus"></i> Kendaraan Masuk
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Plat Nomor</th>
                    <th>Area</th>
                    <th>Waktu Masuk</th>
                    <th>Waktu Keluar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transaksi as $t): ?>
                    <tr>
                        <td><strong>
                                <?= $t['plat_nomor'] ?>
                            </strong></td>
                        <td>
                            <?= $t['nama_area'] ?>
                        </td>
                        <td>
                            <?= date('d/m/Y H:i', strtotime($t['waktu_masuk'])) ?>
                        </td>
                        <td>
                            <?= $t['waktu_keluar'] ? date('d/m/Y H:i', strtotime($t['waktu_keluar'])) : '-' ?>
                        </td>
                        <td>
                            <span class="badge <?= $t['status'] == 'masuk' ? 'badge-primary' : 'badge-success' ?>">
                                <?= ucfirst($t['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($t['status'] == 'masuk'): ?>
                                <button class="btn btn-primary" style="padding: 4px 12px; font-size: 0.75rem;">
                                    Checkout
                                </button>
                            <?php else: ?>
                                <button class="btn" style="padding: 4px 12px; font-size: 0.75rem;" disabled>
                                    Selesai
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($transaksi)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px; color: var(--text-muted);">
                            Belum ada transaksi hari ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="custom-pagination">
        <?= $pager->links() ?>
    </div>
</div>
<?= $this->endSection() ?>