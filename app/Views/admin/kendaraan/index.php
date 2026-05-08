<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<div class="data-card">
    <div class="card-header" style="justify-content: space-between; align-items: center;">
        <h2 class="card-title">Kelola Data Kendaraan</h2>
        <div style="display: flex; gap: 10px;">
            <form action="" method="get" style="display: flex; gap: 5px;">
                <input type="text" name="q" value="<?= $keyword ?>" placeholder="Cari kendaraan..."
                    style="padding: 8px; border-radius: 6px; border: 1px solid var(--border); background: var(--bg-main); color: white;">
                <button type="submit" class="btn btn-primary"><i data-lucide="search" style="width: 16px;"></i></button>
            </form>
            <button class="btn btn-primary" onclick="showAddModal()"><i data-lucide="plus"></i> Tambah
                Kendaraan</button>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div style="padding: 0 24px; margin-top: 20px;">
            <div class="badge badge-danger" style="display: block; padding: 12px; font-size: 0.875rem;">
                <?= session()->getFlashdata('error') ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Plat Nomor</th>
                    <th>Jenis</th>
                    <th>Pemilik</th>
                    <th>Masa Aktif</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kendaraan as $k): ?>
                    <tr>
                        <td><strong><?= $k['plat_nomor'] ?></strong></td>
                        <td><?= $k['jenis_kendaraan'] ?></td>
                        <td><?= $k['pemilik'] ?></td>
                        <td style="font-size: 0.85rem;">
                            <?= date('d/m/Y', strtotime($k['tgl_mulai'])) ?> -
                            <?= date('d/m/Y', strtotime($k['tgl_akhir'])) ?>
                        </td>
                        <td>
                            <?php
                            $today = date('Y-m-d');
                            if ($today >= $k['tgl_mulai'] && $today <= $k['tgl_akhir']):
                                ?>
                                <span class="badge badge-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Expired</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn" onclick="showEditModal(<?= htmlspecialchars(json_encode($k)) ?>)"><i
                                    data-lucide="edit-3" style="width: 16px;"></i></button>
                            <a href="#"
                                onclick="return confirmDelete('<?= base_url('admin/kendaraan/delete/' . $k['id_kendaraan']) ?>')"
                                class="btn" style="color: var(--accent-rose);"><i data-lucide="trash-2"
                                    style="width: 16px;"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="custom-pagination">
        <?= $pager->links() ?>
    </div>
</div>

<!-- Modal Form -->
<div id="kendaraanModal" class="modal"
    style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.5); align-items:center; justify-content:center;">
    <div class="modal-content"
        style="background: var(--bg-card); padding:24px; border-radius:16px; width:450px; border: 1px solid var(--border);">
        <h3 id="modalTitle" style="margin-bottom:20px;">Tambah Kendaraan</h3>
        <form id="kendaraanForm" action="<?= base_url('admin/kendaraan') ?>" method="POST">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="display:block; font-size:0.75rem; color:var(--text-muted); margin-bottom:4px;">Plat
                        Nomor</label>
                    <input type="text" name="plat_nomor" id="plat_nomor" placeholder="B 1234 ABC" required
                        style="width:100%; padding:10px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white; text-transform: uppercase;">
                </div>
                <div>
                    <label
                        style="display:block; font-size:0.75rem; color:var(--text-muted); margin-bottom:4px;">Jenis</label>
                    <input type="text" name="jenis_kendaraan" id="jenis_kendaraan" placeholder="Mobil" required
                        style="width:100%; padding:10px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
                </div>
            </div>

            <div style="margin-bottom: 12px;">
                <label
                    style="display:block; font-size:0.75rem; color:var(--text-muted); margin-bottom:4px;">Warna</label>
                <input type="text" name="warna" id="warna" placeholder="Hitam" required
                    style="width:100%; padding:10px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display:block; font-size:0.75rem; color:var(--text-muted); margin-bottom:4px;">Nama
                    Pemilik</label>
                <input type="text" name="pemilik" id="id_pemilik" placeholder="Nama Lengkap" required
                    style="width:100%; padding:10px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            </div>

            <div id="durasi_container" style="margin-bottom: 20px;">
                <label id="durasi_label"
                    style="display:block; font-size:0.75rem; color:var(--text-muted); margin-bottom:4px;">Durasi Member
                    (Hari)</label>
                <input type="number" name="durasi_hari" id="durasi_hari" placeholder="Contoh: 30" required
                    style="width:100%; padding:10px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
                <small id="durasi_help" style="color: var(--text-muted); font-size: 0.7rem;">Mulai dari hari
                    ini.</small>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Simpan</button>
                <button type="button" class="btn" style="flex:1;" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('kendaraanModal');
    const form = document.getElementById('kendaraanForm');
    const title = document.getElementById('modalTitle');

    function showAddModal() {
        title.innerText = 'Tambah Kendaraan';
        form.action = '<?= base_url('admin/kendaraan') ?>';
        form.reset();

        document.getElementById('durasi_label').innerText = 'Durasi Member (Hari)';
        document.getElementById('durasi_help').innerText = 'Mulai dari hari ini.';
        document.getElementById('durasi_hari').value = 30;

        modal.style.display = 'flex';
    }

    function showEditModal(data) {
        title.innerText = 'Edit Kendaraan & Perpanjang Member';
        form.action = '<?= base_url('admin/kendaraan/update') ?>/' + data.id_kendaraan;

        document.getElementById('durasi_label').innerText = 'Perpanjang Member (Hari)';
        document.getElementById('durasi_help').innerText = 'Masa aktif akan diatur ulang menjadi [Hari Ini + Durasi]';
        document.getElementById('durasi_hari').value = 30;

        document.getElementById('plat_nomor').value = data.plat_nomor;
        document.getElementById('jenis_kendaraan').value = data.jenis_kendaraan;
        document.getElementById('warna').value = data.warna;
        document.getElementById('id_pemilik').value = data.pemilik;
        modal.style.display = 'flex';
    }

    function closeModal() {
        modal.style.display = 'none';
    }

    window.onclick = function (event) {
        if (event.target == modal) {
            closeModal();
        }
    }

    function confirmDelete(url) {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        })
        return false;
    }
</script>
<?= $this->endSection() ?>