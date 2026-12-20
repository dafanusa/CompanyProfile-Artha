# Unggahan foto admin

Setiap foto asli boleh berukuran hingga 100 MB (104.857.600 byte). Browser memeriksa ukuran sebelum konversi dan memperkecil foto jika sisi terpanjang melebihi 2560 piksel. Untuk HEIC dan HEIF, browser memuat modul `heic-to` dari situs sendiri jika perlu. Aktifkan JavaScript untuk konversi ini, rasterisasi SVG dan ICO, serta tombol galeri.

PHP memeriksa ukuran dan isi file yang diterima, lalu menyimpan WebP statis dengan kualitas 85 pada disk `public`. Animasi dan metadata asli tidak disimpan. Foto lama tetap dalam format sebelumnya sampai diganti. Simpan arsip foto asli secara terpisah.

## Saat memasang di hosting

1. Bangun aset dengan `npm ci` dan `npm run build`. Pasang kode PHP, tampilan Blade dan seluruh folder `public/build` bersama-sama, termasuk manifest dan modul HEIC. Folder hasil build diabaikan oleh Git.
2. Pastikan PHP yang melayani website memiliki GD dengan dukungan baca JPEG, PNG dan tulis WebP. Aktifkan EXIF untuk orientasi foto JPEG yang dikirim langsung. Pastikan disk publik dapat ditulis dan dapat diakses dari `/storage`.
3. Periksa batas unggahan di panel hosting, PHP, web server, dan proxy. Contoh berikut mencukupi untuk satu file 100 MB beserta data formulir. Untuk beberapa file sekaligus di Pengaturan Website, sesuaikan batas total permintaan dengan jumlah ukuran semua file yang dikirim.

```ini
upload_max_filesize = 100M
post_max_size = 128M
memory_limit = 256M
```

4. Jalankan `php artisan view:clear` jika hosting menyimpan cache tampilan lama. Uji tambah dan ganti foto lalu periksa gambar di halaman proyek publik.

Jika tidak ada respons setelah memilih foto, cek apakah file JavaScript yang dimuat halaman admin sesuai dengan entri `resources/js/app.js` di `public/build/manifest.json`. Jika direktori publik hosting terpisah di `public_html`, letakkan isi `public/build` di `public_html/build`. Unggah aset sebelum mengganti manifest. Segarkan cache halaman admin setelah pemasangan.

Jika Alpine aktif tetapi versi JavaScript lama belum menyediakan `adminPhoto`, formulir akan mengirim foto seperti JPG atau PNG langsung ke PHP untuk diproses. Dalam kondisi ini, batas unggahan hosting berlaku untuk file asli. HEIC, HEIF, SVG, dan ICO memerlukan aset JavaScript terbaru.

Ukuran file dan resolusi merupakan dua batas berbeda. Permintaan langsung tanpa pengecilan di browser dapat ditolak bila melebihi 64 juta piksel atau perkiraan kebutuhan memori GD melampaui memori PHP yang tersedia. Foto beresolusi sangat tinggi juga dapat melampaui kapasitas perangkat pengguna.

Jika muncul 403 saat menyimpan, catat jam kejadian, URL dan kode permintaan jika tersedia. Cocokkan dengan log server, firewall dan Laravel. Perubahan batas ukuran tidak memastikan penyebab 403.
