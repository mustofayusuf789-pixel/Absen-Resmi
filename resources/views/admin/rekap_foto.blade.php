<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto Rekapan - Hitung Ulang Syarat 80%</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-800">

    <div class="max-w-6xl mx-auto py-8 px-4">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Hitung Ulang Rekap Absensi (Standar 80%)</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Upload foto tabel rekapan lama (75%) untuk membaca data otomatis dan mengecek siswa yang belum memenuhi syarat minimal <strong>80% kehadiran</strong>.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Card Upload Foto -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                <!-- Input File -->
                <div class="md:col-span-2 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">1. Pilih Foto Tabel Rekapan</label>
                        <input type="file" id="fotoInput" accept="image/*"
                            class="block w-full text-sm text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer border border-slate-300 rounded-lg p-1.5">
                        <p class="text-xs text-slate-500 mt-1.5">
                            Tips agar pembacaan akurat 100%: pastikan foto terang, lurus (tidak miring), dan baris angka Hadir/Sakit/Izin/Alpa terlihat jelas.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Filter / Label Kelas (Opsional)</label>
                            <select id="kelasSelect" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                                <option value="">-- Semua / Sesuai Foto --</option>
                                @foreach($daftarKelas as $kelas)
                                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Syarat Minimal Kehadiran (%)</label>
                            <input type="number" id="targetPersen" value="80" min="1" max="100"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm font-bold text-emerald-700 bg-emerald-50">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <button type="button" id="btnProsesOcr" disabled
                            class="px-5 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 disabled:opacity-40 disabled:cursor-not-allowed transition">
                            🔍 Baca Foto & Hitung Ulang (80%)
                        </button>
                        <button type="button" id="btnTambahBaris"
                            class="px-4 py-2.5 bg-slate-200 text-slate-800 text-sm font-semibold rounded-lg hover:bg-slate-300 transition">
                            + Tambah Baris Manual
                        </button>
                    </div>

                    <!-- Progress Bar OCR -->
                    <div id="progressContainer" class="hidden space-y-1.5 pt-2">
                        <div class="flex justify-between text-xs font-medium text-blue-700">
                            <span id="progressStatus">Mempersiapkan mesin pembaca gambar...</span>
                            <span id="progressPercent">0%</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-2.5">
                            <div id="progressBar" class="bg-blue-600 h-2.5 rounded-full transition-all duration-200" style="width: 0%"></div>
                        </div>
                    </div>
                </div>

                <!-- Preview Gambar -->
                <div class="border border-dashed border-slate-300 rounded-xl p-3 bg-slate-50 flex flex-col items-center justify-center min-h-[190px]">
                    <img id="previewImg" src="" alt="Preview Rekapan" class="hidden max-h-52 rounded-lg object-contain shadow-sm">
                    <span id="previewPlaceholder" class="text-xs text-slate-400 text-center">Pratinjau foto rekapan akan muncul di sini</span>
                </div>
            </div>
        </div>

        <!-- Ringkasan Statistik -->
        <div id="summaryCards" class="hidden grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-xs text-slate-500 font-medium">Total Siswa Terbaca</p>
                <p id="statTotal" class="text-2xl font-bold text-slate-800 mt-1">0</p>
            </div>
            <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-200 shadow-sm">
                <p class="text-xs text-emerald-700 font-medium">Memenuhi Syarat (≥ <span class="labelTarget">80</span>%)</p>
                <p id="statMemenuhi" class="text-2xl font-bold text-emerald-700 mt-1">0</p>
            </div>
            <div class="bg-rose-50 p-4 rounded-xl border border-rose-200 shadow-sm">
                <p class="text-xs text-rose-700 font-medium">Belum Memenuhi (&lt; <span class="labelTarget">80</span>%)</p>
                <p id="statKurang" class="text-2xl font-bold text-rose-700 mt-1">0</p>
            </div>
        </div>

        <!-- Tabel Hasil Perhitungan -->
        <div id="resultSection" class="hidden bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-6">
            <div class="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50">
                <div>
                    <h2 class="font-bold text-slate-800">Hasil Perhitungan Ulang Kehadiran</h2>
                    <p class="text-xs text-slate-500">Angka di tabel bisa langsung diklik & diubah jika ada huruf/angka hasil scan foto yang kurang pas.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" id="btnFilterKurang"
                        class="px-3.5 py-2 bg-rose-100 text-rose-800 border border-rose-300 rounded-lg text-xs font-semibold hover:bg-rose-200">
                        Tampilkan Hanya yang Belum Memenuhi
                    </button>
                    <button type="button" id="btnExportExcel"
                        class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold hover:bg-emerald-700 shadow-sm">
                        📥 Download Rekap Baru (80%)
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="tabelRekap" class="w-full text-sm text-left border-collapse">
                    <thead class="bg-slate-800 text-white text-xs uppercase">
                        <tr>
                            <th class="py-3 px-3 text-center w-12">No</th>
                            <th class="py-3 px-3">Nama Siswa</th>
                            <th class="py-3 px-3 text-center w-20 bg-emerald-900">Hadir</th>
                            <th class="py-3 px-3 text-center w-20 bg-amber-900">Sakit</th>
                            <th class="py-3 px-3 text-center w-20 bg-sky-900">Izin</th>
                            <th class="py-3 px-3 text-center w-20 bg-rose-900">Alpa</th>
                            <th class="py-3 px-3 text-center w-20">Total</th>
                            <th class="py-3 px-3 text-center w-24">Persentase</th>
                            <th class="py-3 px-3 text-center">Status Syarat (80%)</th>
                            <th class="py-3 px-3">Keterangan / Kekurangan</th>
                            <th class="py-3 px-2 text-center w-12">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyRekap" class="divide-y divide-slate-200"></tbody>
                </table>
            </div>
        </div>

        <!-- Raw Teks OCR (Bantuan jika format tabel foto berbeda) -->
        <div id="rawOcrBox" class="hidden bg-white rounded-xl border border-slate-200 p-4">
            <details>
                <summary class="text-xs font-semibold text-slate-600 cursor-pointer">Lihat Teks Mentah Hasil Scan Foto (Untuk Debugging)</summary>
                <pre id="rawOcrText" class="mt-3 p-3 bg-slate-900 text-emerald-300 text-xs rounded-lg overflow-x-auto whitespace-pre-wrap"></pre>
            </details>
        </div>
    </div>

    <script>
        const fotoInput = document.getElementById('fotoInput');
        const previewImg = document.getElementById('previewImg');
        const previewPlaceholder = document.getElementById('previewPlaceholder');
        const btnProsesOcr = document.getElementById('btnProsesOcr');
        const btnTambahBaris = document.getElementById('btnTambahBaris');
        const targetPersenInput = document.getElementById('targetPersen');
        const progressContainer = document.getElementById('progressContainer');
        const progressStatus = document.getElementById('progressStatus');
        const progressPercent = document.getElementById('progressPercent');
        const progressBar = document.getElementById('progressBar');
        const resultSection = document.getElementById('resultSection');
        const summaryCards = document.getElementById('summaryCards');
        const tbodyRekap = document.getElementById('tbodyRekap');
        const btnFilterKurang = document.getElementById('btnFilterKurang');
        const btnExportExcel = document.getElementById('btnExportExcel');

        let dataSiswa = [];
        let hanyaKurang = false;

        // 1. Preview Foto saat dipilih
        fotoInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (ev) {
                previewImg.src = ev.target.result;
                previewImg.classList.remove('hidden');
                previewPlaceholder.classList.add('hidden');
                btnProsesOcr.disabled = false;
            };
            reader.readAsDataURL(file);
        });

        // 2. Jalankan OCR Tesseract.js
        btnProsesOcr.addEventListener('click', async function () {
            if (!previewImg.src) return;

            btnProsesOcr.disabled = true;
            progressContainer.classList.remove('hidden');
            progressBar.style.width = '10%';
            progressStatus.textContent = 'Memuat bahasa & membaca teks gambar...';

            try {
                const worker = await Tesseract.createWorker('ind+eng', 1, {
                    logger: m => {
                        if (m.status === 'recognizing text') {
                            const pct = Math.round(m.progress * 100);
                            progressBar.style.width = pct + '%';
                            progressPercent.textContent = pct + '%';
                            progressStatus.textContent = 'Membaca baris tabel rekapan...';
                        }
                    }
                });

                const { data: { text } } = await worker.recognize(previewImg.src);
                await worker.terminate();

                document.getElementById('rawOcrText').textContent = text;
                document.getElementById('rawOcrBox').classList.remove('hidden');

                parseOcrText(text);
                renderTabel();

                progressStatus.textContent = 'Selesai dibaca & dihitung ulang!';
                progressBar.style.width = '100%';
                progressPercent.textContent = '100%';
            } catch (err) {
                alert('Gagal membaca foto: ' + err.message);
            } finally {
                btnProsesOcr.disabled = false;
            }
        });

        // 3. Parsing baris teks OCR menjadi data siswa (Nama, Hadir, Sakit, Izin, Alpa)
        function parseOcrText(rawText) {
            const lines = rawText.split('\n').map(l => l.trim()).filter(l => l.length > 3);
            const parsed = [];

            lines.forEach(line => {
                // Abaikan baris header umum
                if (/^(no|nama|kelas|hadir|sakit|izin|alpa|persen|keterangan|rekap|absensi)/i.test(line)) {
                    return;
                }

                // Ambil semua angka yang muncul di baris tersebut
                const numbers = line.match(/\d+/g);
                // Ambil teks huruf sebagai nama siswa (hapus angka & simbol tabel)
                let nama = line
                    .replace(/^\d+[\.\)\-\s]+/, '') // hapus nomor urut di depan
                    .replace(/[\|\[\]\{\}_=+*<>]/g, ' ')
                    .replace(/\d+(\.\d+)?%?/g, ' ')
                    .replace(/\b(Memenuhi|Tidak|Syarat|Kurang|Aman|Lulus|X|XI|XII|VII|VIII|IX)\b/gi, '')
                    .replace(/\s+/g, ' ')
                    .trim();

                if (nama.length >= 2 && numbers && numbers.length >= 1) {
                    // Jika ada nomor urut di awal baris, buang angka pertama
                    let nums = numbers.map(Number);
                    if (/^\d+[\.\)\s]/.test(line) && nums.length > 4) {
                        nums.shift();
                    }

                    // Umumnya urutan kolom: Hadir, Sakit, Izin, Alpa
                    let hadir = nums[0] ?? 0;
                    let sakit = nums[1] ?? 0;
                    let izin  = nums[2] ?? 0;
                    let alpa  = nums[3] ?? 0;

                    parsed.push({ nama, hadir, sakit, izin, alpa });
                }
            });

            if (parsed.length === 0) {
                alert('Tidak ada baris siswa yang terdeteksi otomatis. Cek "Lihat Teks Mentah" di bawah atau tambah baris manual.');
            } else {
                dataSiswa = parsed;
            }
        }

        // 4. Tambah baris manual
        btnTambahBaris.addEventListener('click', function () {
            dataSiswa.push({ nama: 'Nama Siswa Baru', hadir: 0, sakit: 0, izin: 0, alpa: 0 });
            renderTabel();
        });

        // 5. Hitung ulang persentase & render tabel
        function renderTabel() {
            const target = parseFloat(targetPersenInput.value) || 80;
            document.querySelectorAll('.labelTarget').forEach(el => el.textContent = target);

            resultSection.classList.remove('hidden');
            summaryCards.classList.remove('hidden');
            summaryCards.classList.add('grid');

            tbodyRekap.innerHTML = '';

            let countMemenuhi = 0;
            let countKurang = 0;

            dataSiswa.forEach((item, index) => {
                const total = item.hadir + item.sakit + item.izin + item.alpa;
                const persen = total > 0 ? (item.hadir / total) * 100 : 0;
                const isMemenuhi = persen >= target;

                if (isMemenuhi) countMemenuhi++;
                else countKurang++;

                if (hanyaKurang && isMemenuhi) return;

                // Hitung berapa minimal hadir agar mencapai target 80% dari total pertemuan saat ini
                const minHadirWajib = Math.ceil((target / 100) * total);
                const selisihHadir = Math.max(0, minHadirWajib - item.hadir);

                const tr = document.createElement('tr');
                tr.className = isMemenuhi ? 'hover:bg-slate-50' : 'bg-rose-50/70 hover:bg-rose-100/70';

                tr.innerHTML = `
                    <td class="py-2.5 px-3 text-center font-medium text-slate-600">${index + 1}</td>
                    <td class="py-2.5 px-3">
                        <input type="text" value="${item.nama}" onchange="updateData(${index}, 'nama', this.value)"
                            class="w-full bg-transparent border-b border-transparent focus:border-blue-500 focus:outline-none font-medium text-slate-800">
                    </td>
                    <td class="py-2.5 px-2 text-center">
                        <input type="number" min="0" value="${item.hadir}" onchange="updateData(${index}, 'hadir', this.value)"
                            class="w-14 text-center border border-slate-300 rounded py-1 text-xs font-bold text-emerald-700 bg-white">
                    </td>
                    <td class="py-2.5 px-2 text-center">
                        <input type="number" min="0" value="${item.sakit}" onchange="updateData(${index}, 'sakit', this.value)"
                            class="w-14 text-center border border-slate-300 rounded py-1 text-xs bg-white">
                    </td>
                    <td class="py-2.5 px-2 text-center">
                        <input type="number" min="0" value="${item.izin}" onchange="updateData(${index}, 'izin', this.value)"
                            class="w-14 text-center border border-slate-300 rounded py-1 text-xs bg-white">
                    </td>
                    <td class="py-2.5 px-2 text-center">
                        <input type="number" min="0" value="${item.alpa}" onchange="updateData(${index}, 'alpa', this.value)"
                            class="w-14 text-center border border-slate-300 rounded py-1 text-xs font-bold text-rose-700 bg-white">
                    </td>
                    <td class="py-2.5 px-3 text-center font-semibold text-slate-700">${total}</td>
                    <td class="py-2.5 px-3 text-center font-bold ${isMemenuhi ? 'text-emerald-700' : 'text-rose-700'}">
                        ${persen.toFixed(1)}%
                    </td>
                    <td class="py-2.5 px-3 text-center">
                        ${isMemenuhi
                            ? `<span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Memenuhi Syarat</span>`
                            : `<span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">Belum Memenuhi</span>`
                        }
                    </td>
                    <td class="py-2.5 px-3 text-xs ${isMemenuhi ? 'text-slate-500' : 'text-rose-700 font-semibold'}">
                        ${isMemenuhi
                            ? `Aman (Minimal ${minHadirWajib} dari ${total} hari)`
                            : `Kurang ${selisihHadir} hari hadir (Wajib min. ${minHadirWajib} dari ${total} hari)`
                        }
                    </td>
                    <td class="py-2.5 px-2 text-center">
                        <button type="button" onclick="hapusBaris(${index})" class="text-rose-500 hover:text-rose-700 font-bold text-xs">✕</button>
                    </td>
                `;
                tbodyRekap.appendChild(tr);
            });

            document.getElementById('statTotal').textContent = dataSiswa.length;
            document.getElementById('statMemenuhi').textContent = countMemenuhi;
            document.getElementById('statKurang').textContent = countKurang;
        }

        window.updateData = function (index, field, val) {
            if (field === 'nama') {
                dataSiswa[index].nama = val;
            } else {
                dataSiswa[index][field] = Math.max(0, parseInt(val) || 0);
            }
            renderTabel();
        };

        window.hapusBaris = function (index) {
            dataSiswa.splice(index, 1);
            renderTabel();
        };

        targetPersenInput.addEventListener('change', renderTabel);

        btnFilterKurang.addEventListener('click', function () {
            hanyaKurang = !hanyaKurang;
            btnFilterKurang.textContent = hanyaKurang
                ? 'Tampilkan Semua Siswa'
                : 'Tampilkan Hanya yang Belum Memenuhi';
            renderTabel();
        });

        // 6. Export hasil perhitungan ulang ke file Excel (.xls)
        btnExportExcel.addEventListener('click', function () {
            const target = parseFloat(targetPersenInput.value) || 80;
            const kelas = document.getElementById('kelasSelect').value || 'Semua Kelas';

            let html = `
                <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
                <head><meta charset="utf-8"></head>
                <body>
                    <h3>REKAPITULASI KEHADIRAN SISWA (STANDAR MINIMAL ${target}%)</h3>
                    <p>Kelas: ${kelas}</p>
                    <table border="1" cellspacing="0" cellpadding="5">
                        <thead>
                            <tr style="background-color:#1e293b; color:#ffffff; font-weight:bold;">
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Hadir</th>
                                <th>Sakit</th>
                                <th>Izin</th>
                                <th>Alpa</th>
                                <th>Total Hari</th>
                                <th>Persentase</th>
                                <th>Status (Min. ${target}%)</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            dataSiswa.forEach((item, i) => {
                const total = item.hadir + item.sakit + item.izin + item.alpa;
                const persen = total > 0 ? (item.hadir / total) * 100 : 0;
                const isMemenuhi = persen >= target;
                const minHadirWajib = Math.ceil((target / 100) * total);
                const selisihHadir = Math.max(0, minHadirWajib - item.hadir);

                html += `
                    <tr style="background-color:${isMemenuhi ? '#ffffff' : '#ffe4e6'};">
                        <td align="center">${i + 1}</td>
                        <td>${item.nama}</td>
                        <td align="center">${item.hadir}</td>
                        <td align="center">${item.sakit}</td>
                        <td align="center">${item.izin}</td>
                        <td align="center">${item.alpa}</td>
                        <td align="center">${total}</td>
                        <td align="center">${persen.toFixed(1)}%</td>
                        <td align="center"><b>${isMemenuhi ? 'Memenuhi Syarat' : 'Belum Memenuhi'}</b></td>
                        <td>${isMemenuhi ? 'Memenuhi batas minimal ' + target + '%' : 'Kurang ' + selisihHadir + ' hari hadir (Min. ' + minHadirWajib + ' hari)'}</td>
                    </tr>
                `;
            });

            html += `</tbody></table></body></html>`;

            const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `Rekap_Absensi_Standar_${target}Persen.xls`;
            a.click();
            URL.revokeObjectURL(url);
        });
    </script>
</body>
</html>