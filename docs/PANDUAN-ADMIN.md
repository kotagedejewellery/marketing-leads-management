# Panduan Admin KGJ Leads

Panduan ini membantu Admin mengelola sumber data, akun, lead, dan pemantauan. Gunakan akun Admin untuk membuka menu **Dashboard**, **Leads**, **Statistik**, **Dashboard BOD**, **Cabang**, dan **Akun**. Akun CS menggunakan akses sesuai cabang sumbernya.

## Memulai pekerjaan harian

1. Buka **Dashboard** untuk melihat prioritas kerja dan lead terbaru. Gunakan **Buka leads** atau **Lihat laporan** untuk berpindah ke daftar atau statistik.
2. Di **Leads**, gunakan pencarian nama/nomor, filter cabang, tahap, dan queue. Filter tahap dapat memilih satu tahap, **Semua Warm**, **Semua Hot**, atau **Belum ditandai**. Queue membantu menemukan lead yang menunggu akun CS, perlu kualifikasi, jatuh tempo, diambil alih CRM, atau memiliki nomor lintas cabang.
3. Gunakan **Periode lead** untuk memilih semua lead, bulan ini, bulan sebelumnya, bulan tertentu, atau tanggal yang belum tercatat. Bulan menggunakan tanggal pertama lead tercatat; pelanggan lama yang kembali pada bulan lain tetap termasuk berdasarkan tanggal pertamanya.
4. Buka detail lead untuk melihat **Data dari import** dan **Riwayat**, serta mengubah kebutuhan, budget, tindak lanjut, hasil akhir, keterangan, dan perjalanan lead bila diperlukan. Simpan perubahan di halaman detail.
5. Untuk menambahkan lead, isi tab tanggal pada spreadsheet cabang yang terhubung. Lead masuk melalui sinkronisasi. Untuk tindakan massal, pilih lead pada daftar; Admin dapat mengarsipkan pilihan atau menetapkan cabang untuk lead yang belum memiliki cabang sumber.

## Mengelola cabang dan akun

### Cabang

1. Buka **Cabang**, isi nama cabang pada **Tambah cabang**, lalu simpan.
2. Buat akun CS pada menu **Akun**, lalu pilih CS fallback impor pada pengaturan cabang bila diperlukan. Fallback dipakai untuk lead baru yang nama CS sumbernya kosong. Jika setiap lead memiliki nama CS sumber, sinkronisasi dapat berjalan tanpa fallback.
3. Gunakan **Ubah** untuk memperbarui cabang. Hapus cabang hanya jika cabang kosong dan memenuhi syarat aplikasi; cabang yang memiliki akun atau riwayat lead tidak dapat dihapus begitu saja.

### Akun

1. Buka **Akun**, isi nama, email, kata sandi, dan peran. Untuk peran **CS**, pilih cabangnya. Untuk peran **BOD**, centang **Semua cabang** atau pilih cabang yang boleh dilihat; akun ini hanya membuka Dashboard BOD. Kata sandi baru minimal 12 karakter.
2. Jika nama CS pada spreadsheet berbeda dari nama akun, isi **Nama CS sumber / alias**, satu nama per baris, lalu pilih **Tambah akun** atau **Simpan perubahan**.
3. Periksa bagian **Nama CS sumber perlu diperiksa**. Ringkasannya menunjukkan jumlah nama, cabang, dan lead yang belum terhubung; pilih **Tampilkan** untuk melihat daftar per cabang, diurutkan dari lead terbanyak. Pilih tombol **⋯** di samping nama untuk tindakan cepat: **Jadikan alias** akun CS di cabang yang sama, atau **Buat akun CS baru**. Pilih **Catat sebagai CS tanpa akun** untuk CS yang sudah keluar atau pindah cabang: namanya mendapat baris sendiri di Dashboard BOD, tanpa membuat akun login dan tanpa mengubah lead. Catatan langsung tersimpan dan dapat dibatalkan di bagian **CS tanpa akun**. Dua nama CS yang sudah dikenal dalam satu lead, misalnya `Nanda Dila`, tidak perlu dijadikan alias; Dashboard BOD menghitungnya sebagai **Ditangani dua CS**. Formulir akun terisi otomatis dan baru tersimpan setelah Anda memilih **Simpan perubahan** atau **Tambah akun**. Untuk nama yang **cocok dengan beberapa akun**, menu menampilkan akun-akun tersebut; hapus nama itu dari akun yang tidak sesuai. Setelah akun atau alias sesuai, gunakan **Hubungkan lead sumber** untuk lead yang menunggu akun tersebut. **Rekonsiliasi lead historis** adalah tindakan terpisah untuk penugasan historis; periksa dampaknya sebelum mengonfirmasi.
4. Untuk menghentikan akses, gunakan **Nonaktifkan** dan baca dampak yang ditampilkan. Jika memindahkan akun antar cabang, periksa penugasan dan konfirmasi pengakhiran akses pendamping historis bila diminta.

