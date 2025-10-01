# Cafeku Public API - Panduan Penggunaan

Dokumentasi dan testing collection untuk Cafeku Public API.

## Daftar File

| File | Deskripsi |
|------|-----------|
| `cafeku-public-api.json` | Postman collection dengan 2 test cases |
| `cafeku-api-documentation.md` | Dokumentasi lengkap API dengan contoh penggunaan |
| `README.md` | File ini - panduan quick start |

## Quick Start

### 1. Menjalankan Laravel Server

Pastikan server Laravel berjalan di port 8000:

```powershell
cd D:\2-Project\Cafeku
php artisan serve
```

Server akan berjalan di: `http://localhost:8000`

### 2. Import Postman Collection

#### Via Postman Desktop App:
1. Buka Postman
2. Klik **Import** (pojok kiri atas)
3. Klik **Upload Files**
4. Pilih file `cafeku-public-api.json`
5. Klik **Import**

#### Via Postman Web:
1. Buka https://web.postman.co/
2. Klik **Import** di sidebar
3. Drag & drop file `cafeku-public-api.json`
4. Collection akan muncul di workspace

### 3. Testing API

#### Test Manual dengan Postman:
1. Expand collection **Cafeku Public API**
2. Pilih request **Get Menu (All Products)**
3. Klik **Send**
4. Lihat response JSON di tab **Body**
5. Cek automated test results di tab **Test Results**

#### Test dengan PowerShell (tanpa Postman):
```powershell
# Test GET /menu
Invoke-WebRequest -Uri "http://localhost:8000/menu" -Headers @{"Accept"="application/json"} | Select-Object -Expand Content | ConvertFrom-Json

# Test GET /products/1
Invoke-WebRequest -Uri "http://localhost:8000/products/1" -Headers @{"Accept"="application/json"} | Select-Object -Expand Content | ConvertFrom-Json
```

### 4. Customize Variables

Collection menggunakan environment variables yang bisa diubah:

**Cara ubah di Postman:**
1. Buka collection **Cafeku Public API**
2. Klik tab **Variables**
3. Edit nilai:
   - `base_url`: URL server (default: `http://localhost:8000`)
   - `product_id`: ID produk untuk testing (default: `1`)
4. Klik **Save**

## API Endpoints

### GET /menu
Mengambil daftar semua produk menu kafe.

**Request:**
```http
GET /menu
Accept: application/json
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Espresso",
      "price": 25000,
      "stock": 100
    }
  ]
}
```

### GET /products/{id}
Mengambil detail produk spesifik.

**Request:**
```http
GET /products/1
Accept: application/json
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Espresso",
    "description": "Strong Italian coffee",
    "price": 25000,
    "stock": 100
  }
}
```

## Automated Tests

Setiap request di Postman collection dilengkapi dengan automated tests:

**Get Menu Tests:**
- Status code is 200
- Response has success and data properties
- Data is an array
- Product has required fields

**Get Product Detail Tests:**
- Status code is 200
- Response has success and data properties
- Product has required fields
- Product fields have correct types

## Troubleshooting

### Server Tidak Berjalan
```powershell
# Error: Connection refused
# Solution: Pastikan Laravel server running
php artisan serve
```

### Response 404 Not Found (Product Detail)
```
# Error: No query results for model [App\Models\Product] {id}
# Solution: Gunakan ID produk yang valid dari database
```

Cek ID produk yang tersedia:
```powershell
php artisan tinker
>>> App\Models\Product::pluck('id', 'title')
```

### Response HTML Instead of JSON
```
# Problem: Dapat HTML response bukan JSON
# Solution: Pastikan header Accept: application/json
```

Contoh request yang benar:
```javascript
fetch('/menu', {
  headers: {
    'Accept': 'application/json'
  }
})
```

## Dokumentasi Lengkap

Untuk dokumentasi detail dengan semua contoh penggunaan, lihat:
**[cafeku-api-documentation.md](./cafeku-api-documentation.md)**

Dokumentasi mencakup:
- Spesifikasi lengkap setiap endpoint
- Response structure detail
- Contoh kode JavaScript, Python, cURL, PowerShell
- Error handling
- Best practices

## Feedback & Support

Jika menemukan bug atau memiliki pertanyaan:
1. Cek dokumentasi lengkap terlebih dahulu
2. Validasi bahwa server Laravel berjalan
3. Pastikan database memiliki sample data

---

**Version**: 1.0.0
**Last Updated**: 2025-10-01
**Project**: Cafeku - Sistem Manajemen Kafe
