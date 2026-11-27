# Spesifikasi Desain & Arsitektur Website Apotek Modern

## 1. Ringkasan Eksekutif & Tujuan
Dokumen ini merinci spesifikasi desain UI/UX dan arsitektur fungsional untuk platform digital **Apotek Modern**. Website ini dirancang sebagai jembatan layanan kesehatan yang terpercaya, mudah diakses, dan responsif bagi masyarakat untuk membeli obat, mengunggah resep dokter, serta berkonsultasi langsung dengan apoteker.

### Tujuan Utama:
* **Kepercayaan & Kredibilitas:** Menampilkan identitas apotek yang profesional, legal (berizin resmi), dan aman.
* **Kemudahan Pencarian:** Memungkinkan pengguna menemukan obat berdasarkan nama, gejala, atau kategori dalam hitungan detik.
* **Kepatuhan Regulasi:** Memisahkan secara jelas alur pembelian obat bebas (OTC) dengan obat keras yang wajib menggunakan resep dokter.
* **Aksesibilitas Tinggi:** Desain ramah pengguna untuk semua kalangan usia (termasuk lansia) dengan kontras tinggi dan ukuran teks yang jelas.

---

## 2. Target Pengguna (User Personas)
1. **Pasien Rutin / Keluarga (Usia 25–45 tahun):** Membutuhkan pembelian obat dan vitamin bulanan dengan cepat, fitur *repeat order*, serta layanan antar instan.
2. **Pencari Pertolongan Pertama (Semua Usia):** Mengalami gejala mendadak (demam, flu, maag) dan mencari obat berdasarkan keluhan atau butuh konsultasi cepat dengan apoteker.
3. **Pasien dengan Resep Dokter:** Baru selesai berobat dan ingin menebus resep tanpa harus mengantre lama di apotek fisik.

---

## 3. Sistem Desain (Design System)

### 3.1 Palet Warna (Color Palette)
Menggunakan kombinasi warna yang menenangkan, bersih, dan identik dengan dunia medis modern.

| Peran Warna | Nama Warna | Kode Hex | Penggunaan |
| :--- | :--- | :--- | :--- |
| **Primary** | Emerald Health | `#0D9488` | Tombol utama (CTA), header aktif, ikon sorotan |
| **Primary Dark** | Deep Teal | `#0F766E` | Hover state tombol utama, footer |
| **Secondary** | Soft Mint | `#CCFBF1` | Latar belakang badge promo, highlight fitur |
| **Accent** | Warm Coral | `#F97316` | Notifikasi keranjang, badge diskon, peringatan ringan |
| **Background** | Pure Alabaster | `#F8FAFC` | Latar belakang utama halaman |
| **Surface** | Crisp White | `#FFFFFF` | Kartu produk, modal, bar navigasi |
| **Text Primary** | Slate Dark | `#0F172A` | Judul utama, harga produk, teks penting |
| **Text Secondary** | Slate Muted | `#475569` | Deskripsi produk, sub-judul, metadata |
| **Semantic Danger**| Medical Red | `#DC2626` | Penanda **Obat Keras (Wajib Resep)**, pesan error |

### 3.2 Tipografi (Typography)
* **Font Utama (Headings):** `Plus Jakarta Sans` — Modern, geometris, dan memberikan kesan ramah namun profesional.
* **Font Sekunder (Body & UI):** `Inter` — Tingkat keterbacaan (*readability*) sangat tinggi untuk informasi dosis, komposisi, dan artikel kesehatan.

**Skala Tipografi:**
* `H1 (Hero Title)`: 36px / 44px (Bold)
* `H2 (Section Title)`: 28px / 36px (SemiBold)
* `H3 (Card Title)`: 18px / 24px (SemiBold)
* `Body Regular`: 16px / 24px (Regular)
* `Caption / Label Dosis`: 12px / 16px (Medium)

### 3.3 Ikonografi & Gaya Visual
* **Ikon:** Menggunakan pustaka ikon bergaya *outline* dengan ketebalan konsisten (`2px`), seperti **Lucide Icons** atau **Heroicons**.
* **Border Radius:** Sudut membulat lembut (`12px` untuk kartu produk, `8px` untuk tombol dan input field) agar antarmuka terasa ramah dan tidak kaku.
* **Shadow:** Bayangan halus (`0 4px 6px -1px rgb(0 0 0 / 0.05)`) untuk memisahkan kartu produk dari latar belakang.