## Google Sheets per cabang

### Menghubungkan atau mengganti spreadsheet bulanan

1. Pada halaman **Cabang**, bagikan spreadsheet ke email service account yang ditampilkan pada **Sumber data lead** dengan akses **Pelihat**. Jika email tidak tersedia, minta pengelola teknis memeriksa konfigurasi.
2. Pada cabang yang sesuai buka **Kelola spreadsheet → Tambah spreadsheet bulan**, pilih bulan, isi ID, dan pilih **Tambahkan bulan**. Judul spreadsheet harus memuat bulan dan tahun yang sama, misalnya `Desember 2026`.
3. Daftarkan juga ID bulan berjalan saat mulai memakai daftar ini. Setelah ada sumber bulanan, sinkronisasi otomatis hanya membaca bulan berjalan yang terdaftar; jika belum terdaftar, sistem menunggu konfigurasi tersebut.
4. Untuk membaca kembali spreadsheet bulan sebelumnya, pilih **Sinkronkan** pada bulan tersebut. Pemeriksaan historis ini tidak mengarsipkan lead otomatis. Nama yang sama tanpa nomor tetap memerlukan peninjauan.

ID lama dan data lead tetap tersimpan. Konfigurasi lama tetap bekerja sampai sumber bulanan pertama didaftarkan. Sinkronisasi bulan berjalan dijadwalkan setiap dua menit; lihat status pada masing-masing bulan untuk mengetahui hasilnya.

Spreadsheet bulan sebelumnya disinkronkan setiap hari pukul 01.00 WIB tanpa pengarsipan otomatis. Buka **Kelola spreadsheet**, lalu pilih **Periksa** pada bulan yang ingin ditinjau, atau **Ganti ID** jika file bulan tersebut berubah. Pemeriksaan dan sinkronisasi hanya membaca tab harian, bukan tabel referensi.

Lead bernomor yang dibuat dari Google Sheets setelah fitur ini aktif dapat diarsipkan otomatis jika tidak ditemukan dalam dua pembacaan lengkap berturut-turut. Data dan riwayat tetap tersimpan; lead yang kembali ditemukan dapat dipulihkan otomatis jika sebelumnya diarsipkan oleh sistem. Lead tanpa nomor, lead dari sumber lain, dan lead lama yang asalnya belum dapat dipastikan perlu diperiksa Admin.

Jika pengarsipan tertahan karena tab atau kelompok data hilang, buka **Periksa data historis** pada cabang. Periksa data dan periode. Setelah yakin bahwa isi spreadsheet aktif sudah benar, centang konfirmasi dan pilih **Terima cakupan dan lanjutkan**. Lead yang tidak ditemukan kemudian dapat diarsipkan setelah dua sinkronisasi lengkap. Ringkasan cabang menampilkan jumlah arsip dan pemulihan otomatis dalam 24 jam terakhir.

### Memeriksa data historis

Pada cabang yang terhubung, pilih **Lainnya → Periksa data historis**. Filter berdasarkan bulan tanggal pertama lead, lalu periksa alasan dan pilih lead yang ingin diarsipkan, maksimal 100 sekaligus. Gunakan **Semua bulan** untuk melihat lead tanpa tanggal. Periksa cadangan dan cakupan sumber sebelum mengonfirmasi; spreadsheet satu bulan belum tentu memuat lead bulan sebelumnya.

