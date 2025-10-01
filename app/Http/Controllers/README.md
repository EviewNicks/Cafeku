# Controllers Documentation

Dokumentasi function-function controller yang tersedia di proyek Cafeku.

## MenuController

**File**: `MenuController.php`

### Functions

#### `index(Request $request)`
**Deskripsi**: Mengambil semua produk menu dan menampilkannya. Support dual response (HTML view untuk browser, JSON untuk API client).

**Parameters**:
- `$request` (Request) - HTTP request object

**Return**:
- `View` - Blade view `menu.index` dengan data products (untuk browser)
- `JsonResponse` - JSON response dengan format `{success, data}` (untuk API client)

**Usage**:
```php
// Web browser request
GET /menu
Response: HTML view

// API request dengan Accept header
GET /menu
Header: Accept: application/json
Response: {"success": true, "data": [...]}
```

**Routes**:
- `GET /menu` → `MenuController@index` (route name: `menu.index`)

**Modified**: 2025-10-01 - Added JSON response support

---

#### `dashboard()`
**Deskripsi**: Menampilkan dashboard menu untuk admin.

**Return**:
- `View` - Blade view `menu.dashboard`

**Routes**:
- `GET /menu/dashboard` → `MenuController@dashboard` (route name: `menu.dashboard`)

---

#### `goToPembayaran(Request $request)`
**Deskripsi**: Memproses keranjang belanja dan redirect ke halaman pembayaran.

**Parameters**:
- `$request` (Request) - HTTP request dengan `cart_items` dan `cart_total`

**Return**:
- `View` - Blade view `pembayaran.index` dengan data keranjang
- `RedirectResponse` - Redirect ke menu.index jika keranjang kosong

**Routes**:
- `POST /menu/pembayaran` → `MenuController@goToPembayaran` (route name: `menu.pembayaran`)

---

## ProductController

**File**: `ProductController.php`

### Functions

#### `index()`
**Deskripsi**: Mengambil semua produk dengan pagination untuk halaman admin.

**Return**:
- `View` - Blade view `products.index` dengan paginated products

**Routes**:
- `GET /products` → `ProductController@index` (route name: `products.index`)

---

#### `create()`
**Deskripsi**: Menampilkan form tambah produk baru.

**Return**:
- `View` - Blade view `products.create`

**Routes**:
- `GET /products/create` → `ProductController@create` (route name: `products.create`)

---

#### `store(Request $request)`
**Deskripsi**: Menyimpan produk baru ke database dengan upload image.

**Parameters**:
- `$request` (Request) - HTTP request dengan data produk

**Validation**:
- `image`: required, image, mimes:jpeg,jpg,png, max:2048
- `title`: required, min:5
- `description`: required, min:10
- `price`: required, numeric
- `stock`: required, numeric

**Return**:
- `RedirectResponse` - Redirect ke products.index dengan success message

**Routes**:
- `POST /products` → `ProductController@store` (route name: `products.store`)

---

#### `show(string $id, Request $request)`
**Deskripsi**: Mengambil detail produk berdasarkan ID. Support dual response (HTML view untuk browser, JSON untuk API client).

**Parameters**:
- `$id` (string) - ID produk
- `$request` (Request) - HTTP request object

**Return**:
- `View` - Blade view `products.show` dengan data product (untuk browser)
- `JsonResponse` - JSON response dengan format `{success, data}` (untuk API client)

**Usage**:
```php
// Web browser request
GET /products/1
Response: HTML view

// API request dengan Accept header
GET /products/1
Header: Accept: application/json
Response: {"success": true, "data": {...}}
```

**Routes**:
- `GET /products/{product}` → `ProductController@show` (route name: `products.show`)

**Modified**: 2025-10-01 - Added JSON response support

---

#### `edit(string $id)`
**Deskripsi**: Menampilkan form edit produk.

**Parameters**:
- `$id` (string) - ID produk

**Return**:
- `View` - Blade view `products.edit` dengan data product

**Routes**:
- `GET /products/{product}/edit` → `ProductController@edit` (route name: `products.edit`)

---

#### `update(Request $request, $id)`
**Deskripsi**: Memperbarui data produk di database, dengan optional upload image baru.

**Parameters**:
- `$request` (Request) - HTTP request dengan data produk
- `$id` (mixed) - ID produk

**Validation**:
- `image`: optional, image, mimes:jpeg,jpg,png, max:2048
- `title`: required, min:5
- `description`: required, min:10
- `price`: required, numeric
- `stock`: required, numeric

**Return**:
- `RedirectResponse` - Redirect ke products.index dengan success message

**Routes**:
- `PUT /products/{product}` → `ProductController@update` (route name: `products.update`)

---

#### `destroy($id)`
**Deskripsi**: Menghapus produk dari database beserta file imagenya.

**Parameters**:
- `$id` (mixed) - ID produk

**Return**:
- `RedirectResponse` - Redirect ke products.index dengan success message

**Routes**:
- `DELETE /products/{product}` → `ProductController@destroy` (route name: `products.destroy`)

---

## API Support Functions

### Functions yang Support JSON Response

Berikut adalah function yang telah dimodifikasi untuk support JSON response (API-ready):

| Controller | Function | Endpoint | JSON Support |
|------------|----------|----------|--------------|
| MenuController | `index()` | GET /menu | Yes |
| ProductController | `show()` | GET /products/{id} | Yes |

**Cara menggunakan JSON response**:
```http
GET /menu
Accept: application/json
```

Atau via JavaScript:
```javascript
fetch('/menu', {
  headers: {
    'Accept': 'application/json'
  }
})
```

**Response Format**:
```json
{
  "success": true,
  "data": { ... }
}
```

---

## Testing

Untuk testing API endpoints, lihat dokumentasi lengkap di:
**[docs/api-docs/README.md](../../docs/api-docs/README.md)**

---

**Last Updated**: 2025-10-01
**Modified Functions**: MenuController@index, ProductController@show
