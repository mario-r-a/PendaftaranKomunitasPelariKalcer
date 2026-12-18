# Panduan Penilaian: Pelari Kalcer

Website pendaftaran komunitas lari (Laravel) dengan **Supabase Authentication** dan **Supabase Realtime Database**.

- Website: https://pelarikalcer.lius.my.id
- Repositori: https://github.com/mario-r-a/PendaftaranKomunitasPelariKalcer

| Akun admin | |
|---|---|
| Email | `admin@pelarikalcer.lius.my.id` |
| Kata sandi | `<isi di lembar pengumpulan, bukan di repositori>` |

## Cara mengecek (4 langkah)

Buka website di **dua tab** dan letakkan berdampingan (kita sebut Tab 1 dan Tab 2).

1. **Tab 1:** buka https://pelarikalcer.lius.my.id dan gulir ke bagian **Jadwal lari berikutnya**. Biarkan terbuka.
2. **Tab 2:** buka alamat yang sama, klik **Masuk** di pojok kanan atas, lalu login dengan akun admin di atas. Kalau halaman Dashboard terbuka, berarti **Authentication** berjalan.
3. **Tab 2:** klik menu **Event**, tekan **Ubah** pada salah satu event, ganti kategorinya (misalnya dari 5K ke 10K), lalu tekan **Simpan perubahan**.
4. **Tab 1:** lihat kartu event yang sama. Kategorinya sudah berubah sendiri dalam sekitar 1 detik, tanpa perlu refresh. Itu berarti **Realtime Database** berjalan.

## Bukti tambahan (opsional)

- **Realtime:** di Tab 1 tekan F12, buka tab **Network**, filter **WS**, refresh halaman, lalu klik koneksi `…supabase.co/realtime/v1/websocket`. Tab **Messages** menampilkan `phx_join` dan `postgres_changes`: koneksi langsung dari browser ke Supabase, tanpa lewat server Laravel.
- **Auth:** tombol **Masuk dengan Google** di halaman login berpindah ke `*.supabase.co/auth/v1/authorize` (login diproses Supabase Auth). Akun yang masuk tercatat di dashboard Supabase, **Authentication → Users** (tangkapan layar di lembar pengumpulan).
- **Pengguna biasa:** di halaman login, klik **Daftar** untuk membuat akun baru. Setelah daftar kamu langsung masuk ke halaman **Akunmu**; membuka `/dashboard` dengan akun biasa menghasilkan 403 karena dashboard khusus admin.

## Catatan
- Email konfirmasi pendaftaran lari memakai SMTP kampus yang sedang bermasalah; bila gagal, data tetap tersimpan dan halaman sukses memberi tahu bahwa email belum terkirim.
- RLS aktif di semua tabel: hanya `registration_feed` (tanpa data pribadi) dan `events` yang dapat dibaca publik.

## Menjalankan lokal

```bash
cp .env.example .env     # isi DB_*, SUPABASE_URL, SUPABASE_PUBLISHABLE_KEY, ADMIN_EMAILS (email admin)
composer install && npm install
php artisan key:generate
php artisan migrate
npm run build && php artisan serve
```
