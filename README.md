# Optimasi Website pandawaamerta.co.id

Studi kasus perbaikan performa, SEO, dan konten untuk website perusahaan **PT Pandawa Amerta Packindo**, produsen kemasan plastik (plastik laundry, kemasan beras, inner briket, kemasan snack) di Sukoharjo, Jawa Tengah.

🔗 Website: https://pandawaamerta.co.id

**Periode:** Oktober – Desember 2026
**Stack:** WordPress · Astra · Elementor · Yoast SEO · LiteSpeed Cache · QUIC.cloud · Cloudflare · Hostinger

---

## Hasil utama

| Metrik | Sebelum | Sesudah |
|---|---|---|
| Ukuran halaman utama | ±13 MB | ±2 MB |
| LCP mobile (Lighthouse) | ±45 detik | ±6–8 detik |
| LCP desktop | — | ±1,8 detik |
| Skor PageSpeed mobile | ±21 | ±42 |
| Judul & meta SEO | Banyak kosong / tanpa keyword | Semua halaman & artikel ≤60 / ≤160 karakter |

## Yang dikerjakan

### 1. Performa
- Mengompres ulang 34 gambar terberat langsung di tempatnya, lalu purge cache Cloudflare untuk URL tersebut.
- Mengaktifkan lazy load yang ternyata dimatikan per halaman, dan konversi WebP lewat QUIC.cloud.
- Mematikan LiteSpeed Guest Mode yang menyebabkan reload halaman (redirect ±44 detik).
- Menambahkan Cache Rule di Cloudflare untuk HTML tamu (edge cache 2 jam, mengecualikan admin/login/user yang masuk).
- Memperbaiki logo header yang tampil sebagai kotak abu-abu 294px akibat lazy load.
- Menguji opsi *delay JS*, menemukan bahwa itu merusak carousel Elementor, lalu memilih konfigurasi aman.

### 2. SEO teknis
- Menyusun peta keyword per halaman (nasional + lokal Solo Raya).
- Mengubah schema situs dari *Person* menjadi *Organization* lengkap dengan profil media sosial.
- Mengisi focus keyphrase, SEO title, dan meta description seluruh halaman, artikel, kategori, dan tag.
- Menambahkan alt text deskriptif pada 110 gambar produk.
- Mengatur `llms.txt` dan tagline agar website lebih mudah dipahami AI (ChatGPT, Gemini, Perplexity).
- Mendaftarkan sitemap ke Google Search Console dan Bing Webmaster Tools, serta mengaktifkan IndexNow.
- Memindahkan domain lama pandawaamerta.com → pandawaamerta.co.id dengan redirect 301 per halaman + Change of Address di Search Console.
- Membuat redirect untuk URL lama yang 404 dan menggabungkan artikel duplikat.

### 3. Konten
- Menulis halaman dan artikel baru yang menargetkan keyword spesifik (plastik hanger laundry, plastik tempe & tahu, plastik kapas, harga plastik laundry per kg, pabrik plastik Solo).
- Menambahkan CTA penutup di 41 artikel produk.
- Menulis ulang 33 artikel dari draft dan menjadwalkannya terbit bertahap satu per hari (Nov – Des 2026).

## Pelajaran

- **Cache berlapis perlu dipurge berlapis.** LiteSpeed tidak membersihkan cache Cloudflare. Setelah mengganti file atau konten, keduanya harus dipurge.
- **Optimasi JS agresif tidak selalu aman.** *Delay JS* menaikkan skor, tetapi mematikan carousel. Fungsi tetap lebih penting daripada angka.
- **Popup menyumbang CLS besar.** Penyelesaian tuntasnya adalah keputusan bisnis (kapan popup tampil), bukan sekadar teknis.

## Isi repo

| File | Keterangan |
|---|---|
| `BACA-SAYA - cara restore.txt` | Panduan restore backup UpdraftPlus |
| `cloudflare-purge-urls-20261029.txt` | Daftar URL gambar yang dikompres & dipurge |

File backup (database, plugin, tema, media) sengaja tidak disertakan di repo ini.
