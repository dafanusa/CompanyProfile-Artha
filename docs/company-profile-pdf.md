# PDF profil perusahaan

Tautan `/profil/company-profile.pdf` selalu memeriksa konten saat dibuka. PDF menampilkan maksimal enam proyek aktif berdasarkan waktu terakhir diperbarui. Jika waktunya sama, proyek dengan ID lebih besar tampil lebih dahulu. Gambar mengikuti sampul proyek, termasuk pilihan sampul di galeri.

Perubahan data dan gambar yang tampil di dokumen memicu pembuatan ulang otomatis. Situs memakai satu salinan di cache file Laravel. Salinan manual di pengaturan admin memiliki tautan tersendiri. File yang sudah disimpan pengunjung perlu diunduh kembali untuk memperoleh perubahan.

## Pemasangan di hosting

1. Unggah perubahan aplikasi, termasuk `composer.json` dan `composer.lock`. Jalankan `composer install --no-dev --optimize-autoloader` di direktori aplikasi. Jika hosting tidak menyediakan Composer, siapkan dependensi di lingkungan build yang sesuai dan sertakan folder `vendor` hasil instalasi.
2. Pastikan PHP mendukung DOM, MBString dan GD dengan WebP. PHP perlu akses tulis ke `storage/framework/cache` dan direktori sementara PHP.
3. Pindahkan file statis `public/docs/company-profile-pt-artha-buana-primacoal.pdf` ke luar direktori publik jika file itu masih ada di server. Jika direktori publik hosting adalah `public_html`, periksa juga lokasi tersebut. Laravel melayani tautan lama melalui rute yang sama dengan PDF otomatis.
4. Jalankan `php artisan route:clear` dan `php artisan view:clear` jika rute atau tampilan lama masih di-cache. Jika memakai CDN, bersihkan cache tautan lama dan pastikan kedua URL PDF mengikuti header `Cache-Control: no-store`.
5. Buka PDF melalui tombol di halaman Profil. Setelah mengedit salah satu proyek aktif, buka kembali PDF dan pastikan proyek itu muncul pertama di bagian Aktivitas Proyek Terbaru.

Tidak perlu migrasi, seeding, atau cron. Perintah opsional `php artisan compro:generate-pdf` menyiapkan cache. Gunakan `php artisan compro:generate-pdf --output=docs/profil-salinan.pdf` untuk membuat salinan statis terpisah di direktori publik.
