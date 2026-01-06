@extends('layouts.main-layouts')

@section('content')
    <div class="section" id="user-section">
        <div id="user-detail">
            <div class="avatar">
                @if (!empty($fotoProfile))
                    <img src="{{ asset('storage/uploads/profile/' . $fotoProfile) }}" alt="Foto Profile"
                        style="object-fit: cover;" class="rounded-circle shadow" width="50" height="50">
                @else
                    <img src="{{ asset('assets/img/sample/avatar/avatar1.jpg') }}" alt="avatar"
                        class="imaged w64 rounded shadow">
                @endif
            </div>
            <div id="user-info">
                <h2 id="user-name">{{ Auth::guard('karyawan')->user()->nama_lengkap }}</h2>
                <span id="user-role">{{ Auth::guard('karyawan')->user()->jabatan }}</span>
            </div>
        </div>
    </div>

    <div class="section" id="menu-section">
        <div class="card">
            <div class="card-body text-center">
                <div class="list-menu">
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="" class="green" style="font-size: 40px;">
                                <ion-icon name="person-sharp"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            <span class="text-center">Profil</span>
                        </div>
                    </div>
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="" class="danger" style="font-size: 40px;">
                                <ion-icon name="calendar-number"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            <span class="text-center">Cuti</span>
                        </div>
                    </div>
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="" class="warning" style="font-size: 40px;">
                                <ion-icon name="document-text"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            <span class="text-center">Histori</span>
                        </div>
                    </div>
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="" class="orange" style="font-size: 40px;">
                                <ion-icon name="location"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            Lokasi
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section mt-2" id="presence-section">
        <div class="todaypresence">
            <div class="row">
                <div class="col-6">
                    <div class="card gradasigreen">
                        <div class="card-body">
                            <div class="presencecontent">
                                <div class="iconpresence">
                                    @if (!empty($presensiToDay?->foto_in))
                                        <img src="{{ asset('storage/uploads/absensi/' . $presensiToDay->foto_in) }}"
                                            alt="Foto Masuk" style="object-fit: cover;" class="rounded-circle shadow"
                                            width="50" height="50">
                                    @else
                                        <ion-icon name="camera"></ion-icon>
                                    @endif
                                </div>
                                <div class="presencedetail">
                                    <h4 class="presencetitle">Masuk</h4>
                                    <span>
                                        {{ $presensiToDay && $presensiToDay->jam_masuk
                                            ? \Carbon\Carbon::parse($presensiToDay->jam_masuk)->format('H:i:s')
                                            : 'Belum Absen!' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card gradasired">
                        <div class="card-body">
                            <div class="presencecontent">
                                <div class="iconpresence">
                                    @if (!empty($presensiToDay?->foto_out))
                                        <img src="{{ asset('storage/uploads/absensi/' . $presensiToDay->foto_out) }}"
                                            alt="Foto Pulang" style="object-fit: cover;" class="rounded-circle shadow"
                                            width="50" height="50">
                                    @else
                                        <ion-icon name="camera"></ion-icon>
                                    @endif
                                </div>

                                <div class="presencedetail">
                                    <h4 class="presencetitle">Pulang</h4>
                                    <span>{{ $presensiToDay && $presensiToDay->jam_keluar
                                        ? \Carbon\Carbon::parse($presensiToDay->jam_keluar)->format('H:i:s')
                                        : 'Belum Absen!' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="rekap-presensi mt-2">
            <h3>
                Rekap Presensi Bulan {{ \Carbon\Carbon::now()->translatedFormat('F') }}
                Tahun {{ \Carbon\Carbon::now()->year }}
            </h3>
            <div class="row text-center">
                <div class="col-3">
                    <div class="card shadow-sm">
                        <div class="card-body p-2">
                            <span><small class="badge bg-danger"
                                    style="position: absolute; top:3px; right:10px;z-index:999;">{{ $jumlahHadir }}</small></span>
                            <ion-icon name="checkmark-circle-outline" size="large" class="text-success"></ion-icon>
                            <div><small class="text-muted">Hadir</small></div>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="card shadow-sm">
                        <div class="card-body p-2">
                            <span><small class="badge bg-danger"
                                    style="position: absolute; top:3px; right:10px; z-index:999;">{{ $jumlahTelat }}</small></span>
                            <ion-icon name="alert-circle-outline" size="large" class="text-warning"></ion-icon>
                            <div><small class="text-muted">Telat</small></div>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="card shadow-sm">
                        <div class="card-body p-2">
                            <span><small class="badge bg-danger"
                                    style="position: absolute; top:3px; right:10px;z-index:999;">{{$jumlahIzin}}</small></span>
                            <ion-icon name="close-circle-outline" size="large" class="text-danger"></ion-icon>
                            <div><small class="text-muted">Izin</small></div>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="card shadow-sm">
                        <div class="card-body p-2">
                            <span><small class="badge bg-danger"
                                    style="position: absolute; top:3px; right:10px;z-index:999;">{{$jumlahSakit}}</small></span>
                            <ion-icon name="medkit-outline" size="large" class="text-primary"></ion-icon>
                            <div><small class="text-muted">Sakit</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="presencetab mt-2">
            <div class="tab-pane fade show active" id="pilled" role="tabpanel">
                <ul class="nav nav-tabs style1" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#home" role="tab">
                            Bulan Ini
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#profile" role="tab">
                            Leaderboard
                        </a>
                    </li>
                </ul>
            </div>
            <div class="tab-content mt-2" style="margin-bottom:100px;">
                <div class="tab-pane fade show active" id="home" role="tabpanel">
                    <ul class="listview image-listview">
                        @forelse ($presensiBulanIni as $item)
                            <li>
                                <div class="item">
                                    <div class="icon-box {{ $item->jam_keluar ? 'bg-success' : 'bg-warning' }}">
                                        @if ($item->foto_in)
                                            <img src="{{ asset('storage/uploads/absensi/' . $item->foto_in) }}"
                                                alt="Foto Masuk" style="object-fit: cover;" class="rounded-circle shadow"
                                                width="34" height="34">
                                        @else
                                            <ion-icon name="image-outline"></ion-icon>
                                        @endif
                                    </div>
                                    @php
                                        $jamMasuk = $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk) : null;
                                        $jamKeluar = $item->jam_keluar
                                            ? \Carbon\Carbon::parse($item->jam_keluar)
                                            : null;

                                        // Default
                                        $badgeMasuk = 'bg-secondary';
                                        $badgeKeluar = 'bg-secondary';

                                        if ($item->shift === 'pagi') {
                                            $badgeMasuk =
                                                $jamMasuk &&
                                                $jamMasuk->gt(\Carbon\Carbon::createFromTimeString('10:00:00'))
                                                    ? 'bg-danger'
                                                    : 'bg-success';
                                            $badgeKeluar =
                                                $jamKeluar &&
                                                $jamKeluar->lt(\Carbon\Carbon::createFromTimeString('18:00:00'))
                                                    ? 'bg-danger'
                                                    : 'bg-success';
                                        } elseif ($item->shift === 'siang') {
                                            $badgeMasuk =
                                                $jamMasuk &&
                                                $jamMasuk->gt(\Carbon\Carbon::createFromTimeString('13:00:00'))
                                                    ? 'bg-danger'
                                                    : 'bg-success';
                                            $badgeKeluar =
                                                $jamKeluar &&
                                                $jamKeluar->lt(\Carbon\Carbon::createFromTimeString('21:00:00'))
                                                    ? 'bg-danger'
                                                    : 'bg-success';
                                        }
                                    @endphp
                                    <div class="in">
                                        <div>
                                            {{ \Carbon\Carbon::parse($item->tgl_presensi)->translatedFormat('d F Y') }}
                                            <small class="d-block">
                                                Masuk:
                                                @if ($jamMasuk)
                                                    <span class="badge {{ $badgeMasuk }}">
                                                        {{ $jamMasuk->format('H:i:s') }}
                                                    </span>
                                                @else
                                                    <span>-</span>
                                                @endif
                                                |
                                                Pulang:
                                                @if ($jamKeluar)
                                                    <span class="badge {{ $badgeKeluar }}">
                                                        {{ $jamKeluar->format('H:i:s') }}
                                                    </span>
                                                @else
                                                    <span>-</span>
                                                @endif
                                                <br>
                                                <strong>Total:
                                                    {{ $item->total_jam_kerja ? number_format($item->total_jam_kerja, 2) . ' jam' : ' - ' }}
                                                </strong>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li>
                                <div class="item text-center">
                                    <div class="in">Belum ada presensi bulan ini.</div>
                                </div>
                            </li>
                        @endforelse
                    </ul>
                </div>

                <div class="tab-pane fade" id="profile" role="tabpanel">
                    <ul class="listview image-listview">
                        @forelse ($leaderboardHariIni as $item)
                            <li>
                                <div class="item">
                                    <div class="iconpresence">
                                        @if ($item->foto_in)
                                            <img src="{{ asset('storage/uploads/absensi/' . $item->foto_in) }}"
                                                alt="Foto" style="object-fit: cover;"
                                                class="rounded-circle shadow mr-2" width="36" height="36">
                                        @else
                                            <ion-icon name="person-circle-outline" size="large"
                                                class="me-2"></ion-icon>
                                        @endif
                                    </div>
                                    @php
                                        $jamMasuk = \Carbon\Carbon::parse($item->jam_masuk);
                                        $telat = false;

                                        if ($item->shift === 'pagi') {
                                            $telat = $jamMasuk->gt(\Carbon\Carbon::createFromTimeString('10:00:00'));
                                        } elseif ($item->shift === 'siang') {
                                            $telat = $jamMasuk->gt(\Carbon\Carbon::createFromTimeString('13:00:00'));
                                        }

                                        $badgeClass = $telat ? 'bg-danger' : 'bg-success';
                                    @endphp
                                    <div class="in">
                                        <div>
                                            <strong
                                                class="ms-2">{{ $item->karyawan?->nama_lengkap ?? '-' }}</strong><br>
                                            <small class="text-muted">{{ $item->karyawan?->jabatan ?? '-' }}</small>
                                        </div>
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $jamMasuk->format('H:i:s') }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li>
                                <div class="item text-center">
                                    <div class="in">Belum ada presensi hari ini.</div>
                                </div>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
