# Checklist Testing Website Pengadilan Negeri

Catatan: Seluruh item di bawah ini telah diuji langsung pada Tahap 8 menggunakan PHP built-in server + database `pengadilan_db`, dengan akun `budi@example.com` (user) dan `admin@pengadilan.local` (admin). Semua data uji coba (layanan, jadwal sidang, pengumuman, pengajuan, pengaduan) dibuat lalu dihapus kembali sehingga database tetap bersih.

## Halaman Umum

- [x] Beranda tampil
- [x] Profil tampil
- [x] Layanan tampil (data dari tabel `layanan`)
- [x] Jadwal sidang tampil (data dari tabel `jadwal_sidang`)
- [x] Pengumuman tampil (data dari tabel `pengumuman`)
- [x] Kontak tampil

## Auth

- [x] Register user berhasil (email duplikat & password tidak cocok ditolak dengan benar)
- [x] Login user berhasil
- [x] Login admin berhasil
- [x] Logout berhasil (session di-destroy, redirect ke beranda)
- [x] Role user dan admin berjalan (admin tidak bisa login lewat form user dan sebaliknya)

## Dashboard User

- [x] Dashboard user tampil (statistik & sambutan nama sesuai session)
- [x] Ajukan layanan berhasil (kode otomatis `PNG-YYYYMMDD-XXXX`)
- [x] Upload dokumen pendukung berhasil (PDF tervalidasi, tersimpan di `uploads/dokumen/`)
- [x] Status pengajuan tampil dengan badge dan filter status
- [x] Detail pengajuan (modal) berjalan, termasuk link dokumen
- [x] Jadwal sidang tampil (read-only, filter tanggal & status)
- [x] Pengaduan berhasil dikirim (kode otomatis `ADU-YYYYMMDD-XXXX`)
- [x] Riwayat pengaduan tampil
- [x] Profil berhasil diedit (nama, email, no HP, alamat)
- [x] Ubah password berjalan (password lama salah ditolak, password baru tervalidasi)

## Dashboard Admin

- [x] Dashboard admin tampil (8 statistik: layanan, pengajuan per status, pengaduan, jadwal, user)
- [x] Kelola layanan berjalan (tambah, edit, hapus)
- [x] Kelola pengajuan berjalan (list, filter status, pencarian)
- [x] Update status pengajuan berhasil (+ catatan admin tersimpan)
- [x] Kelola jadwal sidang berjalan (tambah, edit, hapus)
- [x] Kelola pengumuman berjalan (tambah, edit, hapus + upload gambar, file lama otomatis terhapus)
- [x] Kelola user berjalan (aktifkan/nonaktifkan, akun admin lain terlindungi dari perubahan)

## Keamanan Dasar

- [x] User tidak bisa akses admin (redirect ke `auth/logout.php`)
- [x] Admin tidak bisa akses halaman user jika role tidak sesuai (redirect ke `auth/logout.php`)
- [x] Halaman dashboard tidak bisa dibuka tanpa login (redirect ke halaman login sesuai role)
- [x] Query menggunakan prepared statement (login, register, profil, pengajuan, pengaduan, dan seluruh CRUD admin)
- [x] Output menggunakan htmlspecialchars
- [x] Password disimpan dengan `password_hash()` dan diverifikasi dengan `password_verify()`
- [x] Upload file dibatasi tipe (PDF/JPG/JPEG/PNG) dan ukuran (maksimal 2MB), nama file dibuat unik
- [x] Tombol hapus memakai konfirmasi JavaScript (`confirm()`)
- [x] User hanya melihat pengajuan & pengaduan miliknya sendiri (diverifikasi dengan 2 akun berbeda)

## Catatan Tambahan

- Path CSS/JS/include sudah memakai `dirname(__DIR__)` (filesystem) dan konstanta `BASE_URL` (URL) sehingga tetap berfungsi baik diakses lewat virtual host maupun lewat subfolder (`http://localhost/pengadilan_negeri/...`).
- Tidak ditemukan PHP fatal error, warning, atau notice pada seluruh 48 file PHP (`php -l` + pengujian HTTP langsung).
- Responsif: sidebar dashboard menjadi satu kolom di layar mobile, tabel memakai `table-responsive`, ukuran hero & page-header menyesuaikan di breakpoint kecil.