---

## 4. Arsitektur Informasi & Struktur Halaman

```text
Homepage
├── Header & Navigasi (Search Bar, Kategori, Unggah Resep, Keranjang, Akun)
├── Hero Banner (CTA Utama: Cari Obat & Tebus Resep)
├── Akses Cepat Layanan (Tanya Apoteker, Cek Gejala, Upload Resep, Promo)
├── Kategori Populer (Obat Flu & Batuk, Vitamin, Ibu & Anak, P3K, Alat Kesehatan)
├── Produk Terlaris & Rekomendasi
├── Keunggulan Apotek (100% Asli, Pengiriman Cepat, Apoteker Berlisensi)
├── Artikel Edukasi Kesehatan
└── Footer (Informasi Izin Apotek/SIA, SIPA Apoteker, Kontak Darurat, Lokasi)
```

---

## 5. Spesifikasi Komponen & Fitur Utama

### 5.1 Smart Search Bar (Pencarian Pintar)
* **Posisi:** Selalu terlihat (*sticky*) di bagian atas halaman.
* **Fitur:** *Auto-complete* real-time yang menampilkan saran nama obat, kandungan zat aktif (generik), serta kategori gejala.

### 5.2 Kartu Produk Obat (Product Card)
Setiap kartu produk wajib menampilkan elemen berikut secara hierarkis:
1. **Foto Produk:** Latar belakang putih bersih.
2. **Label Golongan Obat (Badge):**
   * 🟢 **Obat Bebas** (Lingkaran Hijau)
   * 🔵 **Obat Bebas Terbatas** (Lingkaran Biru)
   * 🔴 **Obat Keras - Wajib Resep** (Lingkaran Merah dengan huruf K)
3. **Nama Obat & Kemasan:** Misal: *Paracetamol 500 mg (Strip @ 10 Tablet)*.
4. **Harga:** Ditampilkan jelas per satuan kemasan.
5. **Tombol Aksi:**
   * Jika Obat Bebas: Tombol `+ Keranjang`.
   * Jika Obat Keras: Tombol `Unggah Resep` (mengarahkan ke alur verifikasi resep).

### 5.3 Alur Unggah Resep Dokter (E-Prescription Flow)
1. Pengguna mengklik tombol **"Tebus Resep"**.
2. Pengguna mengunggah foto resep dokter (JPG/PNG/PDF) atau memilih dari galeri.
3. Pengguna mengisi catatan tambahan (opsional) dan alamat pengiriman.
4. Status berubah menjadi *"Menunggu Verifikasi Apoteker"* (estimasi 5–10 menit).
5. Apoteker mengonfirmasi ketersediaan dan total harga, lalu pengguna melanjutkan ke pembayaran.

### 5.4 Konsultasi Apoteker (Live Chat)
* Tombol mengambang (*Floating Action Button*) di sudut kanan bawah bertuliskan **"Tanya Apoteker"**.
* Menampilkan profil singkat apoteker yang sedang bertugas beserta nomor SIPA (Surat Izin Praktik Apoteker) untuk meningkatkan rasa aman pasien.

---

## 6. Prinsip Responsivitas & Aksesibilitas
* **Mobile-First Approach:** Mengingat mayoritas pengguna mengakses layanan kesehatan mendesak melalui ponsel, navigasi bawah (*bottom navigation bar*) diterapkan pada tampilan mobile untuk akses cepat ke *Beranda*, *Kategori*, *Resep*, dan *Keranjang*.
* **Kontras Tinggi (WCAG AA):** Memastikan seluruh teks memiliki rasio kontras minimal `4.5:1` terhadap latar belakangnya.
* **Informasi Obat Terstruktur:** Pada halaman detail produk, informasi penting seperti **Indikasi, Dosis, Efek Samping, dan Kontraindikasi** disusun dalam bentuk *accordion* (tab lipat) yang rapi agar tidak membanjiri layar pengguna.