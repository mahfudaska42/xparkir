<?= $this->extend('layout/dashboard') ?>

<?= $this->section('content') ?>
<div style="display: grid; grid-template-columns: 1fr 350px; gap: 24px;">
    <!-- Bagian Scan dan Input -->
    <div>
        <div class="data-card" style="margin-bottom: 24px;">
            <div class="card-header">
                <h2 class="card-title">Checkout Kendaraan Keluar</h2>
            </div>
            <div style="padding: 24px;">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: var(--text-muted); margin-bottom: 8px;">Scan Barcode / Input ID
                        Parkir</label>
                    <div style="display: flex; gap: 12px;">
                        <input type="text" id="id_parkir_input" placeholder="Contoh: 123"
                            style="flex: 1; padding: 12px; background: var(--bg-main); border: 1px solid var(--border); border-radius: 8px; color: white; font-size: 1.1rem;">
                        <button id="btn-cari" class="btn btn-primary">
                            <i data-lucide="search" style="width: 18px; margin-right: 8px;"></i> Cari
                        </button>
                    </div>
                </div>

                <div id="checkout-details"
                    style="display: none; border-top: 1px solid var(--border); padding-top: 24px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <div>
                            <h3 style="margin: 0 0 15px 0; color: var(--primary);">Informasi Parkir</h3>
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                <div style="display: flex; justify-content: space-between;">
                                    <span style="color: var(--text-muted);">Waktu Masuk</span>
                                    <span id="disp-waktu-masuk" style="color: white; font-weight: 500;">-</span>
                                </div>
                                <div style="display: flex; justify-content: space-between;">
                                    <span style="color: var(--text-muted);">Waktu Keluar</span>
                                    <span id="disp-waktu-keluar" style="color: white; font-weight: 500;">-</span>
                                </div>
                                <div style="display: flex; justify-content: space-between;">
                                    <span style="color: var(--text-muted);">Durasi</span>
                                    <span id="disp-durasi" style="color: white; font-weight: 500;">-</span>
                                </div>
                            </div>

                            <div style="margin-top: 24px;">
                                <label style="display: block; color: var(--text-muted); margin-bottom: 8px;">Plat
                                    Nomor</label>
                                <input type="text" id="plat_nomor" placeholder="B 1234 ABC"
                                    style="width: 100%; padding: 12px; background: var(--bg-main); border: 1px solid var(--border); border-radius: 8px; color: white; text-transform: uppercase; font-weight: bold; font-size: 1.2rem;">
                            </div>

                            <div style="margin-top: 20px;">
                                <label style="display: block; color: var(--text-muted); margin-bottom: 8px;">Jenis
                                    Kendaraan</label>
                                <select id="id_tarif"
                                    style="width: 100%; padding: 12px; background: var(--bg-main); border: 1px solid var(--border); border-radius: 8px; color: white;">
                                    <?php foreach ($tarifs as $t): ?>
                                        <option value="<?= $t['id_tarif'] ?>">
                                            <?= strtoupper($t['jenis_kendaraan']) ?> (Rp
                                            <?= number_format($t['tarif_per_jam'], 0, ',', '.') ?>/jam)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div>
                            <h3 style="margin: 0 0 15px 0; color: var(--primary);">Bukti Foto Masuk</h3>
                            <div
                                style="background: var(--bg-main); border-radius: 12px; overflow: hidden; border: 1px solid var(--border); min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                <img id="disp-foto" src="" alt="Foto Kendaraan"
                                    style="width: 100%; height: auto; max-height: 450px; display: none;">
                                <div id="no-foto"
                                    style="width: 100%; height: 200px; display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                                    <i data-lucide="image-off" style="width: 48px; height: 48px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        style="margin-top: 32px; padding: 20px; background: rgba(59, 130, 246, 0.1); border: 1px solid var(--primary); border-radius: 12px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="display: block; color: var(--text-muted); font-size: 0.9rem;">Estimasi
                                Biaya</span>
                            <span id="disp-biaya" style="font-size: 2rem; font-weight: 800; color: var(--primary);">Rp
                                0</span>
                        </div>
                        <button id="btn-bayar" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
                            Selesaikan Transaksi & Cetak Struk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Stats -->
    <div style="display: flex; flex-direction: column; gap: 24px;">
        <div class="data-card" style="padding: 24px; text-align: center;">
            <i data-lucide="car" style="width: 48px; height: 48px; color: var(--primary); margin-bottom: 12px;"></i>
            <h3 style="margin: 0; font-size: 1.5rem;">
                <?= $stats['masuk'] ?>
            </h3>
            <p style="color: var(--text-muted); margin: 4px 0 0 0;">Kendaraan di Dalam</p>
        </div>
        <div class="data-card" style="padding: 24px; text-align: center;">
            <i data-lucide="check-circle"
                style="width: 48px; height: 48px; color: var(--accent-emerald); margin-bottom: 12px;"></i>
            <h3 style="margin: 0; font-size: 1.5rem;">
                <?= $stats['total_hari_ini'] ?>
            </h3>
            <p style="color: var(--text-muted); margin: 4px 0 0 0;">Total Hari Ini</p>
        </div>
    </div>
