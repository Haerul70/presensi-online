@extends('layouts.main-layouts')

@section('page-title', 'History Presensi')

@section('content')
    <div class="section" style="margin-top:70px;">
        <div class="card">
            <div class="card-body">
                <!-- Filter Section -->
                <div class="row">
                    <div class="col-6">
                        <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label">Bulan</label>
                                <select name="bulan" id="bulan" class="form-control">
                                    <option value="">Pilih Bulan</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ date('m') == $i ? 'selected' : '' }}>
                                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label">Tahun</label>
                                <select name="tahun" id="tahun" class="form-control">
                                    <option value="">Pilih Tahun</option>
                                    @for ($y = date('Y'); $y >= 2020; $y--)
                                        <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-2">
                        <button id="btn-search" class="btn btn-primary btn-block">
                            <ion-icon name="search-outline"></ion-icon> Search
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- History List -->
        <div class="card mt-2">
            <div class="card-body p-0">
                <ul class="listview image-listview" id="history-list">
                    <li class="text-center py-3">
                        <div class="text-muted">Pilih bulan dan tahun untuk melihat history presensi</div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Loading Indicator -->
    <div id="loading" class="text-center py-3 d-none">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

@endsection

@push('myscript')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnSearch = document.getElementById('btn-search');
            const bulanSelect = document.getElementById('bulan');
            const tahunSelect = document.getElementById('tahun');
            const historyList = document.getElementById('history-list');
            const loadingIndicator = document.getElementById('loading');

            // Load data when button clicked
            btnSearch.addEventListener('click', loadHistoryData);

            // Also load when enter pressed in select
            [bulanSelect, tahunSelect].forEach(select => {
                select.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') loadHistoryData();
                });
            });

            function loadHistoryData() {
                const bulan = bulanSelect.value;
                const tahun = tahunSelect.value;

                if (!bulan || !tahun) {
                    alert('Silakan pilih bulan dan tahun terlebih dahulu');
                    return;
                }

                // Show loading
                loadingIndicator.classList.remove('d-none');
                historyList.innerHTML =
                    '<li class="text-center py-3"><div class="text-muted">Memuat data...</div></li>';

                // AJAX Request
                fetch(`/presensi/history/data?bulan=${bulan}&tahun=${tahun}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.data.length > 0) {
                            let html = '';
                            data.data.forEach(presensi => {
                                const tglPresensi = new Date(presensi.tgl_presensi);
                                const options = {
                                    day: 'numeric',
                                    month: 'long',
                                    year: 'numeric'
                                };
                                const formattedDate = tglPresensi.toLocaleDateString('id-ID', options);

                                // Format waktu (handle time string langsung)
                                const jamMasuk = presensi.jam_masuk; // Format: "HH:MM:SS"
                                const jamKeluar = presensi.jam_keluar; // Format: "HH:MM:SS"

                                // Determine badge colors
                                let badgeMasuk = 'bg-secondary';
                                let badgeKeluar = 'bg-secondary';

                                if (presensi.shift === 'pagi') {
                                    if (jamMasuk) {
                                        const [hours] = jamMasuk.split(':');
                                        badgeMasuk = parseInt(hours) >= 10 ? 'bg-danger' : 'bg-success';
                                    }
                                    if (jamKeluar) {
                                        const [hours] = jamKeluar.split(':');
                                        badgeKeluar = parseInt(hours) < 18 ? 'bg-danger' : 'bg-success';
                                    }
                                } else if (presensi.shift === 'siang') {
                                    if (jamMasuk) {
                                        const [hours] = jamMasuk.split(':');
                                        badgeMasuk = parseInt(hours) >= 13 ? 'bg-danger' : 'bg-success';
                                    }
                                    if (jamKeluar) {
                                        const [hours] = jamKeluar.split(':');
                                        badgeKeluar = parseInt(hours) < 21 ? 'bg-danger' : 'bg-success';
                                    }
                                }

                                // Format tampilan jam (hilangkan detik jika ada)
                                const formatJam = (timeStr) => {
                                    if (!timeStr) return null;
                                    return timeStr.split(':').slice(0, 2).join(':');
                                };

                                // Total jam kerja (ambil langsung dari database jika sudah dihitung)
                                let totalJam = presensi.total_jam_kerja ?
                                    parseFloat(presensi.total_jam_kerja).toFixed(2) + ' jam' :
                                    '-';

                                // Jika total jam belum dihitung di backend, hitung di frontend
                                if (jamMasuk && jamKeluar && !presensi.total_jam_kerja) {
                                    const [h1, m1] = jamMasuk.split(':').map(Number);
                                    const [h2, m2] = jamKeluar.split(':').map(Number);
                                    const totalMinutes = (h2 * 60 + m2) - (h1 * 60 + m1);
                                    const totalHours = (totalMinutes / 60).toFixed(2);
                                    totalJam = totalHours + ' jam';
                                }

                                html += `
                <li>
                    <div class="item">
                        <div class="icon-box ${presensi.jam_keluar ? 'bg-success' : 'bg-warning'}">
                            ${presensi.foto_in ? 
                                `<img src="/storage/uploads/absensi/${presensi.foto_in}" 
                                                                        alt="Foto Masuk" class="rounded-circle shadow" width="34" height="34">` : 
                                `<ion-icon name="image-outline"></ion-icon>`
                            }
                        </div>
                        <div class="in">
                            <div>
                                ${formattedDate}
                                <small class="d-block">
                                    Masuk: 
                                    ${jamMasuk ? 
                                        `<span class="badge ${badgeMasuk}">
                                                                                ${formatJam(jamMasuk)}
                                                                            </span>` : 
                                        '<span>-</span>'
                                    }
                                    | 
                                    Pulang: 
                                    ${jamKeluar ? 
                                        `<span class="badge ${badgeKeluar}">
                                                                                ${formatJam(jamKeluar)}
                                                                            </span>` : 
                                        '<span>-</span>'
                                    }
                                    |
                                    <span>Total: ${totalJam}</span>
                                    <br>
                                    
                                </small>
                            </div>
                        </div>
                    </div>
                </li>`;
                            });
                            historyList.innerHTML = html;
                        } else {
                            historyList.innerHTML =
                                '<li class="text-center py-3"><div class="text-muted">Tidak ada data presensi untuk periode ini</div></li>';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        historyList.innerHTML =
                            '<li class="text-center py-3"><div class="text-danger">Gagal memuat data</div></li>';
                    })
                    .finally(() => {
                        loadingIndicator.classList.add('d-none');
                    });

            }
            // 🔹 Panggil langsung saat halaman load untuk bulan & tahun sekarang
            if (bulanSelect.value && tahunSelect.value) {
                loadHistoryData();
            }
        });
    </script>
@endpush
