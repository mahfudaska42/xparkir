<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<div class="data-card">
    <div class="card-header" style="justify-content: space-between; align-items: center;">
        <h2 class="card-title">Kelola Area Parkir</h2>
        <div style="display: flex; gap: 10px;">
            <form action="" method="get" style="display: flex; gap: 5px;">
                <input type="text" name="q" value="<?= $keyword ?>" placeholder="Cari area..."
                    style="padding: 8px; border-radius: 6px; border: 1px solid var(--border); background: var(--bg-main); color: white;">
                <button type="submit" class="btn btn-primary"><i data-lucide="search" style="width: 16px;"></i></button>
            </form>
            <button class="btn btn-primary" onclick="showAddModal()"><i data-lucide="plus"></i> Tambah
                Area</button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-striped-columns">
            <thead>
                <tr>
                    <th>Nama Area</th>
                    <th>Kapasitas</th>
                    <th>Terisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($area as $a): ?>
                    <tr>
                        <td>
                            <?= $a['nama_area'] ?>
                        </td>
                        <td>
                            <?= $a['kapasitas'] ?>
                        </td>
                        <td>
                            <?= $a['terisi'] ?>
                        </td>
                        <td>
                            <button class="btn"
                                onclick="showEditModal('<?= $a['id_area'] ?>', '<?= $a['nama_area'] ?>', '<?= $a['kapasitas'] ?>')"><i
                                    data-lucide="edit-3" style="width: 16px;"></i></button>
                            <a href="#"
                                onclick="return confirmDelete('<?= base_url('admin/area/delete/' . $a['id_area']) ?>')"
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

<!-- Area Modal -->
<div id="areaModal" class="modal"
    style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.5); align-items:center; justify-content:center;">
    <div class="modal-content"
        style="background: var(--bg-card); padding:24px; border-radius:16px; width:400px; border: 1px solid var(--border);">
        <h3 id="modalTitle" style="margin-bottom:20px;">Tambah Area</h3>
        <form id="areaForm" action="<?= base_url('admin/area') ?>" method="POST">
            <input type="text" name="nama_area" id="nama_area" placeholder="Nama Area" required
                style="width:100%; padding:10px; margin-bottom:12px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            <input type="number" name="kapasitas" id="kapasitas" placeholder="Kapasitas" required
                style="width:100%; padding:10px; margin-bottom:20px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Simpan</button>
                <button type="button" class="btn" style="flex:1;" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('areaModal');
    const form = document.getElementById('areaForm');
    const title = document.getElementById('modalTitle');
    const namaInput = document.getElementById('nama_area');
    const kapasitasInput = document.getElementById('kapasitas');

    function showAddModal() {
        title.innerText = 'Tambah Area';
        form.action = '<?= base_url('admin/area') ?>';
        form.reset();
        modal.style.display = 'flex';
    }

    function showEditModal(id, nama, kapasitas) {
        title.innerText = 'Edit Area';
        form.action = '<?= base_url('admin/area/update') ?>/' + id;
        namaInput.value = nama;
        kapasitasInput.value = kapasitas;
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