# CampusBites — Daftar Fitur

Aplikasi pre-order kantin Fakultas Teknik. berikut daftar fitur yang sudah diimplementasikan.

> Status: seluruh perubahan belum di-commit.

## 👤 Sisi Buyer / Student

1. **Login & akun student** — daftar/masuk pakai nama, NIM, dan password (password di-hash).
2. **Daftar menu semua kantin** — tab All Canteen, filter per kantin, pencarian, kategori, sorting, dan pagination.
3. **Halaman detail kantin** — hero stall, daftar menu, review, dan add-to-cart langsung tanpa reload.
4. **Favorites** — tombol hati AJAX dan filter khusus menu favorit.
5. **Rating & review** — rating bintang, review dengan foto opsional, serta moderasi dari owner.
6. **Galeri 3 foto menu** — tampilan foto utama + thumbnail, bisa dibuka dalam modal.
7. **Keranjang AJAX** — tambah/kurangi/hapus item dan clear cart tanpa reload atau kehilangan posisi scroll.
8. **Checkout** — pilih dine-in/takeaway, pickup slot dengan kapasitas, validasi stok dan status buka/tutup kantin.
9. **Riwayat pesanan** — timeline status, detail pembayaran, dan auto-refresh status.
10. **Upload bukti pembayaran** — status pembayaran berubah menjadi `pending_verification` setelah upload.
11. **Reorder** — pesan ulang menu dari riwayat dengan satu klik.

## 🏪 Sisi Owner

1. **Login owner aman** — username berupa slug kantin, password ter-hash, rate limiting, dan logout regenerasi session.
2. **Dashboard owner** — ringkasan order, stok, pickup slot hari ini, dan notifikasi order baru.
3. **Buka/tutup kantin** — owner bisa mengubah status dan detail stall; buyer otomatis tidak bisa memesan saat tutup.
4. **Kelola menu lengkap** — tambah menu, edit nama/deskripsi/kategori/harga/stok, upload & hapus foto, pilih cover, dan duplikasi menu.
5. **Trash & restore menu** — hapus menu masuk Trash, bisa restore atau hapus permanen; file foto baru dihapus saat hapus permanen.
6. **Grid stok 3×3** — maksimal 9 kartu per halaman, lengkap dengan kategori, pencarian, sorting, pagination, dan bulk delete.
7. **Siklus order lengkap** — `Pending → Preparing → Ready → Completed / Cancelled`; pembatalan mengembalikan stok dan menyimpan alasan.
8. **Verifikasi pembayaran** — owner bisa menandai `paid`, `refunded`, atau menolak bukti pembayaran.
9. **Pickup slot** — 5 slot default, kapasitas dibatasi, dan ringkasan slot hari ini di dashboard.
10. **Laporan penjualan** — filter tanggal, omzet, jumlah order, pendapatan harian, menu terlaris, status pembayaran, stok rendah, dan export CSV.
11. **Moderasi review** — approve/reject, balas review, dan hapus review.

## ⚙️ Sistem & Teknis

1. **Notifikasi polling** — order baru dan perubahan status muncul tanpa WebSocket.
2. **Optimasi gambar** — resize upload, thumbnail otomatis untuk kartu menu, dan pembersihan file terkelola.
3. **Katalog menu berbeda per kantin** — 84 menu unik (21 per stall), tidak lagi sama semua.
4. **Testing** — 18 feature test, 118 assertion, semuanya lulus.
5. **Tampilan dipertahankan** — responsive, dark mode, favicon, warna logo, dan layout brand tetap sama.

## 🗂️ Status Order

| Status | Keterangan |
|---|---|
| `Pending` | Order baru masuk, menunggu diproses owner. |
| `Preparing` | Pesanan sedang disiapkan. |
| `Ready` | Pesanan siap diambil. |
| `Completed` | Pesanan selesai. |
| `Cancelled` | Pesanan dibatalkan; stok dikembalikan dan alasan dicatat. |

## 💳 Status Pembayaran

| Status | Keterangan |
|---|---|
| `unpaid` | Belum ada bukti pembayaran. |
| `pending_verification` | Bukti sudah diunggah, menunggu verifikasi owner. |
| `paid` | Pembayaran sudah diverifikasi. |
| `refunded` | Pembayaran dikembalikan. |

## 🧪 Hasil Verifikasi

- `php artisan test`: **18 passed (118 assertions)**.
- `php artisan migrate:fresh --seed` berhasil: 4 kantin, 84 menu, 5 pickup slot.
- Setiap kantin memiliki 21 menu unik — tidak ada nama menu yang duplikat antar stall.
- Halaman buyer, detail kantin, checkout, riwayat order, dashboard owner, editor menu, dan laporan sudah dicek.
- Dark mode, desktop, dan simulasi mobile 390px tidak mengalami horizontal overflow.
- `php artisan view:cache` dan `git diff --check` bersih.
