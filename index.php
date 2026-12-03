<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendataan Lapangan - Sales Oxygen.id</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg overflow-hidden border border-slate-200">
        <div class="bg-gradient-to-r from-orange-500 to-amber-500 p-6 text-white text-center">
            <h1 class="text-2xl font-bold tracking-tight">OXYGEN.ID</h1>
            <p class="text-orange-100 text-sm mt-1">Form Pendataan Lapangan Sales</p>
        </div>

        <form id="salesForm" class="p-6 space-y-4">
            <div class="bg-slate-50 p-3 rounded-lg border border-slate-200 flex justify-between items-center text-xs text-slate-600">
                <span>Waktu Penginputan:</span>
                <span id="liveClock" class="font-semibold text-slate-800">Memuat waktu...</span>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Leader *</label>
                <input type="text" id="leader" name="Nama Leader" required placeholder="Masukkan nama leader"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-orange-500 outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Sales *</label>
                <input type="text" id="sales" name="Nama Sales" required placeholder="Masukkan nama lengkap sales"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-orange-500 outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Titik Koordinat (GPS) *</label>
                <div class="flex gap-2">
                    <input type="text" id="koordinat" name="Titik Koordinat" required readonly placeholder="Klik tombol ambil lokasi ->"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-slate-50 text-slate-700 text-sm outline-none">
                    <button type="button" onclick="getLocation()" id="btnLokasi"
                        class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2.5 rounded-lg text-sm font-medium whitespace-nowrap transition">
                        📍 Ambil GPS
                    </button>
                </div>
                <p id="gpsStatus" class="text-xs text-slate-500 mt-1">Pastikan GPS/Lokasi di HP aktif.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap / Patokan *</label>
                <textarea id="alamat" name="Alamat" rows="3" required placeholder="Contoh: Jl. Merdeka No. 12..."
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-orange-500 outline-none text-sm"></textarea>
            </div>

            <button type="submit" id="btnSubmit"
                class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-lg shadow-md transition text-sm">
                Kirim Data ke Spreadsheet
            </button>

            <div id="alertBox" class="hidden p-3.5 rounded-lg text-sm text-center font-medium"></div>
        </form>
    </div>

    <script>
        // GANTI DENGAN URL WEB APP GOOGLE APPS SCRIPT ANDA
        const scriptURL = 'URL_WEB_APP_ANDA';

        function updateClock() {
            const now = new Date();
            const options = { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
            document.getElementById('liveClock').textContent = now.toLocaleDateString('id-ID', options) + ' WIB';
        }
        setInterval(updateClock, 1000);
        updateClock();

        function getLocation() {
            const status = document.getElementById('gpsStatus');
            const inputKoordinat = document.getElementById('koordinat');
            const btnLokasi = document.getElementById('btnLokasi');

            if (!navigator.geolocation) {
                status.textContent = "Browser tidak mendukung GPS.";
                return;
            }

            btnLokasi.disabled = true;
            btnLokasi.textContent = "Mencari...";
            status.textContent = "Mengunci titik GPS...";

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    inputKoordinat.value = `${position.coords.latitude}, ${position.coords.longitude}`;
                    status.textContent = `Lokasi terkunci (Akurasi: ±${Math.round(position.coords.accuracy)}m)`;
                    status.className = "text-xs text-emerald-600 font-medium mt-1";
                    btnLokasi.disabled = false;
                    btnLokasi.textContent = "📍 Perbarui";
                },
                (error) => {
                    status.textContent = "Gagal mengambil lokasi. Pastikan izin GPS aktif.";
                    status.className = "text-xs text-red-500 mt-1";
                    btnLokasi.disabled = false;
                    btnLokasi.textContent = "📍 Coba Lagi";
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        }

        const form = document.getElementById('salesForm');
        const btnSubmit = document.getElementById('btnSubmit');
        const alertBox = document.getElementById('alertBox');

        form.addEventListener('submit', e => {
            e.preventDefault();

            if (!document.getElementById('koordinat').value) {
                alert("Silakan klik tombol 'Ambil GPS' terlebih dahulu!");
                return;
            }

            btnSubmit.disabled = true;
            btnSubmit.textContent = "Mengirim data...";
            alertBox.classList.add('hidden');

            fetch(scriptURL, { method: 'POST', body: new FormData(form) })
                .then(() => {
                    alertBox.textContent = "✅ Data berhasil masuk ke Spreadsheet!";
                    alertBox.className = "p-3.5 rounded-lg text-sm text-center font-medium bg-emerald-100 text-emerald-800 border border-emerald-200 block";

                    document.getElementById('koordinat').value = '';
                    document.getElementById('alamat').value = '';
                    document.getElementById('gpsStatus').textContent = 'Klik tombol Ambil GPS untuk titik baru.';
                    document.getElementById('gpsStatus').className = 'text-xs text-slate-500 mt-1';
                })
                .catch(() => {
                    alertBox.textContent = "❌ Gagal mengirim data. Periksa koneksi internet Anda.";
                    alertBox.className = "p-3.5 rounded-lg text-sm text-center font-medium bg-red-100 text-red-800 border border-red-200 block";
                })
                .finally(() => {
                    btnSubmit.disabled = false;
                    btnSubmit.textContent = "Kirim Data ke Spreadsheet";
                });
        });
    </script>
</body>
</html>