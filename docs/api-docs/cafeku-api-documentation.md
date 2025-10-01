# Cafeku Public API Documentation

## Ringkasan

Dokumentasi lengkap untuk **Cafeku Public API** - endpoint publik untuk mengakses data menu dan produk kafe tanpa autentikasi. API ini dirancang untuk integrasi aplikasi mobile, website terpisah, atau sistem lain yang membutuhkan data menu kafe.

**Base URL**: `http://localhost:8000` (development)
**Version**: 1.0.0
**Content-Type**: `application/json`

## Autentikasi

**Tidak diperlukan autentikasi** - semua endpoint publik dapat diakses langsung tanpa header authorization.

## API Endpoints

### 1. Get Menu (All Products)

**GET** `/menu`

Mengambil daftar semua produk menu yang tersedia di kafe.

#### Request Headers

| Header | Value | Required | Description |
|--------|-------|----------|-------------|
| `Accept` | `application/json` | Yes | Untuk mendapatkan response dalam format JSON |

#### Example Request

```http
GET /menu HTTP/1.1
Host: localhost:8000
Accept: application/json
```

#### Example Response (Success)

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "image": "espresso.jpg",
            "title": "Espresso",
            "description": "Strong Italian coffee",
            "price": 25000,
            "stock": 100,
            "created_at": "2025-01-15T10:30:00.000000Z",
            "updated_at": "2025-01-15T10:30:00.000000Z"
        },
        {
            "id": 2,
            "image": "cappuccino.jpg",
            "title": "Cappuccino",
            "description": "Espresso with steamed milk foam",
            "price": 30000,
            "stock": 80,
            "created_at": "2025-01-15T10:35:00.000000Z",
            "updated_at": "2025-01-15T10:35:00.000000Z"
        }
    ]
}
```

#### Response Fields

| Field | Type | Description |
|-------|------|-------------|
| `success` | boolean | Status keberhasilan request |
| `data` | array | Array berisi semua produk menu |
| `data[].id` | integer | ID unik produk |
| `data[].image` | string | Nama file gambar produk |
| `data[].title` | string | Nama produk |
| `data[].description` | string | Deskripsi produk |
| `data[].price` | integer | Harga produk dalam Rupiah |
| `data[].stock` | integer | Jumlah stok tersedia |
| `data[].created_at` | string (ISO 8601) | Timestamp pembuatan |
| `data[].updated_at` | string (ISO 8601) | Timestamp update terakhir |

#### Response Status Codes

- `200 OK` - Request berhasil
- `500 Internal Server Error` - Server error

---

### 2. Get Product Detail

**GET** `/products/{id}`

Mengambil detail lengkap satu produk berdasarkan ID.

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID unik produk |

#### Request Headers

| Header | Value | Required | Description |
|--------|-------|----------|-------------|
| `Accept` | `application/json` | Yes | Untuk mendapatkan response dalam format JSON |

#### Example Request

```http
GET /products/1 HTTP/1.1
Host: localhost:8000
Accept: application/json
```

#### Example Response (Success)

```json
{
    "success": true,
    "data": {
        "id": 1,
        "image": "espresso.jpg",
        "title": "Espresso",
        "description": "Strong Italian coffee made with high-quality beans",
        "price": 25000,
        "stock": 100,
        "created_at": "2025-01-15T10:30:00.000000Z",
        "updated_at": "2025-01-15T10:30:00.000000Z"
    }
}
```

#### Response Fields

| Field | Type | Description |
|-------|------|-------------|
| `success` | boolean | Status keberhasilan request |
| `data` | object | Object berisi detail produk |
| `data.id` | integer | ID unik produk |
| `data.image` | string | Nama file gambar produk |
| `data.title` | string | Nama produk |
| `data.description` | string | Deskripsi lengkap produk |
| `data.price` | integer | Harga produk dalam Rupiah |
| `data.stock` | integer | Jumlah stok tersedia |
| `data.created_at` | string (ISO 8601) | Timestamp pembuatan |
| `data.updated_at` | string (ISO 8601) | Timestamp update terakhir |

#### Response Status Codes

- `200 OK` - Product ditemukan
- `404 Not Found` - Product tidak ditemukan
- `500 Internal Server Error` - Server error

#### Example Response (Not Found)

```json
{
    "message": "No query results for model [App\\Models\\Product] 999"
}
```

---

## Contoh Penggunaan

### JavaScript (Fetch API)

```javascript
// Get all menu products
const getMenu = async () => {
    try {
        const response = await fetch('http://localhost:8000/menu', {
            headers: {
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        console.log(data.data); // Array of products
    } catch (error) {
        console.error('Error fetching menu:', error);
    }
};

// Get product detail
const getProductDetail = async (productId) => {
    try {
        const response = await fetch(`http://localhost:8000/products/${productId}`, {
            headers: {
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        console.log(data.data); // Single product object
    } catch (error) {
        console.error('Error fetching product:', error);
    }
};

// Usage
getMenu();
getProductDetail(1);
```

### cURL Examples

```bash
# Get all menu products
curl -X GET "http://localhost:8000/menu" \
  -H "Accept: application/json"

# Get product detail
curl -X GET "http://localhost:8000/products/1" \
  -H "Accept: application/json"
```

### PowerShell Examples

```powershell
# Get all menu products
Invoke-WebRequest -Uri "http://localhost:8000/menu" -Headers @{"Accept"="application/json"} | Select-Object -Expand Content | ConvertFrom-Json

# Get product detail
Invoke-WebRequest -Uri "http://localhost:8000/products/1" -Headers @{"Accept"="application/json"} | Select-Object -Expand Content | ConvertFrom-Json
```

### Python (Requests)

```python
import requests

# Get all menu products
response = requests.get(
    'http://localhost:8000/menu',
    headers={'Accept': 'application/json'}
)
menu_data = response.json()
print(menu_data['data'])

# Get product detail
response = requests.get(
    'http://localhost:8000/products/1',
    headers={'Accept': 'application/json'}
)
product_data = response.json()
print(product_data['data'])
```

---

## Testing dengan Postman

### Import Collection

1. Download file `cafeku-public-api.json` dari folder `docs/api-docs/`
2. Buka Postman
3. Klik **Import** → **Upload Files**
4. Pilih file `cafeku-public-api.json`
5. Collection akan muncul di sidebar Postman

### Set Environment Variables

Collection sudah dilengkapi dengan environment variables:
- `base_url`: URL server (default: `http://localhost:8000`)
- `product_id`: ID produk untuk testing (default: `1`)

Anda dapat mengubah nilai ini di:
**Postman → Collections → Cafeku Public API → Variables**

### Run Tests

1. Pastikan Laravel development server berjalan:
   ```powershell
   php artisan serve
   ```

2. Pilih request di Postman (Get Menu atau Get Product Detail)
3. Klik **Send**
4. Lihat response di tab **Body**
5. Automated tests akan berjalan di tab **Test Results**

### Automated Tests Included

Setiap request memiliki automated tests untuk:
- Status code validation (200 OK)
- Response structure validation (success, data properties)
- Required fields validation
- Data type validation

---

## Catatan Penting

### Backward Compatibility

API ini **backward compatible** dengan web application existing. Endpoint yang sama akan:
- Return **JSON** jika request memiliki header `Accept: application/json`
- Return **HTML view** jika diakses dari browser biasa

Contoh:
```bash
# Request dari browser (tanpa Accept header) → Return HTML
http://localhost:8000/menu

# Request dari API client (dengan Accept header) → Return JSON
curl -H "Accept: application/json" http://localhost:8000/menu
```

### Image URL

Field `image` berisi nama file saja (contoh: `espresso.jpg`). Untuk mendapatkan full URL:

```
http://localhost:8000/storage/products/{image_filename}
```

Pastikan symbolic link storage sudah dibuat:
```powershell
php artisan storage:link
```

### Database Seeding

Jika database kosong, jalankan seeder untuk membuat sample data:
```powershell
php artisan db:seed
```

---

## Changelog

### Version 1.0.0 (2025-10-01)
- Initial release
- Endpoint GET /menu untuk daftar produk
- Endpoint GET /products/{id} untuk detail produk
- Postman collection dengan automated tests
- Dokumentasi lengkap dengan contoh penggunaan

---

**Last Updated**: 2025-10-01
**API Version**: 1.0.0
**Project**: Cafeku - Sistem Manajemen Kafe
