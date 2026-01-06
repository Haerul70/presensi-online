@extends('layouts.main-layouts')

@section('page-title', 'E-Presensi')

@push('webcam-style')
    <style>
        .webcam-capture,
        .webcam-capture video {
            display: inline-block;
            width: 100% !important;
            height: auto !important;
            margin: auto;
            object-fit: cover;
            border-radius: 10px;
        }

        #map {
            height: 180px;
            width: 100%;
        }
    </style>
@endpush
<audio id="audio-masuk" src="{{ asset('assets/audio/audio-masuk.mp3') }}" preload="auto"></audio>
<audio id="audio-pulang" src="{{ asset('assets/audio/audio-pulang.mp3') }}" preload="auto"></audio>
@section('content')
    <div class="row" style="margin-top: 70px">
        <div class="col">
            <input type="hidden" id="lokasi" readonly>
            <div class="webcam-capture"></div>
        </div>
    </div>
    @if (!$sudahAbsenMasuk)
        <div class="row mt-2">
            <div class="col">
                <div class="form-group mb-2">
                    <label for="shift">Pilih Shift</label>
                    <select id="shift" class="form-control">
                        <option value="">-- Pilih Shift --</option> {{-- Default kosong --}}
                        <option value="pagi">Shift Pagi (10:00 - 18:00)</option>
                        <option value="siang">Shift Siang (13:00 - 21:00)</option>
                    </select>
                </div>
            </div>
        </div>
    @endif

    <div class="row mt-2">
        <div class="col">
            @if (!$sudahAbsenMasuk)
                {{-- Belum absen masuk --}}
                <button id="takeabsen" class="btn btn-primary form-control" disabled>
                    <span><ion-icon name="camera-outline"></ion-icon></span>
                    Absen Masuk
                </button>
            @elseif ($sudahAbsenMasuk && !$sudahAbsenPulang)
                {{-- Sudah absen masuk, belum pulang --}}
                <button id="takeabsen" class="btn btn-danger form-control">
                    <span><ion-icon name="camera-outline"></ion-icon></span>
                    Absen Pulang
                </button>
            @else
                {{-- Sudah absen masuk dan pulang --}}
                <div class="alert alert-success text-center">
                    Anda sudah absen masuk & pulang hari ini.
                </div>
            @endif
        </div>
    </div>


    <div class="row my-3">
        <div class="col">
            <div id="map"></div>
        </div>
    </div>
@endsection

@push('myscript')
    <script>
        const sudahAbsenMasuk = @json($sudahAbsenMasuk);
        const sudahAbsenPulang = @json($sudahAbsenPulang);
        //lokasi kantor
        const lokasiKantorList = [{
                nama: "Kantor Maxim Tj. Selor",
                lat: 2.855228,
                lng: 117.377434
                // nama: "Gadget Fit Jalkab",
                // lat: -7.7643062,
                // lng: 110.3446514
            },
            {
                nama: "Gadget Fit Concat",
                lat: -7.7448072,
                lng: 110.4058195
            },
        ];

        const radiusMaks = 0.03; // 10 meter

        //posisi tampilan kamera
        Webcam.set({
            width: 320,
            height: 480,
            image_format: 'jpeg',
            jpeg_quality: 90,
            force_flash: false,
            flip_horiz: true,
            fps: 45,
        });
        Webcam.attach('.webcam-capture')

        // Fungsi hitung jarak (Haversine)
        function hitungJarakKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c;
        }

        // Fungsi untuk mendapatkan lokasi
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(callbackPosition, callbackError);
            } else {
                alert("Geolocation tidak didukung oleh browser ini.");
            }
        }

        // Fungsi untuk menampilkan posisi (latitude & longitude)
        function callbackPosition(position) {
            var latitude = position.coords.latitude;
            var longitude = position.coords.longitude;
            // Tampilkan di input field
            document.getElementById("lokasi").value = +latitude + ", " + longitude;
            var map = L.map('map').setView([latitude, longitude], 18);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);
            var marker = L.marker([latitude, longitude]).addTo(map);
            var circle = L.circle([latitude, longitude], {
                color: 'red',
                fillColor: '#f03',
                fillOpacity: 0.5,
                radius: 20
            }).addTo(map);

            // Menampilkan lokasi kantor
            lokasiKantorList.forEach(function(kantor) {
                L.circle([kantor.lat, kantor.lng], {
                    color: 'green',
                    fillColor: '#3f3',
                    fillOpacity: 0.3,
                    radius: radiusMaks * 1000 // convert km to meter
                }).addTo(map).bindPopup(kantor.nama);
            });
        }

        // Fungsi untuk menangani error jika lokasi tidak bisa didapatkan
        function callbackError(error) {
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    alert("Pengguna menolak permintaan geolocation.");
                    break;
                case error.POSITION_UNAVAILABLE:
                    alert("Informasi lokasi tidak tersedia.");
                    break;
                case error.TIMEOUT:
                    alert("Permintaan untuk mendapatkan lokasi kedaluwarsa.");
                    break;
                case error.UNKNOWN_ERROR:
                    alert("Terjadi kesalahan yang tidak diketahui.");
                    break;
            }
        }

        // 📸 Tombol absen diklik
        document.getElementById("takeabsen").addEventListener("click", function() {
            navigator.geolocation.getCurrentPosition(function(pos) {
                const userLat = pos.coords.latitude;
                const userLng = pos.coords.longitude;

                let dalamRadius = false;
                let cabangTerdekat = null;

                for (const kantor of lokasiKantorList) {
                    const jarak = hitungJarakKm(userLat, userLng, kantor.lat, kantor.lng);

                    if (jarak <= radiusMaks) {
                        dalamRadius = true;
                        cabangTerdekat = kantor;
                        break;
                    }
                }

                if (!dalamRadius) {
                    showCustomAlert("OUT_OF_RADIUS");
                    return;
                }

                // Jika dalam radius salah satu kantor, lanjutkan
                document.getElementById("lokasi").value = userLat + "," + userLng;

                Webcam.snap(function(data_uri) {
                    const tipe = sudahAbsenMasuk && !sudahAbsenPulang ? "pulang" : "masuk";
                    $.ajax({
                        url: '/presensi/store-data',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            lokasi: userLat + "," + userLng,
                            foto: data_uri,
                            cabang: cabangTerdekat.nama, // dikirim ke server (optional)
                            shift: tipe === 'masuk' ? $('#shift').val() : null,
                        },
                        success: function(response) {
                            showCustomAlert("PRESENSI_SUCCESS", cabangTerdekat.nama,
                                tipe);
                        },
                        error: function(xhr, status, error) {
                            showCustomAlert("PRESENSI_ERROR", "Terjadi kesalahan: " +
                                error);
                        }
                    });
                });
            }, function(err) {
                showCustomAlert("LOCATION_ERROR", err.message);
            });
        });

        // Jalankan saat halaman dimuat
        document.addEventListener("DOMContentLoaded", function() {
            getLocation();
        });
    </script>

    <!-- Script enable dan disable tombol absen -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const shiftSelect = document.getElementById("shift");
            const absenButton = document.getElementById("takeabsen");

            if (shiftSelect) {
                shiftSelect.addEventListener("change", function() {
                    if (this.value !== "") {
                        absenButton.removeAttribute("disabled");
                    } else {
                        absenButton.setAttribute("disabled", true);
                    }
                });
            }
        });
    </script>
@endpush
