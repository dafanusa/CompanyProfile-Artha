# PDF profil perusahaan

Tautan `/profil/company-profile.pdf` selalu memeriksa konten saat dibuka. PDF menampilkan maksimal enam proyek aktif berdasarkan waktu terakhir diperbarui. Jika waktunya sama, proyek dengan ID lebih besar tampil lebih dahulu. Gambar mengikuti sampul proyek, termasuk pilihan sampul di galeri.

Perubahan data dan gambar yang tampil di dokumen memicu pembuatan ulang otomatis. Situs memakai satu salinan di cache file Laravel. Salinan manual di pengaturan admin memiliki tautan tersendiri. File yang sudah disimpan pengunjung perlu diunduh kembali untuk memperoleh perubahan.

## Pemasangan di hosting

Jika PDF lengkap sudah berfungsi, cukup ekstrak `storage/app/private/pdf-legalitas-halaman-1.zip` di direktori Laravel dan timpa `resources/views/pdf/company-profile.blade.php`. Buka kembali PDF untuk memeriksa tabel Legalitas Perusahaan di halaman pertama.

Untuk pemasangan lengkap dengan Composer, mulai dari langkah 1. Untuk pemasangan lewat File Manager tanpa Composer, gunakan paket `storage/app/private/pdf-profil-hostinger-v3.zip` dari proyek lokal.

- Cadangkan file yang akan ditimpa. Ekstrak ZIP langsung di direktori Laravel yang berisi `artisan` (di hosting ini `public_html`). Gabungkan folder `app` dan `resources` dengan folder yang ada dan timpa file yang namanya sama.
- Periksa keberadaan `app/Support/CompanyProfileSummaryPdf.php`, `resources/company-profile-pdf/autoload.php` dan `resources/company-profile-pdf/dompdf/dompdf/src/Dompdf.php` tepat di bawah direktori Laravel. Jika ada folder tambahan bernama seperti ZIP, pindahkan isinya satu tingkat ke atas.
- Hapus ZIP dari direktori publik setelah ekstraksi dan lanjutkan ke langkah 2. Laravel memeriksa Dompdf dari Composer utama, lalu paket di `resources/company-profile-pdf`, kemudian lokasi lama di `vendor/company-profile-pdf`. Folder `vendor` tidak perlu diganti.

1. Unggah perubahan aplikasi, termasuk `composer.json` dan `composer.lock`. Jalankan `composer install --no-dev --optimize-autoloader` di direktori aplikasi.
2. Pastikan PHP mendukung DOM, MBString dan GD dengan WebP. Tanpa GD beberapa gambar akan dilewati. PHP perlu akses tulis ke `storage/framework/cache` untuk menyimpan hasil, berkas sementara, dan cache font.
3. Pindahkan file statis `public/docs/company-profile-pt-artha-buana-primacoal.pdf` ke luar direktori publik jika file itu masih ada di server. Jika direktori publik hosting adalah `public_html`, periksa juga lokasi tersebut. Laravel melayani tautan lama melalui rute yang sama dengan PDF otomatis.
4. Jalankan `php artisan route:clear` dan `php artisan view:clear` jika rute atau tampilan lama masih di-cache. Jika memakai CDN, bersihkan cache tautan lama dan pastikan kedua URL PDF mengikuti header `Cache-Control: no-store`.
5. Buka PDF melalui tombol di halaman Profil. Setelah mengedit salah satu proyek aktif, buka kembali PDF dan pastikan proyek itu muncul pertama di bagian Aktivitas Proyek Terbaru.

Tidak perlu migrasi, seeding, atau cron. Perintah opsional `php artisan compro:generate-pdf` menyiapkan cache. Gunakan `php artisan compro:generate-pdf --output=docs/profil-salinan.pdf` untuk membuat salinan statis terpisah di direktori publik.

## Pemeriksaan hasil

Jika Dompdf tidak tersedia atau pembuatan PDF utama gagal, pengunjung mendapat PDF ringkas satu halaman berisi profil, layanan, proyek terbaru dan kontak. Versi ini melewati gambar yang tidak didukung dan tidak disimpan ke cache PDF utama. Setelah Dompdf tersedia, permintaan berikutnya otomatis memakai versi lengkap lagi.

Perintah `php artisan compro:generate-pdf` menampilkan `PDF utama siap.` atau `PDF ringkas aktif.` beserta tahap yang gagal. Jika yang tampil hanya versi ringkas atau HTTP 503, lihat entri terbaru di `storage/logs/laravel.log` tepat setelah membuka PDF. Periksa pesan tentang Dompdf, ekstensi PHP, koneksi database atau izin tulis. Jangan mengaktifkan mode debug di situs publik.
