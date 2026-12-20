# Absensi Magang Bakesbangpol DKI Jakarta

Sistem absensi digital untuk peserta magang. Mencatat status HADIR, IZIN, SAKIT, dan WFH.

## Fitur
- Login admin dan halaman absen untuk peserta magang
- Dashboard, rekap, kalender kehadiran, dan hari libur
- Absen massal dan absen lewat QR code
- Laporan dan cetakan rekap (siap PDF)
- Reset password, pengumuman, dan backup database
- Tampilan terang dan gelap

## Teknologi
PHP Native, MySQL, Bootstrap 5, dan JavaScript.

## Cara menjalankan
1. Taruh folder di `C:\laragon\www\` (atau `htdocs` di XAMPP).
2. Nyalakan Apache dan MySQL.
3. Import `database.sql` ke MySQL.
4. Buka `http://localhost/sistem-absensi-karyawan/`.
5. Buat akun admin pertama, lalu segera ganti passwordnya.

## Catatan
Folder `backup` berisi data dan tidak disertakan di repository.
