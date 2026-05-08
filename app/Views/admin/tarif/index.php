<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<div class="data-card">
    <div class="card-header" style="justify-content: space-between; align-items: center;">
        <h2 class="card-title">Kelola Tarif Parkir</h2>
        <div style="display: flex; gap: 10px;">
            <form action="" method="get" style="display: flex; gap: 5px;">
                <input type="text" name="q" value="<?= $keyword ?>" placeholder="Cari tarif..."
                    style="padding: 8px; border-radius: 6px; border: 1px solid var(--border); background: var(--bg-main); color: white;">
                <button type="submit" class="btn btn-primary"><i data-lucide="search" style="width: 16px;"></i></button>
            </form>
            <button class="btn btn-primary" onclick="showAddModal()"><i data-lucide="plus"></i> Tambah
                Tarif</button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Jenis Kendaraan</th>
                    <th>Tarif / Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tarif as $t): ?>
                    <tr>
                        <td>
                            <?= ucfirst($t['jenis_kendaraan']) ?>
                        </td>
                        <td>Rp
                            <?= number_format($t['tarif_per_jam'], 0, ',', '.') ?>
                        </td>
                        <td>
                            <button class="btn"
                                onclick="showEditModal('<?= $t['id_tarif'] ?>', '<?= $t['jenis_kendaraan'] ?>', '<?= $t['tarif_per_jam'] ?>')"><i
                                    data-lucide="edit-3" style="width: 16px;"></i></button>
                            <a href="#"
                                onclick="return confirmDelete('<?= base_url('admin/tarif/delete/' . $t['id_tarif']) ?>')"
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

<!-- Tarif Modal -->
<div id="tarifModal" class="modal"
    style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.5); align-items:center; justify-content:center;">
    <div class="modal-content"
        style="background: var(--bg-card); padding:24px; border-radius:16px; width:400px; border: 1px solid var(--border);">
        <h3 id="modalTitle" style="margin-bottom:20px;">Tambah Tarif</h3>
        <form id="tarifForm" action="<?= base_url('admin/tarif') ?>" method="POST">

            <input type="text" name="jenis" id="jenis" placeholder="Jenis Kendaraan" required
                style="width:100%; padding:10px; margin-bottom:20px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            <div style="display:flex; gap:10px;"></div>
            <input type="number" name="biaya" id="biaya" placeholder="Tarif per Jam" required
                style="width:100%; padding:10px; margin-bottom:20px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Simpan</button>
                <button type="button" class="btn" style="flex:1;" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('tarifModal');
    const form = document.getElementById('tarifForm');
    const title = document.getElementById('modalTitle');
    const jenisInput = document.getElementById('jenis');
    const biayaInput = document.getElementById('biaya');

    function showAddModal() {
        title.innerText = 'Tambah Tarif';
        form.action = '<?= base_url('admin/tarif') ?>';
        form.reset();
        modal.style.display = 'flex';
    }

    function showEditModal(id, jenis, biaya) {
        title.innerText = 'Edit Tarif';
        form.action = '<?= base_url('admin/tarif/update') ?>/' + id;
        jenisInput.value = jenis;
        biayaInput.value = biaya;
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