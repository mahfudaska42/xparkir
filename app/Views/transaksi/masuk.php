<?= $this->extend('layout/blank') ?>

<?= $this->section('content') ?>
<div
    style="height: 100vh; display: flex; flex-direction: column; padding: 20px 40px; box-sizing: border-box; color: white; background: var(--bg-main);">

    <div style="display: grid; grid-template-columns: 70% 1fr; gap: 40px; flex: 1; min-height: 0;">

        <!-- KOLOM KIRI: Kamera & Tombol -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <!-- Area Kamera -->
            <div id="camera-container"
                style="position: relative; background: #000; border-radius: 20px; overflow: hidden; border: 2px solid var(--border); ">
                <video id="video" height="100%" autoplay playsinline style="object-fit: cover;"></video>
                <canvas id="canvas" style="display:none;"></canvas>
            </div>

            <!-- Tombol Masuk -->
            <button id="btn-masuk"
                style="width: 100%; padding: 40px; border: none; border-radius: 20px; background: linear-gradient(135deg, var(--primary), #3b82f6); color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 20px; transition: all 0.2s; box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);">
                <i data-lucide="arrow-right-circle" style="width: 48px; height: 48px;"></i>
                <span style="font-size: 4rem; font-weight: 900; letter-spacing: 5px;">MASUK</span>
            </button>
        </div>

        <!-- KOLOM KANAN: Waktu & Kuota -->
        <div style="display: flex; flex-direction: column; gap: 30px; min-width: 0;">
            <!-- Waktu Real-time -->
            <div
                style="background: var(--bg-card); padding: 30px; border-radius: 20px; border: 1px solid var(--border); text-align: center; width: 100%; box-sizing: border-box;">
                <div id="clock-date"
                    style="font-size: 1.5rem; color: var(--text-muted); margin-bottom: 5px; font-weight: 500; white-space: nowrap;">
                    -</div>
                <div id="clock-time"
                    style="font-size: 5rem; font-weight: 800; color: var(--primary); line-height: 1; font-variant-numeric: tabular-nums;">
                    00:00:00</div>
            </div>

            <!-- Sisa Kuota Parkir -->
            <div style="flex: 1; display: flex; flex-direction: column; gap: 20px;">
                <h3 style="margin: 0; color: var(--text-muted); font-size: 1.2rem; letter-spacing: 2px;">SISA KUOTA
                    PARKIR</h3>
                <div style="display: grid; grid-template-columns: 1fr; gap: 15px; overflow-y: auto;">
                    <?php foreach ($areas as $area): ?>
                        <div class="quota-card"
                            style="background: var(--bg-card); padding: 20px; border-radius: 16px; border: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-size: 1.2rem; font-weight: 600; color: white;">
                                    <?= strtoupper($area['nama_area']) ?>
                                </div>
                                <div style="font-size: 0.9rem; color: var(--text-muted);">Kapasitas Total:
                                    <?= $area['kapasitas'] ?>
                                </div>
                            </div>
                            <?php
                            $sisa = $area['kapasitas'] - $area['terisi'];
                            $color = $sisa > 10 ? '#10b981' : ($sisa > 0 ? '#f59e0b' : '#ef4444');
                            ?>
                            <div style="text-align: right;">
                                <div style="font-size: 2.5rem; font-weight: 800; color: <?= $color ?>;"><?= $sisa ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">TERSISA</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    @keyframes pulse {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.3;
        }

        100% {
            opacity: 1;
        }
    }

    .quota-card {
        transition: transform 0.2s, border-color 0.2s;
    }

    .quota-card:hover {
        transform: translateX(10px);
        border-color: var(--primary);
    }

    #btn-masuk:active {
        transform: scale(0.95);
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    const video = document.getElementById('video');
    const btnMasuk = document.getElementById('btn-masuk');

    // Jam Real-time
    function updateClock() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('clock-date').innerText = now.toLocaleDateString('id-ID', options).toUpperCase();
        document.getElementById('clock-time').innerText = now.toLocaleTimeString('id-ID', { hour12: false });
    }
    setInterval(updateClock, 1000);
    updateClock();

    async function startCamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: "environment", width: { ideal: 1280 }, height: { ideal: 720 } }
            });
            video.srcObject = stream;
        } catch (err) {
            console.error(err);
            Swal.fire('Gagal', 'Kamera tidak terdeteksi.', 'error');
        }
    }

    btnMasuk.addEventListener('click', async () => {
        btnMasuk.disabled = true;
        btnMasuk.style.opacity = "0.7";
        btnMasuk.innerHTML = '<span style="font-size: 3rem;">PRINTING...</span>';

        const canvas = document.createElement('canvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        const photoData = canvas.toDataURL('image/jpeg', 0.8);

        const formData = new URLSearchParams();
        formData.append('foto', photoData);

        try {
            const response = await fetch('<?= base_url('petugas/proses-masuk') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData
            });

            const res = await response.json();

            if (res.status === 'success') {
                // Print handling
                handlePrintTicket(res.data);
                location.reload();
            } else {
                Swal.fire('Penuh', res.message, 'warning').then(() => {
                    location.reload();
                });
            }
        } catch (error) {
            console.error(error);
            Swal.fire('Error', 'Kesalahan sistem.', 'error').then(() => {
                location.reload();
            });
        }
    });

    function handlePrintTicket(data) {
        const printWindow = window.open('', '', 'height=600,width=400');
        printWindow.document.write('<html><head><title>Print Ticket</title>');
        printWindow.document.write('</head><body style="margin:0; font-family: Courier, monospace; text-align: center;">');
        printWindow.document.write('<div style="width: 250px; margin: auto; padding: 20px; border: 1px solid #000;">');
        printWindow.document.write('<h2 style="margin:0;">PARKIR</h2>');
        printWindow.document.write('<hr>');
        printWindow.document.write('<div id="bc-container" style="margin: 10px 0;"><svg id="barcode"></svg></div>');
        printWindow.document.write('<div style="text-align: left; font-size: 12px;">');
        printWindow.document.write('Tgl: ' + data.waktu_masuk + '<br>');
        printWindow.document.write('Estimasi Area Kosong: ' + data.area + '<br>');
        printWindow.document.write('</div>');
        printWindow.document.write('<hr><p style="font-size: 10px;">SIMPAN TIKET INI</p>');
        printWindow.document.write('</div>');

        // Use JsBarcode in print window
        const script = printWindow.document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js';
        script.onload = () => {
            printWindow.JsBarcode("#barcode", data.id_parkir, { format: "CODE128", width: 2, height: 40 });
            setTimeout(() => {
                printWindow.print();
                printWindow.close();
            }, 500);
        };
        printWindow.document.head.appendChild(script);
    }

    startCamera();
</script>
<?= $this->endSection() ?>