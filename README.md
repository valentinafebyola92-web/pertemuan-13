# Lab Sheet Pertemuan 13: Prinsip SOLID dan Clean Code

- **Nama:** Valentina Febyola Kurniawaty
- **NIM:** 24.24.033026
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Tabel Analisis Pelanggaran SOLID & Code Smell

| No | Masalah / Code Smell | Prinsip Terkait | Perbaikan |
| :--- | :--- | :--- | :--- |
| 1 | `Kasir::bayar()` memakai percabangan `if/elseif` berdasarkan string `$jenis` sehingga setiap diskon baru memaksa ubah method | **OCP** (Open/Closed Principle) | Ekstrak strategi diskon ke interface `Diskon` dan class terpisah (`DiskonPelajar`, `DiskonMember`, `TanpaDiskon`) |
| 2 | `Kasir` bergantung langsung pada aturan diskon konkret alih-alih abstraksi | **DIP** (Dependency Inversion Principle) | Suntikkan `Diskon` lewat constructor/parameter `bayar(float $total, ?Diskon $diskon)` |
| 3 | Logika perhitungan diskon tercampur dengan proses pembayaran kasir | **SRP** (Single Responsibility Principle) | Pisahkan kalkulasi diskon ke folder `Discounts/` dan proses kasir ke `Services/Kasir.php` |
| 4 | Magic number `0.9` dan `5000` tersebar langsung di logika pembayaran | Clean Code / Maintainability | Pindahkan ke implementasi diskon masing-masing dan gunakan `max(0.0, ...)` agar tidak minus |
| 5 | Tidak ada representasi eksplisit untuk transaksi tanpa diskon (rawan `null` check berulang) | **LSP** / Null Object Pattern | Tambahkan `TanpaDiskon` yang mengimplementasikan `Diskon` |

## Catatan Dependency Injection pada Proyek Kelompok
Terapkan pola yang sama pada minimal 1 service proyek kelompok (misalnya `LaporanService` bergantung pada `ExportFormatterInterface`, atau `NotifikasiService` bergantung pada `PengirimPesanInterface`) agar implementasi bisa diganti tanpa mengubah service utama.
