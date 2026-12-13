document.addEventListener('DOMContentLoaded', function () {

    // Konfirmasi sebelum menghapus data
    document.querySelectorAll('.btn-delete-confirm').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            var pesan = btn.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin menghapus data ini?';
            if (!confirm(pesan)) {
                e.preventDefault();
            }
        });
    });

    // Auto hide alert Bootstrap setelah beberapa detik
    document.querySelectorAll('.alert-auto-hide').forEach(function (alert) {
        setTimeout(function () {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 4000);
    });

    // Smooth scroll sederhana untuk anchor link (#id)
    document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var target = document.querySelector(link.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    var statusAduan = document.getElementById('status-aduan');
    if (statusAduan) {
        function perbaruiSyaratTanggapan() {
            var selesai = statusAduan.value === 'Selesai';
            document.getElementById('jawaban').required = selesai;
            document.getElementById('petunjuk-selesai').hidden = !selesai;
        }
        statusAduan.addEventListener('change', perbaruiSyaratTanggapan);
        perbaruiSyaratTanggapan();
    }

    var layanan = document.getElementById('id_layanan');
    if (layanan) {
        layanan.addEventListener('change', function () {
            if (layanan.selectedOptions[0].dataset.surat === '1') {
                window.location.assign('ajukan-layanan.php?id_layanan=' + encodeURIComponent(layanan.value));
            }
        });
    }

    var pemeriksaan = document.getElementById('pemeriksaan-surat');
    if (pemeriksaan) {
        function tampilkanAlasan() {
            var jumlah = 0;
            pemeriksaan.querySelectorAll('[data-pilih-berkas]').forEach(function (pilihan) {
                var alasan = document.getElementById('alasan-' + pilihan.value);
                alasan.parentElement.hidden = !pilihan.checked;
                alasan.required = pilihan.checked;
                if (pilihan.checked) jumlah++;
            });
            var tombol = pemeriksaan.querySelector('button');
            tombol.disabled = jumlah === 0;
            tombol.textContent = jumlah ? 'Minta perbaikan (' + jumlah + ' dokumen)' : 'Minta perbaikan';
        }
        pemeriksaan.addEventListener('change', tampilkanAlasan);
        tampilkanAlasan();
    }

    var panelPdf = document.getElementById('pemilih-surat');
    if (panelPdf) {
        var berkasPdf = document.getElementById('hasil');
        var pilihPdf = document.getElementById('pilih-pdf');
        var pratinjau = document.getElementById('pratinjau-pdf');
        var kirimPdf = document.getElementById('kirim-pdf');
        var namaPdf = document.getElementById('nama-pdf');
        var infoPdf = document.getElementById('info-pdf');
        var urlPdf = null;

        async function perbaruiPdf() {
            var file = berkasPdf.files[0];
            if (urlPdf) URL.revokeObjectURL(urlPdf);
            urlPdf = null;
            pratinjau.removeAttribute('href');
            pratinjau.hidden = true;
            kirimPdf.disabled = true;
            namaPdf.textContent = file ? file.name : '';
            namaPdf.hidden = !file;
            pilihPdf.textContent = file ? 'Ganti file' : 'Pilih PDF';
            infoPdf.textContent = '';
            if (!file) return;
            if (!/\.pdf$/i.test(file.name) || !file.size || file.size > 2 * 1024 * 1024) {
                infoPdf.textContent = 'Pilih file PDF berukuran maksimal 2 MB.';
                return;
            }
            try {
                var awal = await file.slice(0, 1024).text();
                if (file !== berkasPdf.files[0]) return;
                if (!awal.includes('%PDF-')) {
                    infoPdf.textContent = 'Format file tidak dikenali sebagai PDF.';
                    return;
                }
                urlPdf = URL.createObjectURL(new Blob([file], {type: 'application/pdf'}));
                pratinjau.href = urlPdf;
                pratinjau.hidden = false;
                kirimPdf.disabled = false;
            } catch (error) {
                if (file === berkasPdf.files[0]) infoPdf.textContent = 'File belum bisa dibaca. Pilih PDF kembali.';
            }
        }

        pilihPdf.addEventListener('click', function () { berkasPdf.click(); });
        berkasPdf.addEventListener('change', perbaruiPdf);
        panelPdf.querySelector('.surat-aksi-file').hidden = false;
        berkasPdf.hidden = true;
        perbaruiPdf();
    }

    // Preview gambar upload pengumuman
    var inputGambar = document.getElementById('gambar');
    var previewGambar = document.getElementById('previewGambar');
    if (inputGambar && previewGambar) {
        inputGambar.addEventListener('change', function () {
            var file = inputGambar.files && inputGambar.files[0];
            if (!file) {
                previewGambar.style.display = 'none';
                previewGambar.src = '';
                return;
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                previewGambar.src = e.target.result;
                previewGambar.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

});
