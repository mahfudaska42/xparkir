<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<div class="data-card">
    <div class="card-header" style="justify-content: space-between; align-items: center;">
        <h2 class="card-title">Log Aktivitas System</h2>
        <form action="" method="get" style="display: flex; gap: 5px;">
            <input type="text" name="q" value="<?= $keyword ?>" placeholder="Cari log..."
                style="padding: 8px; border-radius: 6px; border: 1px solid var(--border); background: var(--bg-main); color: white;">
            <button type="submit" class="btn btn-primary"><i data-lucide="search" style="width: 16px;"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td style="white-space: nowrap; width: 150px;">
                            <?= date('d/m/Y H:i', strtotime($log['waktu_aktivitas'])) ?>
                        </td>
                        <td>
                            <?php
                            // Determine badge color based on activity text content
                            $badgeClass = 'badge-primary';
                            if (stripos($log['aktivitas'], 'INSERT') !== false)
                                $badgeClass = 'badge-success';
                            elseif (stripos($log['aktivitas'], 'DELETE') !== false)
                                $badgeClass = 'badge-danger';
                            elseif (stripos($log['aktivitas'], 'UPDATE') !== false)
                                $badgeClass = 'badge-warning';
                            ?>
                            <span class="badge <?= $badgeClass ?>" style="margin-right: 8px;">
                                <i data-lucide="activity" style="width: 12px; height: 12px; vertical-align: middle;"></i>
                            </span>
                            <?= $log['aktivitas'] ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding: 20px;">Belum ada aktivitas tercatat.</td>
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