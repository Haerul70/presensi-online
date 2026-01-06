// Periksa apakah ada data success atau error yang diterima dari session
if (window.alertData.success) {
    Swal.fire({
        title: 'Berhasil!',
        text: window.alertData.success,
        icon: 'success',
        confirmButtonText: 'OK'
    }).then(() => {
        document.getElementById('audio-click').play();
    });
}

if (window.alertData.error) {
    Swal.fire({
        title: 'Gagal!',
        text: window.alertData.error,
        icon: 'error',
        confirmButtonText: 'OK',
        didOpen: () => {
            document.getElementById('audio-reject').play(); // 🔊 Play saat alert tampil
        }
    }).then(() => {
        document.getElementById('audio-click')?.play(); // 🔊 Play saat tombol OK diklik
    });
}

function showCustomAlert(type, message = null, tipe = null) {
    switch (type) {
        case "OUT_OF_RADIUS":
        Swal.fire({
            icon: "warning",
            title: "Di Luar Area",
            text: message ?? "Anda tidak berada di area kantor mana pun. Silakan cek kembali lokasi Anda.",
            confirmButtonText: "OK",
            didOpen: () => {
                document.getElementById('audio-reject').play(); // 🔊 Play saat alert tampil
            }
        }).then(() => {
            document.getElementById('audio-click')?.play(); // 🔊 Play saat tombol OK diklik
        });
        break;
        case "PRESENSI_SUCCESS":
            const lokasiText = `(Di: ${message})`;
            let finalMessage = "";

            // Pilih pesan berdasarkan tipe
            if (tipe === "masuk") {
                finalMessage = "Terima kasih, selamat bekerja.";
                const audioMasuk = document.getElementById('audio-masuk');
                if (audioMasuk) audioMasuk.play(); // 🔊 Masuk
            } else if (tipe === "pulang") {
                finalMessage = "Terima kasih, hati-hati di jalan.";
                const audioPulang = document.getElementById('audio-pulang');
                if (audioPulang) audioPulang.play(); // 🔊 Pulang
            }

            Swal.fire({
                icon: "success",
                title: "Absen Berhasil",
                html: `<div>${lokasiText}</div><div style="margin-top: 5px;">${finalMessage}</div>`,
                showConfirmButton: true,
                confirmButtonText: "OK",
                timer: 3000,
                timerProgressBar: true
            }).then((result) => {
                const audioClick = document.getElementById('audio-click');
                if (audioClick) audioClick.play(); // 🔊 Saat OK diklik
                window.location.href = "/karyawan/dashboard";
            });
            break;
        case "LOCATION_ERROR":
            Swal.fire({
                icon: "error",
                title: "Lokasi Tidak Terdeteksi",
                text: message ?? "Gagal mengambil lokasi.",
                confirmButtonText: "OK",
                didOpen: () => {
                    document.getElementById('audio-reject').play(); // 🔊 Play saat alert tampil
                }
            }).then(() => {
                document.getElementById('audio-click')?.play(); // 🔊 Play saat tombol OK diklik
            });
            break;
        default:
            Swal.fire({
                icon: "info",
                title: "Info",
                text: message ?? "Status tidak dikenali.",
                confirmButtonText: "OK",
                didOpen: () => {
                    document.getElementById('audio-reject').play(); // 🔊 Play saat alert tampil
                }
            }).then(() => {
                document.getElementById('audio-click')?.play(); // 🔊 Play saat tombol OK diklik
            });
    }
}