</div>

<!-- Print Template (Hidden) -->
<div id="print-struk" style="display: none;">
    <div
        style="width: 300px; padding: 20px; font-family: 'Courier New', Courier, monospace; text-align: center; color: black; background: white; border: 1px solid #000;">
        <h2 style="margin: 0; font-size: 18px;">SmartParking</h2>
        <p style="margin: 5px 0; font-size: 12px;">Jl. Raya Parkir No. 123</p>
        <hr style="border: 0; border-top: 1px dashed #000;">
        <p style="font-weight: bold; margin: 10px 0;">STRUK PEMBAYARAN</p>

        <div style="text-align: left; font-size: 13px;">
            <pre style="margin: 3px 0;">No Tiket: <span id="s-id"></span></pre>
            <pre style="margin: 3px 0;">Plat    : <span id="s-plat"></span></pre>
            <pre style="margin: 3px 0;">Jenis   : <span id="s-jenis"></span></pre>
            <pre style="margin: 3px 0;">Area    : <span id="s-area"></span></pre>
            <hr style="border: 0; border-top: 1px dashed #000;">
            <pre style="margin: 3px 0;">Masuk   : <span id="s-masuk"></span></pre>
            <pre style="margin: 3px 0;">Keluar  : <span id="s-keluar"></span></pre>
            <pre style="margin: 3px 0;">Durasi  : <span id="s-durasi"></span></pre>
            <hr style="border: 0; border-top: 1px dashed #000;">
            <pre style="margin: 3px 0; font-weight: bold;">TOTAL   : <span id="s-total"></span></pre>
        </div>

        <hr style="border: 0; border-top: 1px dashed #000;">
        <p style="font-size: 11px; margin-top: 10px;">Terima Kasih Atas Kunjungan Anda<br>Semoga Selamat Sampai Tujuan
        </p>
    </div>
</div>

