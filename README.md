# Kasir Kedai Sore Syahla

Aplikasi kasir PHP 8+ dan MySQL 8+ yang berkasnya dipisahkan per fungsi agar lebih mudah dipelajari.

## Menjalankan
1. Import `database.sql` ke MySQL.
2. Buka `app/config/database.php`, lalu sesuaikan nama database, username, dan kata sandi MySQL.
3. Jalankan server PHP dari folder ini: `php -S localhost:8000`.
4. Buka `http://localhost:8000`.

Login awal: **owner / password**. Setelah masuk, buat akun sesuai peran melalui menu **Pengguna**. Ganti kata sandi awal sebelum penggunaan nyata.

## Susunan berkas
- `index.php`: pintu masuk aplikasi dan pemilih halaman.
- `app/config/database.php`: konfigurasi koneksi database dan zona waktu.
- `app/includes/helpers.php`: fungsi umum, format rupiah, sesi, dan perlindungan CSRF.
- `app/includes/layout.php`: tampilan bersama, navigasi, gaya, dan tabel riwayat.
- `app/actions/handle_post.php`: proses formulir login, menu, transaksi, dan akun.
- `app/pages/home.php`: ringkasan aktivitas.
- `app/pages/menus.php`: tambah, ubah, hapus menu dan stok.
- `app/pages/new.php`: keranjang multi-item dan kalkulasi subtotal/total.
- `app/pages/history.php`: riwayat transaksi.
- `app/pages/detail.php`: rincian nota dan cetak struk.
- `app/pages/report.php`: laporan omzet, transaksi, dan menu terjual.
- `app/pages/users.php`: pengelolaan akun dan peran.
- `database.sql`: pembuatan tabel dan data contoh.

## Hak akses
- **Owner**: semua fitur, termasuk laporan omzet dan semua akun.
- **Admin**: menu, transaksi, riwayat, laporan, dan akun Kasir.
- **Kasir**: membuat transaksi dan melihat riwayat/nota.

Validasi stok dilakukan di server dan transaksi database mengunci stok saat diproses. Laporan dapat difilter berdasarkan tanggal dan aksesnya dibatasi di server.

Ilustrasi login: `kedai-senja.svg` (berkas lokal, tanpa koneksi gambar eksternal).


## Demo Website

Aplikasi live: https://syahlaintanc.lovestoblog.com/kedai_sore_syahla/index.php?page=login

