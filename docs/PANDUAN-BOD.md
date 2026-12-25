# Panduan Dashboard BOD

Dashboard BOD menampilkan ringkasan kinerja lead dan cabang. Halaman ini hanya untuk dibaca dan tidak memuat data pelanggan. Setelah masuk dengan akun BOD, Anda langsung sampai di halaman ini.

## Memilih data

- **Cabang**: pilih semua cabang atau satu cabang. Memilih nama cabang di tabel memberi hasil yang sama; pilih sekali lagi untuk kembali ke semua cabang.
- **Periode**: hari ini, kemarin, bulan ini, seluruh periode, atau rentang khusus. Awalnya **bulan ini**, dari tanggal 1 sampai hari ini.
- Pilihan ini berlaku di keempat bagian dan pada **Ekspor CSV**.

## Membaca angka

| Angka                                | Artinya                                                               | Dasar tanggal         |
| ------------------------------------ | --------------------------------------------------------------------- | --------------------- |
| **Lead aktif**                       | Lead yang belum diarsipkan                                            | Tanggal lead masuk    |
| **Tahap Closing**                    | Lead aktif yang sekarang berada di tahap Closing                      | Tanggal lead masuk    |
| **Kualifikasi lengkap**              | Kebutuhan, tanggal pakai, dan budget sudah terisi                     | Tanggal lead masuk    |
| **Follow-up terjadwal**              | Lead yang memiliki jadwal, termasuk jadwal yang sudah lewat           | Tanggal lead masuk    |
| **Hasil closing** dan **hasil loss** | Hasil akhir yang dicatat CS, termasuk pada lead yang sudah diarsipkan | Tanggal hasil dicatat |

- Angka besar di **Ringkasan** adalah lead yang masuk pada periode terpilih dan masih aktif. Baris di bawahnya, **total lead aktif**, menghitung semua lead aktif di cabang yang sama tanpa melihat tanggal, termasuk lead bulan sebelumnya dan lead tanpa tanggal. Untuk semua cabang, totalnya sama dengan halaman Leads tanpa filter.
- **Rekomendasi** di Ringkasan juga menyebut jumlah lead Hot di luar periode terpilih, jika ada. Pilih **Seluruh periode** untuk melihat semuanya.
- **Tahap Closing** dan **hasil closing** adalah dua angka berbeda, sehingga jumlahnya bisa tidak sama.
- Lead tanpa tanggal hanya terhitung pada **Seluruh periode** dan **total lead aktif**.
- Baris **Tanpa cabang sumber** muncul jika ada lead yang cabangnya belum ditentukan. Baris ini hanya tampil untuk akun dengan akses semua cabang.
- Tanda **—** berarti persentase tidak dapat dihitung karena belum ada data.

## Empat bagian

- **Ringkasan**: pilih tahap pada cincin atau daftarnya untuk melihat porsinya. Pilih sekali lagi untuk kembali ke tahap terbesar.
- **Cabang**: pilih judul kolom **Aktif**, **Hot**, atau **Closing** untuk mengurutkan. Bandingkan kepekatan warna di dalam kolom yang sama. Bagian **Perpindahan tahap** dijelaskan di bawah.
- **CS**: pilih judul kolom untuk mengurutkan, atau nama CS untuk melihat rinciannya. Penjelasannya ada di bawah.
- **Closing & Loss**: menampilkan lima alasan teratas. Pilih **Lihat semua alasan** untuk daftar lengkap.

## Perpindahan tahap

Bagian ini ada di menu **Cabang** dan mengikuti pilihan cabang serta periode. Angkanya sama dengan laporan perpindahan tahap di Statistik.