Jika CS mengisi Nama CS di spreadsheet setelah lead masuk, sinkronisasi berikutnya melengkapinya otomatis dan mencatat **Nama CS sumber diisi dari Google Sheets** di riwayat lead. Muat ulang halaman Leads untuk melihat data terbaru, karena daftar tidak memperbarui dirinya sendiri. Jika Nama CS sumber tetap kosong, buka **Leads → Isi Nama CS sumber**, lalu pilih **Periksa kandidat dari spreadsheet**. Periksa identitas, tanggal, tab, dan baris sebelum memilih nama CS dan mengonfirmasi. Kandidat dengan tanggal atau format kontak berbeda perlu diperiksa; nama yang sama belum tentu orang yang sama. Saat disimpan, kandidat yang dipilih diperiksa kembali ke spreadsheet. CS utama tetap sama; gunakan rekonsiliasi akun jika penugasan perlu diubah.

## Membandingkan lead awal dan setelah follow-up

1. Di **Leads**, atur cabang dan periode bila perlu. Buka **Filter lengkap**, lalu pada **Riwayat follow-up** pilih **Sudah di-follow up CS**.
2. Klik **Ekspor CSV**. File memuat semua lead yang cocok dengan filter, bukan hanya halaman yang tampil. Tanpa filter, file berisi semua lead aktif; kolom **Sudah di-follow up** membedakan keduanya. Lead arsip hanya ikut jika diekspor dari **Lihat arsip**.
3. Buka file di Excel. Kolom **Awal** adalah kondisi saat lead masuk, kolom **Sekarang** adalah kondisi terbaru, dan **Perubahan tahap** berisi Naik, Turun, atau Tetap.

- **Sudah di-follow up** berarti ada minimal satu pembaruan lead yang disimpan akun CS. Sinkronisasi, perubahan oleh Admin, dan jadwal tindak lanjut saja tidak dihitung. Follow-up di WhatsApp yang tidak dicatat di sistem tidak terlihat.
- **Perubahan tahap** membandingkan kelompok Belum ditandai, Cold, Warm, Hot, dan Closing, sama seperti Statistik. Perpindahan di dalam satu kelompok, misalnya Tanya-Tanya ke Sampai Pricelist, ditulis Tetap.
- **Tidak tercatat** berarti tahap saat lead masuk tidak tersimpan.
- Definisi Leads, keterangan, dan kebutuhan pada kolom **Awal** berasal dari spreadsheet dan dapat ikut berubah saat sinkronisasi.
- Kolom **Nomor** memakai format 62 yang seragam agar mudah dicocokkan dengan file lain.
- File berisi nomor pelanggan. Hanya Admin yang dapat mengekspor; simpan dan bagikan seperlunya.

## Arsip, hasil akhir, dan laporan

- Pada **Leads**, Admin dapat mengarsipkan lead, membuka **Lihat arsip**, memulihkan lead, atau menghapus permanen dari arsip. Penghapusan permanen juga menghapus riwayat lead dan tidak dapat dipulihkan melalui aplikasi; baca konfirmasi sebelum melanjutkan.
- **Closing** dan **Loss** adalah hasil akhir yang dicatat terpisah dari arsip. Lengkapi faktor dan catatan jika diminta; lead Loss tidak otomatis diarsipkan.
- Di **Statistik**, pilih cabang sumber, **Nama CS** bila perlu, serta **Periode dari** dan **Periode sampai**, lalu **Terapkan filter**. Halaman menampilkan kesiapan tindak lanjut, tahapan, beban kerja, kualitas data, dan hasil akhir.
- **Nama CS** berisi akun CS aktif, dikelompokkan per cabang; jika cabang dipilih, hanya CS cabang itu yang tampil, dan memilih CS saat **Semua cabang** otomatis memilih cabangnya. Filter ini memakai Nama CS sumber di spreadsheet, sama seperti filter CS di Leads, sehingga seluruh halaman, panel samping, dan tautan ke Leads menampilkan lead CS tersebut. Lead dengan nama CS yang belum cocok ke akun mana pun tidak masuk filter CS; periksa bagian **Nama CS sumber perlu diperiksa** di halaman Akun.
- Periode berlaku untuk seluruh halaman. Ringkasan, sebaran tahap, dan beban per cabang memakai **tanggal pertama lead tercatat**, sama seperti Periode lead pada daftar Leads; lead tanpa tanggal tidak ikut dihitung saat periode dipilih. Perpindahan tahap memakai **tanggal lead berpindah**. Laporan Closing dan Loss memakai **tanggal hasil akhir dicatat**.
- **Perpindahan tahap** menunjukkan pergerakan lead pada periode yang dipilih:
    - Tiga angka di bagian atas, **Naik tahap**, **Turun tahap**, dan **Lead masuk**, menghitung lead unik. Satu lead yang naik dua kali tetap dihitung satu.
    - Rincian arah, misalnya **Cold → Warm**, dipisah ke kolom **Naik tahap** dan **Turun tahap**. Di setiap kolom, rincian dikelompokkan per tahap asal (misalnya **Dari Cold**) mengikuti alur Belum ditandai → Cold → Warm → Hot → Closing, sehingga urutannya selalu sama di setiap periode. Kelompok **Dari Belum ditandai** berisi lead yang baru diberi tahap dan termasuk naik tahap. Lead yang lompat tahap tercatat langsung, misalnya **Cold → Hot**.
    - Baris **Tahap saat lead masuk** di bagian bawah menunjukkan tahap lead ketika pertama kali masuk.
    - Perubahan tahap oleh orang yang sama dalam 5 menit dihitung sebagai satu perpindahan, sehingga salah klik yang langsung dikoreksi tidak ikut terhitung.
    - Data perpindahan tersedia sejak 27 November 2026; perpindahan sebelum pencatatan otomatis aktif dilengkapi dari riwayat lead.
