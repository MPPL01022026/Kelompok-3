<div align="center">
<img src="https://raw.githubusercontent.com/MPPL01022026/Kelompok-3/main/SIKAP/public/images/banner-psc-coffee.svg" 
          alt="SIKAP — Sistem Kasir PSC Coffee" width="100%">
<h1 align="center">KELOMPOK 3</h1>
<p align="center">
SIKAP - Sistem Kasir PCS Coffe</p>
<p align="center">
(https://sikapp-production.up.railway.app/)</p>
    
<p align="center"> Pojok Smart Class Coffe * Universitas Samudra</p>
<p align="center"

<h1 align="left">Identitas Kelompok</h1>

| **Kelompok 3** | **Program Studi Informatika** |
|:---:|:---:|
| Rafi Ramadhan . 230504019    | Universitas Samudra |
| Adryan Maulana . 230504021   | Mata Kuliah: Manajemen Proyek Perangkat Lunak |
| Anisa Mahira · 230504013 | Dosen: Cut Alna Fadhila, S.Kom., M.Sc. |
| Nurul Husna · 230504022 | |

<h1 align="center">Tentang Sistem Kasir PSC☕</h1>
<p align="center"> SIKAP (Sistem Kasir PSC) adalah sistem informasi kasir dan administrasi
                  untuk POJOK SMART CLASS COFFEE, kafe di lingkungan Universitas Samudra. 
                  Sistem ini mencakup pencatatan pesanan, pembayaran, kas dan operasional,
                  pelaporan transaksi, serta visualisasi kondisi usaha berbasis digital twin. 
</p>
<p align="center"> Sistem ini dirancang untuk mengurangi ketergantungan terhadap proses pencatatan 
  manual menggunakan Excel serta membantu meningkatkan efisiensi proses operasional kasir.</p>

<p align="center"> Selain sistem kasir, project ini juga mencakup **Digital Twin PSC Coffee** 
  untuk memberikan representasi digital terhadap kondisi operasional.</p>

  <p align="center"> Terdapat 6 fitur utama pada sistem kasir PSC Coffee pada tabel di bawah ini :</p>
<table>
  <tr>
    <td width="50%">
      <h3>🔐 Login</h3>
      Halaman autentikasi untuk pengguna sebelum mengakses sistem.
    </td>
    <td width="50%">
      <h3>📊 Dashboard</h3>
      Halaman ringkasan informasi usaha, seperti penjualan, pengeluaran, dan pembayaran.
    </td>
  </tr>
  <tr>
    <td width="50%">
      <h3>💰 Kas & Operasional</h3>
      Bagian yang disiapkan untuk pengelolaan kas dan aktivitas operasional.
    </td>
    <td width="50%">
      <h3>🧾 Pesanan</h3>
      Bagian yang disiapkan untuk pengelolaan pesanan PSC Coffee.
    </td>
  </tr>
  <tr>
    <td width="50%">
      <h3>📑 Laporan</h3>
      Bagian yang ditujukan untuk informasi laporan penjualan dan operasional.
    </td>
    <td width="50%">
      <h3>🔄 Digital Twin</h3>
      Konsep visualisasi kondisi usaha berdasarkan data penjualan dan aktivitas operasional.
    </td>
  </tr>
</table>

<h1 align="center">Visualisasi Alur Sistem☕</h1>

```mermaid
%%{init: {'theme':'base','themeVariables':{'lineColor':'#b8b8b8','edgeLabelBackground':'#031a30','fontFamily':'Segoe UI, sans-serif','fontSize':'16px'}}}%%
flowchart TD
    A([Mulai]) --> B("Halaman Login")
    B --> C("Autentikasi berhasil?")
    C -- Tidak --> B
    C -- Ya --> D("Dashboard")
    D --> E("Kas & Operasional")
    D --> F("Pesanan")
    D --> G("Laporan")
    D --> H("Digital Twin")

    classDef halaman fill:#022849,stroke:#1b3a5c,color:#9ecbff,stroke-width:1.5px
    classDef mulai fill:#022849,stroke:#1b3a5c,color:#9ecbff
    classDef keputusan fill:#000e17,stroke:#1b3a5c,color:#9ecbff,stroke-dasharray:5 5

    class A mulai
    class B,D,E,F,G,H halaman
    class C keputusan

    linkStyle default stroke:#b8b8b8,stroke-width:1.5px
```

## 🛠️ Tools dan Teknologi

| Kategori | Tools | Deskripsi Singkat |
|---|---|---|
| Bahasa pemrograman | PHP 8.2+ | Bahasa sisi server untuk logika aplikasi |
| Framework | Laravel 12 | Kerangka kerja web berpola MVC |
| Basis data | SQLite | Basis data berbasis file (konfigurasi bawaan Laravel) |
| Antarmuka | Blade Template | Mesin template bawaan Laravel untuk halaman web |
| Styling | Tailwind CSS 4 | Kerangka CSS berbasis kelas utilitas |
| Build tool | Vite 7 | Pengemasan aset CSS dan JavaScript |
| Visualisasi data | Chart.js | Grafik pada halaman Dashboard |
| Visualisasi 3D | Three.js | Model 3D pada halaman Digital Twin |
| Pembuatan laporan | Laravel DomPDF | Ekspor laporan ke format PDF |
| HTTP client | Axios | Permintaan HTTP dari sisi klien |
| Pengujian | PHPUnit 11 | Pengujian otomatis |
| Standar kode | Laravel Pint | Perapian gaya penulisan kode PHP |
| Tipografi | Inter (Google Fonts) | Jenis huruf antarmuka |
| Version control | Git dan GitHub | Pengelolaan versi dan kolaborasi |

SIKAP PSC Coffee © 2026 · Kelompok 3 · Universitas Samudra
