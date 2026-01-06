@extends('layouts.main-layouts')

@section('page-title', 'Data Izin / Sakit')
<style>
    /* FAB Button Styles */
    .fab-button {
        position: fixed;
        bottom: 0;
        right: 30px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3a7bd5, #00d2ff);
        color: white;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .fab-button:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.3);
    }

    .fab-button ion-icon {
        font-size: 24px;
    }

    /* Animasi */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fab-button {
        animation: fadeInUp 0.5s ease-out 0.3s both;
    }


    .card-izin {
        position: relative;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        padding: 15px 15px 15px 20px;
        background: white;
        margin-bottom: 20px;
        overflow: hidden;
        border-left: 6px solid transparent;
    }

    .card-izin.disetujui {
        border-left-color: #4caf50;
        /* hijau */
    }

    .card-izin.ditolak {
        border-left-color: #f44336;
        /* merah */
    }

    .status-badge {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 13px;
        font-weight: bold;
        padding: 4px 10px;
        border-radius: 6px;
        color: white;
    }

    .overlay-menunggu {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(4px);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 18px;
        color: #444;
        border-radius: 12px;
    }

    .overlay-menunggu ion-icon {
        font-size: 36px;
        margin-bottom: 8px;
        color: #ff9800;
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(1.2);
            opacity: 0.7;
        }
    }
