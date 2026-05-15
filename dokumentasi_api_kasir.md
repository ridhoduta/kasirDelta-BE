# Dokumentasi API - Role Kasir
Dokumentasi ini berisi daftar endpoint API yang dapat diakses oleh user dengan role **Kasir** pada aplikasi ABG Konveksi.

## Informasi Umum
- **Base URL:** `http://your-domain.com/api`
- **Authentication:** Menggunakan Laravel Sanctum (Bearer Token).
- **Format Request:** JSON / Multi-part Form Data (untuk upload gambar).
- **Format Response:** JSON.

---

## 1. Authentication

### Login
Digunakan untuk mendapatkan token akses.
- **Endpoint:** `POST /auth/login`
- **Request Body:**
  ```json
  {
    "name": "username_atau_email",
    "password": "password123",
    "device_name": "android_phone"
  }
  ```
- **Response (200 OK):**
  ```text
  "1|random_token_string..."
  ```

### Logout
Digunakan untuk menghapus token akses saat ini.
- **Endpoint:** `GET /auth/logout`
- **Headers:** `Authorization: Bearer {token}`
- **Response (200 OK):**
  ```json
  ["logout berhasil"]
  ```

### Get User Info
Mendapatkan informasi user yang sedang login.
- **Endpoint:** `GET /auth/user`
- **Headers:** `Authorization: Bearer {token}`
- **Response (200 OK):**
  ```json
  {
    "id": 1,
    "name": "Kasir Satu",
    "email": "kasir@mail.com",
    "role": "kasir",
    ...
  }
  ```

---

## 2. Manajemen Barang

### List Semua Barang
Mendapatkan daftar semua jenis barang.
- **Endpoint:** `GET /barang`
- **Headers:** `Authorization: Bearer {token}`
- **Response (200 OK):**
  ```json
  [
    {
      "barangid": 1,
      "namabarang": "Kaos Polos",
      "created_at": "...",
      "updated_at": "..."
    }
  ]
  ```

### Update Nama Barang
- **Endpoint:** `PUT /barang/{id}`
- **Headers:** `Authorization: Bearer {token}`
- **Request Body:**
  ```json
  {
    "namabarang": "Kaos Polos Premium"
  }
  ```
- **Response (200 OK):**
  ```json
  {
    "message": "Barang berhasil diperbarui.",
    "data": { ... }
  }
  ```

### Hapus Barang
Menghapus barang beserta relasi ukuran-harganya.
- **Endpoint:** `DELETE /barang/{id}`
- **Headers:** `Authorization: Bearer {token}`
- **Response (200 OK):**
  ```json
  {
    "message": "Barang berhasil dihapus."
  }
  ```

---

## 3. Manajemen Ukuran

### List Semua Ukuran
- **Endpoint:** `GET /ukuran`
- **Headers:** `Authorization: Bearer {token}`
- **Response (200 OK):**
  ```json
  [
    { "ukuranid": 1, "ukuran": "S" },
    { "ukuranid": 2, "ukuran": "M" }
  ]
  ```

### Tambah Ukuran Baru
- **Endpoint:** `POST /ukuran`
- **Headers:** `Authorization: Bearer {token}`
- **Request Body:**
  ```json
  {
    "ukuran": "XXL"
  }
  ```
- **Response (201 Created):**
  ```json
  {
    "message": "Ukuran berhasil ditambahkan.",
    "data": { "ukuran": "XXL" }
  }
  ```

### Update Ukuran
- **Endpoint:** `PUT /ukuran/{id}`
- **Request Body:**
  ```json
  { "ukuran": "XL" }
  ```

---

## 4. Manajemen Barang & Ukuran (Harga)

### List Barang dengan Ukuran & Harga
- **Endpoint:** `GET /barang-ukuran`
- **Headers:** `Authorization: Bearer {token}`
- **Response (200 OK):**
  ```json
  [
    {
      "barangukuranid": 1,
      "barangid": 1,
      "ukuranid": 1,
      "harga": 50000,
      "gambar": "path/to/img.jpg",
      "barang": { "namabarang": "Kaos" },
      "ukuran": { "ukuran": "S" }
    }
  ]
  ```

