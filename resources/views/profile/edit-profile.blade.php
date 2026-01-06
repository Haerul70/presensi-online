@extends('layouts.main-layouts')

@section('page-title', 'Edit Profile')
<style>
    .profile-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        max-width: 600px;
        margin: auto;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        font-family: Arial, sans-serif;
    }

    .logout-container {
        margin-top: 20px;
        text-align: center;
    }

    .logout-btn-top {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #ff4b5c, #ff2e63);
        color: white;
        padding: 10px 20px;
        font-weight: 600;
        border: none;
        border-radius: 30px;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(255, 46, 99, 0.3);
        transition: all 0.3s ease-in-out;
    }

    .logout-btn-top:hover {
        background: linear-gradient(135deg, #ff2e63, #ff4b5c);
        transform: translateY(-2px);
    }

    .logout-btn-top ion-icon {
        font-size: 1.2rem;
    }

    .profile-image {
        position: relative;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #eee;
        box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.1);
        margin: auto;
    }

    .profile-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-image .edit-icon {
        position: absolute;
        bottom: 50px;
        right: 50px;
        background: rgba(0, 0, 0, 0.6);
        color: white;
        border-radius: 50%;
        padding: 8px;
        cursor: pointer;
        opacity: 0;
        transform: scale(0.9);
        transition: all 0.3s ease;
    }

    .profile-image:hover .edit-icon {
        opacity: 1;
        transform: scale(1);
    }

    .profile-image .edit-icon ion-icon {
        font-size: 20px;
    }

    #fileuploadInput {
        display: none;
    }

    .profile-body {
        background: white;
        border-radius: 15px;
        padding: 25px;
        max-width: 600px;
        margin: auto;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        font-family: Arial, sans-serif;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-size: 14px;
        font-weight: bold;
        color: #555;
        margin-bottom: 5px;
    }

    .form-group input {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 5px rgba(37, 99, 235, 0.3);
    }


    /* Responsif */
    @media (max-width: 600px) {
        .profile-body {
            grid-template-columns: 1fr;
        }
    }
</style>
@section('content')
    <div class="section" style="margin-top: 70px">
        <form action="{{ route('profile.update-profile') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="profile-card">
                {{-- Foto Profil --}}

                <div class="profile-image">
                    @if (!empty($karyawan->foto))
                        <img src="{{ asset('storage/uploads/profile/' . $karyawan->foto) }}" id="profilePreview"
                            alt="Foto Profil">
                    @else
                        <img src="{{ asset('assets/img/sample/avatar/avatar1.jpg') }}" id="profilePreview"
                            alt="Avatar Default">
                    @endif

                    <label for="fileuploadInput" class="edit-icon">
                        <ion-icon name="camera-outline"></ion-icon>
                    </label>

                    <input type="file" name="foto" id="fileuploadInput" accept=".png, .jpg, .jpeg">
                </div>
                <h2 class="text-center mt-3">{{ $karyawan->nama_lengkap }}</h2>
                <p class="text-center">NIK: {{ $karyawan->nik }}</p>

                <!-- Tombol Logout-->
                <div class="logout-container">
                    <button type="submit" id="logout-top-btn" class="logout-btn-top" title="Logout">
                        <ion-icon name="log-out-outline"></ion-icon>
                        <span>Logout</span>
                    </button>
                </div>
            </div>

            {{-- Form Input --}}
            <div class="profile-body mt-3">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ $karyawan->nama_lengkap }}">
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="no_hp" value="{{ $karyawan->no_hp }}">
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password">
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation">
                </div>

                {{-- Tombol Update --}}
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <ion-icon name="refresh-outline"></ion-icon> Update Profile
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
<form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display:none;">
    @csrf
</form>
@push('myscript')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const logoutBtn = document.getElementById('logout-top-btn');
            const logoutForm = document.getElementById('logout-form');

            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi Logout',
                    text: 'Anda yakin ingin keluar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ff2e63',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        logoutForm.submit();
                    }
                });
            });

            const fileInput = document.getElementById('fileuploadInput');
            const profilePreview = document.getElementById('profilePreview');
            // Preview Foto Profile
            if (fileInput && profilePreview) {
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        profilePreview.src = URL.createObjectURL(file);
                    }
                });
            }
        });
    </script>
@endpush
