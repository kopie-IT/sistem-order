# Sistem Order

Sistem Order adalah sebuah aplikasi web yang dibangunkan menggunakan PHP untuk menguruskan pesanan makanan secara sistematik. Ia direka khas untuk melancarkan proses dari pelanggan membuat pesanan sehinggalah makanan disediakan di dapur dan pembayaran diselesaikan.

## Demo Live

Anda boleh menguji sistem ini secara langsung di: **[https://sistem-order.frenflo.com/](https://sistem-order.frenflo.com/)**

## Ciri-ciri Utama

* **Menu dan Pesanan:** Pelanggan boleh melihat senarai makanan dan minuman, menambah ke troli (cart), serta membuat pembayaran dan menjejaki status pesanan mereka.
* **Papan Pemuka Dapur (Kitchen Dashboard):** Kakitangan dapur akan menerima pesanan secara langsung dan boleh mengemas kini status penyediaan.
* **Pengurusan Pentadbir (Admin):** Memudahkan pengurusan pengguna, konfigurasi sistem, dan pengemaskinian menu.
* **Laporan Jualan:** Merekodkan jualan harian, bulanan, dan tahunan, serta menjejaki item menu yang paling popular.
* **Pengurusan Runcit (Grocery):** Mempunyai modul senarai semak runcit bagi memastikan bahan mentah sentiasa mencukupi.

## Aliran Proses Pesanan (Process Flow)

Sistem ini mempunyai dua jenis aliran pembayaran yang boleh ditetapkan oleh pentadbir mengikut kesesuaian operasi kedai:

### Pilihan 1: Bayar Dahulu (Pay First) - *Disyorkan*
1. **Pelanggan Membuat Pesanan:** Pelanggan memilih makanan dan "Checkout".
2. **Buat Pembayaran (Make Payment):** Pesanan akan mendapat status `Buat Pembayaran`. Pelanggan perlu pergi ke kaunter juruwang untuk membuat bayaran.
3. **Pengesahan Juruwang:** Juruwang/Staf melihat pesanan di *Kitchen Dashboard* dengan label `Belum Bayar`. Mereka akan menekan butang **Sahkan Bayaran**.
4. **Masuk ke Dapur (Pending):** Selepas disahkan, status pesanan bertukar kepada `Menunggu` (Pending) dan staf dapur akan menerima pesanan tersebut.
5. **Disediakan & Siap:** Dapur menukar status kepada `Sedang Disediakan`, kemudian `Siap` apabila makanan sedia untuk diambil/dihantar.
6. **Selesai:** Pesanan diserahkan dan ditanda `Selesai`.

### Pilihan 2: Bayar Kemudian (Pay Later)
1. **Pelanggan Membuat Pesanan:** Pelanggan "Checkout" dan pesanan terus dihantar ke dapur (Status `Menunggu`).
2. **Dapur Menyediakan Makanan:** Proses berjalan seperti biasa (Menunggu -> Sedang Disediakan -> Siap).
3. **Pembayaran:** Pelanggan membuat pembayaran sama ada di akhir pesanan (selepas makan) atau ketika mengambil makanan (Siap). Juruwang/Staf menekan butang `Selesai`.

> **Cara menukar tetapan ini:** Log masuk sebagai Admin, pergi ke **Konfigurasi Sistem > Payment**. Ubah `Aliran Pembayaran` kepada *Bayar Dahulu* atau *Bayar Kemudian* dan simpan tetapan.

## Teknologi

* PHP
* Pangkalan Data Relational (SQL)
* HTML, CSS, JavaScript (Frontend)
* Docker & Docker Compose (Penyediaan persekitaran pembangunan)

## Cara Pemasangan (Gunakan Docker)

Bagi menjalankan aplikasi ini di komputer anda, pastikan Docker dan Docker Compose telah dipasang.

1. Buka terminal (command prompt) di dalam folder projek.
2. Jalankan arahan berikut:
   ```bash
   docker-compose up -d
   ```
3. Akses aplikasi melalui pelayar web (browser) di pautan `http://localhost`.

## Maklumat Log Masuk (Credentials) - Untuk Testing

Maklumat lanjut mengenai akaun pengujian boleh disemak di dalam fail [docs/credentials.md](docs/credentials.md). Berikut adalah senarai pengguna lalai yang boleh digunakan:

| Peranan / Akses | Nama Pengguna / E-mel     | Kata Laluan | Keterangan Peranan                                                                           |
| :-------------- | :------------------------ | :---------- | :------------------------------------------------------------------------------------------- |
| **Super Admin** | superadmin@sistemorder.com | password    | Penguasa penuh sistem. Termasuk pentadbiran pengguna, konfigurasi tetapan utama, dan jualan. |
| **Admin**       | admin@sistemorder.com      | password    | Kawalan utama ke atas menu, jualan (laporan bulanan/harian), senarai beli barang, dan dapur. |
| **Staff**       | staff@sistemorder.com      | password    | Pekerja dapur atau operator "Walk-In". Hanya ada laluan ke monitor dapur dan muka Buat Order. |
| **Buyer**       | ros@gmail.com              | password    | Individu pembeli bahan stok dapur (Pergi Pasar).                                             |
| **Customer 1**  | siti@gmail.com             | password    | Akaun pembeli (pelanggan awam). Boleh lakukan pesanan, bayar, dan menjejak status.           |
| **Customer 2**  | ali@gmail.com              | password    | Sama seperti di atas.                                                                        |

> **Nota:** Semua akaun menggunakan kata laluan **`password`**. Sila tukar kata laluan untuk akaun Admin dalam persekitaran pengeluaran.

## Pangkalan Data

Anda boleh merujuk kepada fail `database.sql` untuk melihat struktur pangkalan data (schema) yang digunakan di dalam sistem ini.