- Perhitungan memakai **tanggal lead berpindah**, bukan tanggal lead masuk. Lead lama yang naik tahap pada periode ini ikut terhitung.
- **Naik tahap** adalah jumlah lead yang pindah ke tahap lebih tinggi, dengan urutan Belum ditandai, Cold, Warm, Hot, lalu Closing. **Turun tahap** adalah kebalikannya.
- **Baru ditandai** adalah bagian dari Naik tahap: lead yang sebelumnya belum memiliki tahap. Angka ini menunjukkan pencatatan CS, belum tentu kemajuan lead.
- **Masuk ke Hot** dan **Masuk ke Closing** menghitung lead yang naik ke tahap itu, termasuk yang baru ditandai.
- **Rincian arah** dibaca dari baris (tahap asal) ke kolom (tahap tujuan). Satu lead bisa pindah lebih dari sekali, sehingga jumlahnya bisa lebih besar daripada Naik tahap.
- Lead yang baru masuk tidak dihitung sebagai perpindahan.

## Menu CS

Menu ini membantu melihat CS mana yang perlu dibantu. Urutan awalnya menurut jumlah lead, bukan peringkat kinerja, karena jumlah dan jenis lead tiap CS berbeda.

| Angka                  | Artinya                                                                                     | Dasar tanggal      |
| ---------------------- | ------------------------------------------------------------------------------------------- | ------------------ |
| **Lead**               | Lead aktif milik CS menurut **Nama CS** di spreadsheet                                      | Tanggal lead masuk |
| **Sudah di-follow up** | Lead yang pernah diperbarui CS di Lead Control                                              | Tanggal lead masuk |
| **Terjadwal**          | Lead yang memiliki jadwal follow-up; **terlewat** di bawahnya berarti jadwalnya sudah lewat | Tanggal lead masuk |
| **Lead dikerjakan**    | Lead yang diperbarui akun CS itu, termasuk lead milik CS lain dan yang diarsipkan           | Tanggal pembaruan  |

- Kolom **Cold** sampai **Belum ditandai** memakai warna seperti tabel Cabang. Warna lebih pekat berarti jumlah lebih banyak dibanding CS lain, bukan kinerja lebih baik. Baris **Ditangani dua CS** dan **Belum terhubung ke CS** tidak diberi warna.
- Follow-up lewat WhatsApp atau telepon hanya terlihat jika CS mencatatnya di Lead Control.
- Tanda **\*** berarti CS itu memiliki kurang dari 20 lead, sehingga persentasenya mudah berubah.
- Baris bertanda **tanpa akun** adalah nama CS yang dicatat admin karena orangnya sudah keluar atau pindah cabang.
- Baris **Ditangani dua CS** berisi lead yang Nama CS-nya memuat dua nama. Setiap lead dihitung sekali dan tidak ditambahkan ke angka masing-masing CS. Pilih baris itu untuk melihat lead dan closing per pasangan.
- Baris **Belum terhubung ke CS** berisi lead yang belum bisa dihitung ke satu akun CS aktif. Pilih baris itu untuk melihat cabang, penyebab, dan nama yang tertulis di spreadsheet. Admin memperbaikinya di menu **Akun**; Nama CS yang kosong diisi di spreadsheet atau lewat **Leads → Isi Nama CS sumber**.
- Jika satu lead dikerjakan beberapa CS, lead itu dihitung sekali pada total **Lead dikerjakan**.
- Rincian CS memuat persentase tiap tahap, perpindahan tahap (menurut tanggal pindah), serta hasil closing dan loss (menurut tanggal hasil dicatat).

## Ekspor CSV

Di menu **CS**, file berisi satu baris per CS. Lead yang ditangani dua CS ditulis per cabang beserta pasangannya, dan lead yang belum terhubung beserta penyebabnya. Di menu lain, file berisi satu baris per cabang.

File dapat langsung dibuka di Excel. Kolom **Jenis baris** membedakan `Cabang` dan `Total`, atau `CS`, `CS tanpa akun`, `Ditangani dua CS`, `Belum terhubung`, dan `Total` di menu CS. Jangan sertakan baris `Total` saat menjumlahkan agar angka tidak terhitung dua kali.

## Jika ada kendala

- **Data belum berhasil dimuat**: pilih **Coba lagi**. Angka yang masih tampil adalah data sebelum filter diganti.
- **Data sudah lebih dari 15 menit**: pilih **Muat ulang** di bagian bawah halaman.
- **Belum diberi akses ke cabang mana pun**: hubungi admin Lead Control.
