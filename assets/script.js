document.addEventListener('DOMContentLoaded', function () {
    const tombolToggle = document.querySelectorAll('.toggle-password');
    tombolToggle.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input) {
                return;
            }
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                btn.textContent = 'Lihat';
            }
        });
    });

    const formRegister = document.getElementById('formRegister');
    if (formRegister) {
        formRegister.addEventListener('submit', function (e) {
            const pass1 = document.getElementById('password').value;
            const pass2 = document.getElementById('konfirmasi_password').value;
            const kotakError = document.getElementById('jsErrorRegister');

            if (pass1.length < 6) {
                e.preventDefault();
                kotakError.textContent = 'Password minimal 6 karakter.';
                kotakError.classList.remove('d-none');
                return;
            }

            if (pass1 !== pass2) {
                e.preventDefault();
                kotakError.textContent = 'Konfirmasi password tidak cocok.';
                kotakError.classList.remove('d-none');
                return;
            }

            kotakError.classList.add('d-none');
        });
    }

    const formPengaduan = document.getElementById('formPengaduan');
    if (formPengaduan) {
        const inputJudul = document.getElementById('judul');
        const inputIsi = document.getElementById('isi');
        const hitungKarakter = document.getElementById('hitungKarakter');
        const kotakError = document.getElementById('jsErrorPengaduan');

        if (inputIsi && hitungKarakter) {
            const perbaruiHitung = function () {
                hitungKarakter.textContent = inputIsi.value.length + ' karakter';
            };
            perbaruiHitung();
            inputIsi.addEventListener('input', perbaruiHitung);
        }

        formPengaduan.addEventListener('submit', function (e) {
            if (inputJudul && inputJudul.value.trim().length < 5) {
                e.preventDefault();
                kotakError.textContent = 'Judul pengaduan minimal 5 karakter.';
                kotakError.classList.remove('d-none');
                inputJudul.focus();
                return;
            }

            if (inputIsi && inputIsi.value.trim().length < 15) {
                e.preventDefault();
                kotakError.textContent = 'Isi pengaduan minimal 15 karakter agar mudah ditindaklanjuti.';
                kotakError.classList.remove('d-none');
                inputIsi.focus();
                return;
            }

            if (kotakError) {
                kotakError.classList.add('d-none');
            }
        });
    }

    const tombolHapus = document.querySelectorAll('.konfirmasi-hapus');
    tombolHapus.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const pesan = link.getAttribute('data-pesan') || 'Yakin ingin menghapus data ini?';
            if (!confirm(pesan)) {
                e.preventDefault();
            }
        });
    });
});