<script>
    const btnCari = document.getElementById('btn-cari');
    const inputId = document.getElementById('id_parkir_input');
    const details = document.getElementById('checkout-details');
    const btnBayar = document.getElementById('btn-bayar');

    btnCari.onclick = async () => {
        const id = inputId.value;
        if (!id) return;

        try {
            const res = await fetch('<?= base_url('petugas/get-checkout-data') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id_parkir=' + id
            }).then(r => r.json());

            if (res.status === 'success') {
                details.style.display = 'block';
                document.getElementById('disp-waktu-masuk').innerText = res.data.waktu_masuk;
                document.getElementById('disp-waktu-keluar').innerText = res.data.waktu_keluar;
                document.getElementById('disp-durasi').innerText = res.data.durasi_jam + ' Jam';

                if (res.data.foto) {
                    document.getElementById('disp-foto').src = res.data.foto;
                    document.getElementById('disp-foto').style.display = 'block';
                    document.getElementById('no-foto').style.display = 'none';
                } else {
                    document.getElementById('disp-foto').style.display = 'none';
                    document.getElementById('no-foto').style.display = 'flex';
                }

                // Initial cost calculation
                isMember = false; // Reset member status for new ID
                document.getElementById('plat_nomor').value = ''; // Clear previous plat
                checkMembership(); // Trigger UI reset
                updateCost();
            } else {
                Swal.fire('Gagal', res.message, 'error');
                details.style.display = 'none';
            }
        } catch (e) {
            console.error(e);
            Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
        }
    };

    let isMember = false;

    async function checkMembership() {
        const plat = document.getElementById('plat_nomor').value.trim();

        if (plat.length < 3) {
            isMember = false;
            resetMemberUI();
            updateCost();
            return;
        }

        try {
            const res = await fetch('<?= base_url('petugas/check-member') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'plat_nomor=' + plat
            }).then(r => r.json());

            if (res.status === 'success') {
                isMember = true;
                applyMemberUI('success', 'MEMBER AKTIF');
            } else if (res.status === 'expired') {
                isMember = false;
                applyMemberUI('warning', 'MEMBER EXPIRED');
            } else {
                isMember = false;
                resetMemberUI();
            }

            updateCost();
        } catch (e) {
            console.error(e);
        }
    }

    function applyMemberUI(status, label) {
        const platInput = document.getElementById('plat_nomor');
        const tarifSelect = document.getElementById('id_tarif');
        const color = status === 'success' ? '#10b981' : '#f59e0b';

        platInput.style.borderColor = color;
        platInput.style.boxShadow = `0 0 10px ${color}33`;

        if (status === 'success') {
            tarifSelect.disabled = true;
            tarifSelect.style.opacity = '0.5';
        } else {
            tarifSelect.disabled = false;
            tarifSelect.style.opacity = '1';
        }
    }

    function resetMemberUI() {
        const platInput = document.getElementById('plat_nomor');
        const tarifSelect = document.getElementById('id_tarif');
        platInput.style.borderColor = 'var(--border)';
        platInput.style.boxShadow = 'none';
        tarifSelect.disabled = false;
        tarifSelect.style.opacity = '1';
    }

    document.getElementById('plat_nomor').addEventListener('input', () => {
        // Debounce simple
        clearTimeout(window.memberTimer);
        window.memberTimer = setTimeout(checkMembership, 500);
    });

    function updateCost() {
        if (isMember) {
            document.getElementById('disp-biaya').innerText = 'Rp 0 (MEMBER)';
            return;
        }

        const durasiStr = document.getElementById('disp-durasi').innerText;
        const durasi = parseInt(durasiStr);
        const tarifSelect = document.getElementById('id_tarif');
        const selectedOption = tarifSelect.options[tarifSelect.selectedIndex].text;
        const tarifMatch = selectedOption.match(/Rp\s*([\d.]+)/);

        if (tarifMatch) {
            const tarif = parseInt(tarifMatch[1].replace(/\./g, ''));
            const biaya = durasi * tarif;
            document.getElementById('disp-biaya').innerText = 'Rp ' + biaya.toLocaleString('id-ID');
        }
    }

    document.getElementById('id_tarif').onchange = updateCost;

    btnBayar.onclick = async () => {
        const id = inputId.value;
        const id_tarif = document.getElementById('id_tarif').value;
        const plat = document.getElementById('plat_nomor').value;

        if (!plat) {
            Swal.fire('Perhatian', 'Plat nomor harus diisi.', 'warning');
            return;
        }

        try {
            const res = await fetch('<?= base_url('petugas/proses-keluar') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id_parkir=${id}&id_tarif=${id_tarif}&plat_nomor=${plat}`
            }).then(r => r.json());

            if (res.status === 'success') {
                // Fill Print Data
                document.getElementById('s-id').innerText = res.data.id_parkir;
                document.getElementById('s-plat').innerText = res.data.plat_nomor;
                document.getElementById('s-jenis').innerText = res.data.jenis;
                document.getElementById('s-area').innerText = res.data.area;
                document.getElementById('s-masuk').innerText = res.data.waktu_masuk;
                document.getElementById('s-keluar').innerText = res.data.waktu_keluar;
                document.getElementById('s-durasi').innerText = res.data.durasi;
                document.getElementById('s-total').innerText = 'Rp ' + res.data.biaya.toLocaleString('id-ID');

                // Print
                handlePrint();
                location.reload();
            } else {
                Swal.fire('Gagal', res.message, 'error');
            }
        } catch (e) {
            console.error(e);
            Swal.fire('Error', 'Gagal memproses transaksi.', 'error');
        }
    };

    function handlePrint() {
        const printContent = document.getElementById('print-struk').innerHTML;
        const printWindow = window.open('', '', 'height=600,width=400');
        printWindow.document.write('<html><head><title>Struk Parkir</title></head><body>');
        printWindow.document.write(printContent);
        printWindow.document.write('</body></html>');
        printWindow.document.close();

        setTimeout(() => {
            printWindow.print();
            printWindow.close();
        }, 500);
    }

    // Auto trigger search on Enter
    inputId.onkeypress = (e) => {
        if (e.key === 'Enter') btnCari.click();
    };
</script>
<?= $this->endSection() ?>