- **Panel samping**: pilih baris pada **Sebaran tahap aktif** (**Cold**, **Warm**, **Hot**, **Closing**, **Belum ditandai**), **Perpindahan tahap** (termasuk tombol **Tahap saat lead masuk**), atau **Beban per cabang** (termasuk **Tanpa cabang sumber**) untuk melihat lead di baris tersebut tanpa meninggalkan Statistik.
    - Panel memakai cabang dan periode yang sama, sehingga jumlahnya selalu sesuai dengan angka di Statistik. Keterangan di bawah judul panel menyebut dasar tanggalnya.
    - Setiap lead menampilkan nama, nomor, CS, tahap, dan jadwal follow-up. Panel perpindahan menampilkan tanggal lead berpindah dan mengurutkannya dari perpindahan terbaru; panel lain menampilkan tanggal lead.
    - Panel menampilkan 25 lead per halaman; gunakan **Sebelumnya** dan **Berikutnya** untuk halaman lain.
    - Pilih nama lead untuk membuka detailnya. Tombol kembali di browser membawa Anda ke Statistik dengan panel yang sama.
    - Untuk pekerjaan massal seperti arsip atau follow-up, pilih **Kelola di halaman Leads** di bagian bawah panel. Tutup panel dengan tombol **×** atau tombol Esc.

## Pengaturan akun sendiri

Gunakan menu akun untuk membuka pengaturan profil, keamanan, dan tampilan. Halaman keamanan menyediakan pengaturan kata sandi serta opsi keamanan yang tersedia pada akun; aplikasi dapat meminta konfirmasi kata sandi.

## Kendala yang sering ditemui

- **Spreadsheet tidak dapat dibaca:** periksa ID, akses Pelihat untuk service account, tab harian, dan pesan sinkronisasi pada cabang.
- **Lead tidak memiliki tanggal:** periksa nama bulan dan tahun spreadsheet, nomor tab, serta pilihan **Tanggal belum tercatat** di Leads.
- **Lead menunggu akun CS:** cocokkan nama CS sumber atau alias dengan akun CS aktif di cabang yang sama, lalu periksa tindakan **Hubungkan lead sumber**.
- **Perlu review: tanpa nomor:** periksa identitas lead sebelum menindaklanjuti. Nama yang sama tanpa nomor belum tentu menunjukkan orang yang sama; lead tersebut dapat tercatat terpisah.
- **Nomor lintas cabang:** tinjau konflik pada queue Leads; sistem tidak otomatis memindahkan kepemilikan lead.

## Referensi sumber

- [Navigasi aplikasi](../resources/js/layouts/AppLayout.vue), [rute](../routes/web.php), dan [jadwal](../routes/console.php).
- [Halaman Cabang](../resources/js/pages/Branches/Index.vue), [Akun](../resources/js/pages/Accounts/Index.vue), [Leads](../resources/js/pages/Leads/Index.vue), dan [Statistik](../resources/js/pages/Statistics.vue).
- [Layanan sinkronisasi](../app/Services/GoogleSheetSyncService.php), [layanan impor](../app/Services/LeadImportService.php), dan [glosarium](../GLOSSARY.md).
