<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<div class="data-card">
    <div class="card-header" style="justify-content: space-between; align-items: center;">
        <h2 class="card-title">Kelola User</h2>
        <div style="display: flex; gap: 10px;">
            <form action="" method="get" style="display: flex; gap: 5px;">
                <input type="text" name="q" value="<?= $keyword ?>" placeholder="Cari user..."
                    style="padding: 8px; border-radius: 6px; border: 1px solid var(--border); background: var(--bg-main); color: white;">
                <button type="submit" class="btn btn-primary"><i data-lucide="search" style="width: 16px;"></i></button>
            </form>
            <button class="btn btn-primary" onclick="toggleModal('addModal')"><i data-lucide="plus"></i> Tambah
                User</button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <?= $u['username'] ?>
                        </td>
                        <td>
                            <?= $u['nama_lengkap'] ?>
                        </td>
                        <td><span class="badge badge-success">
                                <?= ucfirst($u['role']) ?>
                            </span></td>
                        <td>
                            <button class="btn" onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)"><i
                                    data-lucide="edit-3" style="width: 16px;"></i></button>
                            <button class="btn"
                                onclick="confirmDelete('<?= base_url('admin/users/delete/' . $u['id_user']) ?>')"
                                style="color: var(--accent-rose);"><i data-lucide="trash-2"
                                    style="width: 16px;"></i></button>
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

<!-- Add Modal -->
<div id="addModal" class="modal"
    style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.5); align-items:center; justify-content:center;">
    <div class="modal-content"
        style="background: var(--bg-card); padding:24px; border-radius:16px; width:400px; border: 1px solid var(--border);">
        <h3 style="margin-bottom:20px;">Tambah User</h3>
        <form action="<?= base_url('admin/users') ?>" method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required
                style="width:100%; padding:10px; margin-bottom:12px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            <input type="text" name="username" placeholder="Username" required
                style="width:100%; padding:10px; margin-bottom:12px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            <input type="password" name="password" placeholder="Password" required
                style="width:100%; padding:10px; margin-bottom:12px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            <select name="role" required
                style="width:100%; padding:10px; margin-bottom:20px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
                <option value="owner">Owner</option>
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
            </select>
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Simpan</button>
                <button type="button" class="btn" style="flex:1;" onclick="toggleModal('addModal')">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal"
    style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.5); align-items:center; justify-content:center;">
    <div class="modal-content"
        style="background: var(--bg-card); padding:24px; border-radius:16px; width:400px; border: 1px solid var(--border);">
        <h3 style="margin-bottom:20px;">Edit User</h3>
        <form id="editForm" action="" method="POST">
            <input type="text" id="edit_nama" name="nama" placeholder="Nama Lengkap" required
                style="width:100%; padding:10px; margin-bottom:12px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            <input type="text" id="edit_username" name="username" placeholder="Username" required
                style="width:100%; padding:10px; margin-bottom:12px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            <input type="password" name="password" placeholder="Password (Kosongkan jika tidak diubah)"
                style="width:100%; padding:10px; margin-bottom:12px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
            <select id="edit_role" name="role" required
                style="width:100%; padding:10px; margin-bottom:20px; background:var(--bg-main); border:1px solid var(--border); border-radius:8px; color:white;">
                <option value="owner">Owner</option>
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
            </select>
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Simpan</button>
                <button type="button" class="btn" style="flex:1;" onclick="toggleModal('editModal')">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        modal.style.display = modal.style.display === 'none' ? 'flex' : 'none';
    }

    function editUser(user) {
        document.getElementById('edit_nama').value = user.nama_lengkap;
        document.getElementById('edit_username').value = user.username;
        document.getElementById('edit_role').value = user.role.toLowerCase();

        // Update form action
        document.getElementById('editForm').action = '<?= base_url('admin/users/update/') ?>' + user.id_user;

        toggleModal('editModal');
    }

    function confirmDelete(url) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data user akan dihapus permanen!",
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
    }
</script>
<?= $this->endSection() ?>