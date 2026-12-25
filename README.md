# KGJ Leads

KGJ Leads adalah ruang kerja internal Kotagede Jewellery untuk mengelola calon pelanggan (lead) dari awal percakapan sampai hasil akhirnya. Sistem ini dipakai oleh tim Customer Service (CS) dan Admin setiap hari, di komputer maupun ponsel.

Sebelumnya, pemantauan lead tersebar di banyak tab spreadsheet harian dan kolom akun WhatsApp. Di KGJ Leads, setiap calon pelanggan memiliki **satu data utama**, **satu status terbaru**, dan **riwayat lengkap** yang dapat ditelusuri kapan saja.

## Tujuan sistem

- **Memudahkan CS bekerja.** CS dapat melihat dan memperbarui lead cabangnya dalam hitungan detik, tanpa menelusuri spreadsheet.
- **Memudahkan Admin memantau.** Admin melihat seluruh cabang, pembagian kerja, dan perkembangan follow-up tanpa perlu meminta rekap manual.
- **Mencatat kebutuhan pelanggan secara terstruktur.** Kebutuhan, waktu pemakaian, budget, dan catatan konsultasi tersimpan rapi di satu tempat.
- **Mencegah lead terlewat.** Sistem membantu menghindari data ganda, follow-up yang terlupa, dan status yang tidak diperbarui.

## Siapa yang menggunakan?

| Peran                     | Yang dilakukan                                                                                                                                                                                                                 |
| ------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| **Customer Service (CS)** | Menindaklanjuti lead aktif dari cabangnya: memperbarui tahap, kebutuhan pelanggan, jadwal follow-up, catatan, dan hasil akhir.                                                                                                 |
| **Admin**                 | Memantau seluruh cabang, mengelola cabang dan akun CS, mengawasi sinkronisasi spreadsheet, mengelola arsip, serta menangani kasus khusus seperti lead tanpa penanggung jawab atau nomor yang muncul di lebih dari satu cabang. |
| **BOD**                   | Membaca ringkasan kinerja lead dan cabang di Dashboard BOD, tanpa akses ke data pelanggan.                                                                                                                                     |

## Alur kerja harian

1. CS mencatat lead baru di spreadsheet harian cabangnya, pada tab tanggal `1` sampai `31`.
2. Setiap dua menit, sistem membaca spreadsheet tersebut dan memasukkan lead baru ke cabang asalnya.
3. Lead diberikan kepada CS sesuai **Nama CS** di spreadsheet. Jika Nama CS masih kosong, lead diberikan sementara kepada CS default cabang. Jika Nama CS diisi belakangan, sistem melengkapinya secara otomatis dan mencatatnya di riwayat lead.
4. CS memperbarui perkembangan lead langsung di sistem.
5. Admin memantau prioritas kerja, kualitas data, dan laporan dari Dashboard dan Statistik.

## Fitur utama

### Dashboard prioritas kerja

Ringkasan pekerjaan yang perlu segera ditangani, seperti follow-up yang sudah jatuh tempo, data pelanggan yang belum lengkap, dan lead yang baru diperbarui.

### Daftar lead

- **Pencarian dan filter.** Cari lead berdasarkan nama atau nomor. Saring berdasarkan cabang, tahap, hasil akhir, kebutuhan, budget, jadwal follow-up, dan CS.
- **Periode lead.** Tampilkan lead bulan ini, bulan sebelumnya, bulan tertentu, atau lead yang tanggalnya belum tercatat.
- **Riwayat follow-up dan Ekspor CSV.** Saring lead yang sudah atau belum di-follow up CS. Admin dapat mengunduh seluruh lead hasil filter, satu baris per nomor, dengan kondisi awal di samping kondisi sekarang.
- **Antrean khusus.** Temukan dengan cepat lead yang menunggu akun CS, perlu dilengkapi, jatuh tempo, diambil alih CRM, atau memiliki nomor di lebih dari satu cabang.
- **Pembaruan cepat.** Perubahan langsung dari daftar tersimpan otomatis. Jika lead yang sama sedang diubah CS lain, sistem memberi tahu agar data tidak saling menimpa.
- **Pindah halaman yang aman.** Jika ada perubahan yang belum tersimpan, sistem meminta konfirmasi sebelum berpindah halaman.