### Simpan Barang & Ukuran (Bulk)
Digunakan untuk menambah barang baru atau menambah variasi ukuran pada barang yang sudah ada.
- **Endpoint:** `POST /barang-ukuran`
- **Headers:** `Authorization: Bearer {token}`
- **Request Body (Multipart Form-Data):**
  - `namabarang`: string
  - `barangukuran`: string (JSON stringified array)
    ```json
    [
      { "ukuranid": 1, "harga": 50000 },
      { "ukuranid": 2, "harga": 55000 }
    ]
    ```
  - `gambar`: file (image, optional)
- **Response (201 Created):**
  ```json
  {
    "message": "Data berhasil disimpan.",
    "data": [...]
  }
  ```

### Detail Barang Ukuran (Harga)
- **Endpoint:** `GET /barang-ukuran/{id}`
- **Headers:** `Authorization: Bearer {token}`
- **Response (200 OK):** Data objek barang-ukuran lengkap dengan relasi barang dan ukuran.

### Update Harga Barang per Ukuran
- **Endpoint:** `PUT /barang-ukuran/{id}`
- **Request Body:**
  ```json
  {
    "namabarang": "Nama Baru",
    "daftarHarga": 60000
  }
  ```
- **Response (200 OK):**
  ```json
  {
    "message": "Data berhasil diperbarui.",
    "data": { ... }
  }
  ```

### Hapus Barang Ukuran
- **Endpoint:** `DELETE /barang-ukuran/{id}`
- **Headers:** `Authorization: Bearer {token}`
- **Response (200 OK):**
  ```json
  { "message": "Data berhasil dihapus." }
  ```

### Get Ukuran Berdasarkan Barang ID
Mencari daftar ukuran dan harga yang tersedia untuk satu barang tertentu.
- **Endpoint:** `GET /barang/{id}/ukuran`
- **Response (200 OK):**
  ```json
  [
    {
      "barangukuranid": 1,
      "harga": 50000,
      "ukuranid": 1,
      "ukuran": "S"
    }
  ]
  ```

---

## 5. Manajemen Pesanan (Transaksi)

### List Riwayat Pesanan
- **Endpoint:** `GET /pesanan`
- **Headers:** `Authorization: Bearer {token}`
- **Response (200 OK):**
  ```json
  [
    {
      "pesananid": 1,
      "tanggal": "2024-04-23",
      "totalharga": 150000,
      "pembayaran_status": "pending",
      "detail_pesanan": [...]
    }
  ]
  ```

### Buat Pesanan Baru
- **Endpoint:** `POST /pesanan`
- **Headers:** `Authorization: Bearer {token}`
- **Request Body:**
  ```json
  {
    "totalharga": 150000,
    "detail": [
      {
        "barangid": 1,
        "ukuran": "L",
        "namapesanan": "Budi Santoso",
        "jumlah": 2,
        "hargatotal": 100000,
        "alamat": "Jl. Merdeka No. 10"
      },
      {
        "barangid": 2,
        "ukuran": "M",
        "namapesanan": "Budi Santoso",
        "jumlah": 1,
        "hargatotal": 50000,
        "alamat": "Jl. Merdeka No. 10"
      }
    ]
  }
  ```
- **Response (201 Created):**
  ```json
  {
    "pesananid": 10,
    "tanggal": "...",
    "totalharga": 150000,
    "detail_pesanan": [...]
  }
  ```

---

## 6. Pembayaran (Midtrans)

### Buat Transaksi Pembayaran
Mendapatkan Snap Token untuk integrasi popup Midtrans.
- **Endpoint:** `POST /midtrans/transaction`
- **Headers:** `Authorization: Bearer {token}`
- **Request Body:**
  ```json
  {
    "pesanan_id": 10
  }
  ```
- **Response (200 OK):**
  ```json
  {
    "status": "success",
    "snap_token": "midtrans_snap_token_here"
  }
  ```

---

## Catatan Error Umum
- **401 Unauthorized:** Token tidak valid atau tidak disertakan di header.
- **403 Forbidden:** User tidak memiliki role 'kasir'.
- **422 Unprocessable Entity:** Validasi gagal (input tidak lengkap atau format salah).
- **404 Not Found:** Resource (ID) tidak ditemukan.