</style>
@section('content')
    <!-- DATA IZIN -->

    <div class="container" style="margin-top: 70px">

        @forelse ($dataIzin as $item)
            @php
                $borderColor = match ($item->status_persetujuan) {
                    'disetujui' => '#28a745', // hijau
                    'ditolak' => '#dc3545', // merah
                    default => '#6c757d', // abu-abu
                };
            @endphp

            <div class="position-relative">
                {{-- Card utama --}}
                <div class="card shadow-sm mb-3 p-3" style="border-left: 5px solid {{ $borderColor }};">
                    <div class="mb-2 text-muted" style="font-size: 0.9rem;">
                        <strong>{{ ucfirst($item->jenis_izin) }}</strong>
                        | {{ \Carbon\Carbon::parse($item->tgl_awal_izin)->format('d M Y') }}
                        @if ($item->tgl_akhir_izin)
                            - {{ \Carbon\Carbon::parse($item->tgl_akhir_izin)->format('d M Y') }}
                        @endif
                    </div>

                    <p style="white-space: pre-line;">{{ $item->keterangan }}</p>

                    {{-- Overlay menunggu --}}
                    @if ($item->status_persetujuan === 'menunggu')
                        <div class="overlay-menunggu">
                            <ion-icon name="time-outline"></ion-icon>
                            <span class="badge badge-secondary p-2">Menunggu Persetujuan</span>
                        </div>
                    @endif

                    {{-- Badge status --}}
                    @if ($item->status_persetujuan === 'disetujui')
                        <div class="status-badge badge badge-success">Disetujui</div>
                    @elseif($item->status_persetujuan === 'ditolak')
                        <div class="status-badge badge badge-danger">Ditolak</div>
                    @endif

                    {{-- Tombol Lihat Bukti --}}
                    @if ($item->jenis_izin === 'sakit' && $item->bukti_file)
                        <div class="mt-2">
                            <button class="btn btn-sm btn-outline-primary lihat-bukti"
                                data-file="{{ asset('storage/' . $item->bukti_file) }}"
                                data-ext="{{ strtolower(pathinfo($item->bukti_file, PATHINFO_EXTENSION)) }}">
                                Lihat Bukti
                            </button>
                        </div>
                    @endif
                    <div class="text-right mt-2">
                        <small class="text-muted">
                            Diajukan pada: {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y | H:i') }}
                        </small>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">Belum ada data izin.</div>
        @endforelse
    </div>

    {{-- Modal --}}
    <div class="modal fade" id="modalBukti" tabindex="-1" aria-labelledby="modalBuktiLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalBuktiLabel">Bukti Izin</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center" id="modalBuktiContent">
                    {{-- Isi bukti file akan dimuat lewat JS --}}
                </div>
            </div>
        </div>
    </div>

    <!-- END DATA IZIN-->

    <!-- FAB Button -->
    <button class="fab-button" data-toggle="modal" data-target="#pengajuanIzinModal" style="margin-bottom: 70px;">
        <ion-icon name="add-outline"></ion-icon>
    </button>

    <!-- Modal -->
    <div class="modal fade" id="pengajuanIzinModal" tabindex="-1" role="dialog"
        aria-labelledby="pengajuanIzinModalLongTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pengajuanIzinModalLongTitle">Form Pengajuan Izin</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('presensi.pengajuan-izin-post') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Jenis Izin</label>
                            <select name="jenis_izin" id="jenisIzinSelect" class="select form-control" required>
                                <option value="">Pilih Jenis</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                                <option value="cuti">Cuti</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date" name="tgl_awal_izin" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Tanggal Akhir</label>
                                    <input type="date" name="tgl_akhir_izin" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="form-group" id="buktiFileGroup" style="display:none">
                            <label>Upload Bukti Sakit <span class="text-danger">*</span></label>
                            <div class="custom-file-upload">
                                <input type="file" name="bukti_file" id="buktiFileInput"
                                    accept=".pdf, .png, .jpg, .jpeg">
                                <label for="buktiFileInput">
                                    <span>
                                        <strong>
                                            <ion-icon name="cloud-upload-outline" role="img" class="md hydrated"
                                                aria-label="cloud upload outline"></ion-icon>
                                            <i>Tap to Upload</i>
                                        </strong>
                                    </span>
                                </label>
                                <div class="m-1">
                                    <small class="text-muted">Contoh: Surat dokter/foto bukti sakit</small>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('myscript')
    <script>
        // SCRIPT BUAT PERIZINAN & LIHAT BUKTI
        document.addEventListener('DOMContentLoaded', function() {
            const jenisIzinSelect = document.querySelector('select[name="jenis_izin"]');
            const buktiFileGroup = document.getElementById('buktiFileGroup');
            const buktiFileInput = document.getElementById('buktiFileInput');

            // Fungsi toggle field bukti file
            function handleJenisIzinChange() {
                if (!jenisIzinSelect || !buktiFileGroup || !buktiFileInput) return;

                if (jenisIzinSelect.value === 'sakit') {
                    buktiFileGroup.style.display = 'block';
                    buktiFileInput.setAttribute('required', 'required');
                } else {
                    buktiFileGroup.style.display = 'none';
                    buktiFileInput.removeAttribute('required');
                    buktiFileInput.value = '';
                }
            }

            // Pasang event listener dropdown jika ada
            if (jenisIzinSelect) {
                jenisIzinSelect.addEventListener('change', handleJenisIzinChange);
            }

            // Jalankan awal
            handleJenisIzinChange();

            // Jalankan lagi kalau modal form pengajuan dibuka
            const izinModal = document.getElementById('pengajuanIzinModal');
            if (izinModal) {
                izinModal.addEventListener('shown.bs.modal', handleJenisIzinChange);
            }

            // Event untuk tombol lihat bukti
            document.querySelectorAll('.lihat-bukti').forEach(btn => {
                btn.addEventListener('click', function() {
                    const fileUrl = this.dataset.file;
                    const ext = (this.dataset.ext || '').toLowerCase();

                    let content;
                    if (ext === 'pdf') {
                        content =
                            `<iframe src="${fileUrl}" width="100%" height="500px" style="border:none;"></iframe>
                           <p class="mt-2"><a href="${fileUrl}" target="_blank" class="btn btn-primary btn-sm">Buka / Download PDF</a></p>`;
                    } else {
                        content = `<img src="${fileUrl}" class="img-fluid" alt="Bukti">`;
                    }

                    const modalBody = document.getElementById('modalBuktiContent');
                    if (modalBody) {
                        modalBody.innerHTML = content;
                    }

                    const modal = new bootstrap.Modal(document.getElementById('modalBukti'));
                    modal.show();
                });
            });
        });
    </script>
@endpush