### Detail dan riwayat lead

Setiap lead memiliki halaman detail yang berisi data asal dari spreadsheet, data kerja CS, dan **riwayat** setiap perubahan: siapa yang mengubah, apa yang diubah, dan kapan.

### Tahap perkembangan lead

| Kelompok | Tahap                                                  |
| -------- | ------------------------------------------------------ |
| Cold     | Klik saja                                              |
| Warm     | Tanya-Tanya, Sampai Pricelist                          |
| Hot      | Datang Offline, Diskusi Online, Closing / Repeat Order |

Setiap lead memiliki satu tahap terbaru, dan seluruh perubahannya tetap tersimpan di riwayat.

### Kebutuhan pelanggan

CS mencatat:

- kebutuhan pelanggan (tunangan, lamaran, nikahan, anniversary, atau lainnya);
- waktu pemakaian dan kisaran budget;
- keterangan konsultasi;
- sumber dan campaign asal lead.

### Follow-up dan pengambilalihan CRM

CS menetapkan jadwal follow-up berikutnya. Jika jadwal terlewat tanpa aktivitas lanjutan, sistem memberi penanda **diambil alih CRM** agar lead tidak terlupakan. Penanda ini tidak mengganti CS penanggung jawab.

### Hasil akhir: Closing atau Loss

Saat percakapan selesai, CS mencatat hasil akhir **Closing** atau **Loss** beserta alasan utamanya. Hasil akhir menghentikan jadwal follow-up. Lead Loss tetap dapat dibuka kembali jika pelanggan melanjutkan percakapan.

### Sinkronisasi spreadsheet cabang

- Setiap cabang terhubung ke spreadsheet bulanannya masing-masing.
- Spreadsheet bulan berjalan dibaca setiap dua menit. Spreadsheet bulan sebelumnya diperiksa setiap hari pukul 01.00 WIB.
- Data yang sudah dikerjakan CS di sistem tidak pernah ditimpa oleh spreadsheet.
- Admin dapat menjalankan sinkronisasi kapan saja dan melihat status tiap cabang.

### Perlindungan data

- **Nomor di lebih dari satu cabang** tidak dipindahkan otomatis. Lead diberi tanda agar Admin meninjaunya.
- **Lead tanpa nomor** ditandai untuk ditinjau, karena nama yang sama belum tentu orang yang sama.
- **Lead yang hilang dari spreadsheet** dapat diarsipkan otomatis setelah dipastikan dua kali. Jika muncul kembali, lead yang diarsipkan oleh sistem dipulihkan otomatis.

### Arsip

Lead dapat diarsipkan agar tidak tampil di daftar kerja, lalu dipulihkan kembali bila diperlukan. Penghapusan permanen hanya dapat dilakukan dari arsip, karena tindakan ini juga menghapus seluruh riwayat lead.

### Statistik

Ringkasan jumlah lead, kelengkapan data, jadwal follow-up, sebaran tahap, perpindahan tahap (misalnya Cold ke Warm), beban kerja per cabang, serta laporan Closing dan Loss beserta alasannya.

