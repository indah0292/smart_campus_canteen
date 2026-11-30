# 🍽️ Smart Campus Canteen

Web app pemesanan makanan kantin kampus berbasis web yang bikin mahasiswa bisa pesan makan tanpa perlu antre panjang, sekaligus bantu pemilik tenant kantin dan pengelola memantau operasional secara real-time.

## ✨ Fitur Utama

### 👨‍🎓 Mahasiswa
- Jelajahi daftar tenant kantin yang sedang buka lengkap dengan informasi menu
- Tambah menu ke keranjang, pilih metode pembayaran (QRIS / Tunai), dan langsung checkout
- Pantau nomor antrean serta status pesanan secara real-time (`Baru` → `Dimasak` → `Siap` → `Selesai`)
- Cek riwayat transaksi dan total pengeluaran

### 🏪 Pemilik Kantin (Tenant)
- Terima pesanan masuk secara otomatis dan perbarui progres pembuatan makanan
- Kelola daftar menu (tambah menu baru, atur harga, dan hapus menu)
- Ringkasan laporan penjualan harian

### 🛡️ Administrator
- Pantau statistik keseluruhan (total pesanan, perputaran dana, jumlah tenant, dan pengguna aktif)
- Monitoring seluruh transaksi lintas kantin
- Manajemen data pengguna berdasarkan role

## 🛠️ Tech Stack
- **Frontend:** HTML5, Tailwind CSS, JavaScript (Fetch API)
- **Backend:** PHP Native (PDO)
- **Database:** MySQL

## 📁 Struktur Folder
```text
smart_campus_canteen/
├── backend/              # Logika API PHP & koneksi database
├── index.html            # Halaman autentikasi (Login)
├── mahasiswa_*.html      # Antarmuka pengguna Mahasiswa
├── kantin_*.html         # Antarmuka operasional Tenant Kantin
├── admin_*.html          # Antarmuka panel Administrator
└── smart_canteen.sql     # Struktur dan data awal database MySQL
