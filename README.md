## Project Laravel Milik Raihan Faroos S.E
## Login & Akun Demo

Gunakan kredensial berikut untuk menguji aplikasi sesuai peran (*role*) masing-masing:

| Role | Email | Kata Sandi |
| :--- | :--- | :--- |
| Administrator | `admin@sekolah.test` | `admin123` |
| Kepala Sekolah | `kepsek@sekolah.test` | `demo1234` |
| Ketua Panitia PPDB | `ketua@sekolah.test` | `demo1234` |
| Panitia / Verifikator | `panitia@sekolah.test` | `demo1234` |
| Bendahara | `bendahara@sekolah.test` | `demo1234` |
| Operator Sekolah (TU) | `operator@sekolah.test` | `demo1234` |
| Humas & Konten | `humas@sekolah.test` | `demo1234` |
| Pustakawan | `pustakawan@sekolah.test` | `demo1234` |
| Calon Siswa (draft) | `pendaftar@sekolah.test` | `demo1234` |
| Calon Siswa (diterima) | `diterima@sekolah.test` | `demo1234` |




## Skenario Alur Kerja Contoh

Alur kerja utama proses pendaftaran dan penerimaan siswa baru (PPDB) berjalan melalui tahapan berikut:

| Langkah | Siapa | Aksi |
| :---: | :--- | :--- |
| **1** | Ketua PPDB | Atur gelombang, jalur, kuota, syarat dokumen |
| **2** | Calon siswa | Buat akun, isi formulir, unggah dokumen, kirim, bayar |
| **3** | Bendahara | Sahkan pembayaran |
| **4** | Panitia | Validasi dokumen dan verifikasi berkas |
| **5** | Ketua PPDB | Pratinjau & jalankan seleksi |
| **6** | Kepala/Ketua | Umumkan hasil |
| **7** | Calon siswa | Cek hasil, bayar daftar ulang |
| **8** | Operator/Ketua | Proses daftar ulang → siswa + NIS |