- Pilih **cabang**, **nama CS**, dan **periode** untuk melihat laporan pada cakupan dan rentang waktu tertentu. Filter nama CS memakai nama CS di spreadsheet, sama seperti di halaman Leads; CS hanya dapat memilih CS di cabangnya sendiri.
- Ringkasan, tahap, dan beban cabang dihitung berdasarkan **tanggal lead masuk**.
- Perpindahan tahap dihitung berdasarkan **tanggal lead berpindah**. Laporannya diawali jumlah lead yang **naik tahap**, **turun tahap**, dan **masuk** pada periode, lalu rincian arahnya (misalnya Cold ke Warm) di kolom Naik dan Turun, serta tahap lead saat pertama kali masuk. Salah klik yang dikoreksi dalam 5 menit tidak ikut terhitung. Data perpindahan tersedia sejak 27 November 2026, dilengkapi dari riwayat lead.
- Laporan Closing dan Loss dihitung berdasarkan **tanggal hasil akhir dicatat**.
- Pilih baris pada **sebaran tahap**, **perpindahan tahap**, atau **beban per cabang** untuk melihat daftar lead di **panel samping** tanpa meninggalkan halaman Statistik. Jumlah lead di panel selalu sama dengan angka di laporan. Dari panel, buka detail lead atau lanjutkan ke halaman Leads untuk mengelolanya.

### Dashboard BOD

Halaman baca-saja untuk direksi, dengan empat bagian: **Ringkasan**, **Cabang**, **CS**, dan **Closing & Loss**. Admin juga dapat membukanya.

- Angkanya memakai perhitungan yang sama dengan Statistik untuk cabang dan periode yang sama.
- Tampilan awal memuat semua cabang yang diizinkan, dari awal bulan sampai hari ini. Filter berlaku di semua bagian dan pada **Ekspor CSV**.
- Menu **Cabang** juga menampilkan **perpindahan tahap** per cabang dan rincian arahnya, dihitung menurut tanggal pindah seperti di Statistik.
- Menu **CS** menampilkan lead, follow-up, jadwal terlewat, dan lead yang dikerjakan per CS. Kepemilikan lead mengikuti Nama CS di spreadsheet, sama seperti filter CS di Leads dan Statistik.
- Halaman dan CSV hanya berisi jumlah. Nama, nomor kontak, dan catatan pelanggan tidak dikirim.
- Catatan **Analisa**, **Kesimpulan**, dan **Rekomendasi** disusun dari aturan tetap berdasarkan angka yang tampil.

Lihat [Panduan BOD](docs/PANDUAN-BOD.md).

### Pengelolaan cabang dan akun (Admin)

- Menambah dan mengubah cabang, serta menentukan CS default untuk lead baru.
- Membuat akun BOD dan menentukan cabang yang dapat dilihatnya.
- Membuat akun CS, mencatat variasi nama CS yang dipakai di spreadsheet, dan menonaktifkan akun yang tidak lagi digunakan.
- Memeriksa **nama CS sumber** di spreadsheet yang belum terhubung ke akun. Daftarnya dikelompokkan per cabang dan diurutkan dari lead terbanyak, dan setiap nama dapat langsung dijadikan alias akun CS yang sesuai, dibuatkan akun baru, atau dicatat sebagai CS tanpa akun.
- Menghubungkan lead yang menunggu akun CS setelah akunnya tersedia.

### Pengaturan akun pribadi

Setiap pengguna dapat mengatur profil, kata sandi, opsi keamanan akun, dan tampilan aplikasi.

## Hak akses

| Tindakan                                     |       CS        |     Admin      |
| -------------------------------------------- | :-------------: | :------------: |
| Melihat dan memperbarui lead cabang sendiri  |        ✓        |       ✓        |
| Melihat lead seluruh cabang                  |                 |       ✓        |
| Mengarsipkan, memulihkan, dan menghapus lead |                 |       ✓        |
| Mengelola cabang, akun, dan spreadsheet      |                 |       ✓        |
| Melihat statistik                            | Cakupan sendiri | Seluruh cabang |

## Panduan dan bantuan

- Panduan langkah demi langkah untuk CS: [docs/PANDUAN-CS.md](docs/PANDUAN-CS.md)
- Panduan untuk Admin: [docs/PANDUAN-ADMIN.md](docs/PANDUAN-ADMIN.md)

Jika data tidak muncul, status tidak dapat diperbarui, atau ada masalah akses akun, hubungi Admin sistem terlebih dahulu.

Dokumen untuk pengelola teknis tersedia di [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).
