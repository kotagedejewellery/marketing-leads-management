# KGJ Leads

KGJ Leads adalah ruang kerja internal untuk membantu tim Customer Service (CS) dan Admin Kotagede Jewellery mengelola lead dengan rapi, cepat, dan mudah dipantau.

Sistem ini menggantikan proses pemantauan lead yang sebelumnya tersebar di spreadsheet harian. Setiap calon pelanggan memiliki satu data utama, status yang jelas, serta riwayat pembaruan yang dapat ditelusuri.

## Tujuan

- Memudahkan CS melihat dan memperbarui lead yang menjadi tanggung jawabnya.
- Memudahkan Admin memantau seluruh cabang, pembagian lead, dan perkembangan follow-up.
- Menyimpan informasi kebutuhan calon pelanggan secara lebih terstruktur.
- Mengurangi risiko data ganda, lead terlewat, atau status yang tidak terbarui.

## Siapa yang menggunakan?

### Admin

Admin dapat melihat seluruh data lead, mengelola cabang dan akun CS, memantau sinkronisasi spreadsheet, serta menangani pengecualian seperti lead tanpa penanggung jawab atau nomor lintas cabang.

### Customer Service

CS melihat dan memperbarui lead aktif dari cabang sumbernya. Lead baru dimasukkan melalui tab tanggal spreadsheet, lalu CS memperbarui perkembangan konsultasi, kebutuhan pelanggan, jadwal follow-up, dan catatan di sistem.

## Alur kerja harian

1. CS mengisi spreadsheet harian cabangnya pada tab tanggal `1` sampai `31`.
2. Sistem membaca spreadsheet setiap dua menit dan menyimpan lead baru ke cabang sumbernya.
3. Nama CS sumber dicocokkan dengan akun atau alias aktif di cabang. CS default dipakai jika Nama CS sumber kosong; nama yang belum cocok menunggu peninjauan Admin.
4. CS memperbarui status, kebutuhan, catatan, dan follow-up dari sistem.
5. Bila batas follow-up terlewati tanpa aktivitas lanjutan, sistem memberi penanda pengambilalihan CRM tanpa mengganti CS utama.
6. Admin memantau antrean follow-up, pengambilalihan CRM, kualitas data, konflik nomor lintas cabang, serta sinkronisasi tiap cabang.

Lead dapat diarsipkan agar tidak tampil pada daftar aktif dan dapat dipulihkan kembali. Penghapusan permanen hanya tersedia dari arsip karena tindakan ini juga menghapus seluruh riwayat lead. Daftar lead menyediakan pilihan untuk tindakan massal sesuai hak Admin.

## Status perkembangan lead

| Kelompok | Status yang tersedia                                   |
| -------- | ------------------------------------------------------ |
| Cold     | Klik saja                                              |
| Warm     | Tanya-Tanya, Sampai Pricelist                          |
| Hot      | Datang Offline, Diskusi Online, Closing / Repeat Order |

Setiap lead memiliki satu status perkembangan terbaru. Seluruh perubahan tetap tersimpan dalam riwayat sehingga alur komunikasi dapat ditinjau kembali.

## Informasi yang dicatat

Selain nama dan nomor pelanggan, sistem membantu mencatat:

- kebutuhan pelanggan, seperti tunangan, lamaran, nikahan, anniversary, atau lainnya;
- waktu pemakaian dan kisaran budget;
- catatan konsultasi dan jadwal follow-up;
- sumber dan campaign asal lead;
- status perkembangan serta riwayat pembaruan.

## Sumber data lead

Lead baru ditambahkan pada tab harian spreadsheet cabang dan masuk melalui sinkronisasi. Lead manual atau impor lama tetap tersedia.

## Sumber Google Sheets per cabang

Admin mengisi **Google Spreadsheet ID** pada menu Cabang, menambahkan satu atau beberapa akun CS aktif, lalu memilih satu **CS default impor**. Nama CS sumber dicocokkan dengan akun atau alias aktif; CS default digunakan ketika nama sumber kosong. Semua CS aktif di cabang sumber dapat memperbarui lead cabangnya. Spreadsheet dibagikan sebagai Viewer kepada Service Account sistem. Simpan kredensial Service Account sebagai `secrets/google-service-account.json` di server (file ini tidak masuk Git). Tombol **Sinkronkan** pada cabang digunakan saat ingin mengecek satu sumber sekarang juga; sinkronisasi rutin tetap berjalan otomatis.

Sebelum memindahkan akun CS ke cabang lain, pindahkan atau lepaskan dulu seluruh penugasan lead aktifnya. Aturan ini menjaga lead tidak terlihat seolah-olah berpindah cabang hanya karena akun CS dipindahkan.

Jika nomor yang sama muncul pada spreadsheet cabang lain, sistem tidak memindahkan pemiliknya secara otomatis. Lead diberi tanda nomor lintas cabang agar Admin dapat meninjaunya.

## Bantuan

Jika data tidak muncul, status tidak dapat diperbarui, atau akses akun bermasalah, hubungi Admin sistem terlebih dahulu. Admin dapat membantu mengecek cabang, akun CS, dan penugasan lead.

Dokumen khusus untuk pengelola teknis tersedia di [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).
