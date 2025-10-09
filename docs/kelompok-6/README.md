# Kelompok 6 - House Cafe Reservasi API

## Overview

House Cafe Reservasi API adalah sistem reservasi meja kafe berbasis Supabase. API ini terintegrasi ke dalam Cafeku API Distribution Dashboard untuk pengelolaan reservasi secara terpusat.

## API Details

**Base URL**: `https://rsjauhzcwslcsoktbplq.supabase.co`
**Type**: Reservasi System
**Status**: ✅ Active
**Icon**: `bi-calendar-check` (calendar)
**Color**: `#8B5CF6` (purple)
**Website**: https://v0-house-cafe-website-project.vercel.app/

## Authentication

Supabase menggunakan **API Key** dan **Authorization** token untuk autentikasi.

### Headers Required

```http
apikey: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InJzamF1aHpjd3NsY3Nva3RicGxxIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTkzMjI3NzUsImV4cCI6MjA3NDg5ODc3NX0.EPNgXjJxtKRyPiWVXGm79aWBEV4rQiNolsR7n5sa_p8

Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InJzamF1aHpjd3NsY3Nva3RicGxxIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTkzMjI3NzUsImV4cCI6MjA3NDg5ODc3NX0.EPNgXjJxtKRyPiWVXGm79aWBEV4rQiNolsR7n5sa_p8
```

**Note**: Token sama digunakan untuk kedua header.

## Endpoints

### 1. Get All Reservasi

**Endpoint:**
```
GET /rest/v1/reservasi
```

**Headers:**
```http
apikey: {SUPABASE_API_KEY}
Authorization: Bearer {SUPABASE_API_KEY}
```

**Response 200 OK:**
```json
[
  {
    "id": 1,
    "nama": "muhammad",
    "email": "alfakiddrock7@gmail.com",
    "telepon": "+6285824364689",
    "tanggal": "2025-10-16",
    "jam": "12:05:00",
    "jumlah_orang": 3,
    "catatan": "Ice coffie",
    "created_at": "2025-10-01T14:06:15.699464"
  },
  {
    "id": 2,
    "nama": "Intan Nuraeni1",
    "email": "intan@example.com",
    "telepon": "081234567890",
    "tanggal": "2025-01-15",
    "jam": "19:00:00",
    "jumlah_orang": 4,
    "catatan": "Meja dekat jendela",
    "created_at": "2025-10-01T15:56:36.603457"
  }
]
```

**Note**: Supabase mengembalikan **array langsung**, bukan `{data: []}`.

---

### 2. Get Reservasi by ID

**Endpoint:**
```
GET /rest/v1/reservasi?id=eq.{id}
```

**Example:**
```
GET /rest/v1/reservasi?id=eq.2
```

**Response 200 OK:**
```json
[
  {
    "id": 2,
    "nama": "Intan Nuraeni1",
    "email": "intan@example.com",
    "telepon": "081234567890",
    "tanggal": "2025-01-15",
    "jam": "19:00:00",
    "jumlah_orang": 4,
    "catatan": "Meja dekat jendela",
    "created_at": "2025-10-01T15:56:36.603457"
  }
]
```

**Note**: Supabase mengembalikan **array dengan 1 item**, bukan single object.

---

### 3. Create Reservasi

**Endpoint:**
```
POST /rest/v1/reservasi
```

**Headers:**
```http
apikey: {SUPABASE_API_KEY}
Authorization: Bearer {SUPABASE_API_KEY}
Content-Type: application/json
Prefer: return=representation
```

**Request Body:**
```json
{
  "nama": "Tiara Andini",
  "email": "tiara@example.com",
  "telepon": "08123456789",
  "tanggal": "2025-10-15",
  "jam": "18:30:00",
  "jumlah_orang": 4,
  "catatan": "Ulang tahun"
}
```

**Response 201 Created:**
```json
[
  {
    "id": 10,
    "nama": "Tiara Andini",
    "email": "tiara@example.com",
    "telepon": "08123456789",
    "tanggal": "2025-10-15",
    "jam": "18:30:00",
    "jumlah_orang": 4,
    "catatan": "Ulang tahun",
    "created_at": "2025-10-09T10:15:30.123456"
  }
]
```

---

### 4. Update Reservasi

**Endpoint:**
```
PATCH /rest/v1/reservasi?id=eq.{id}
```

**Example:**
```
PATCH /rest/v1/reservasi?id=eq.9
```

**Headers:**
```http
apikey: {SUPABASE_API_KEY}
Authorization: Bearer {SUPABASE_API_KEY}
Content-Type: application/json
Prefer: return=representation
```

**Request Body:**
```json
{
  "nama": "intanggg"
}
```

**Response 200 OK:**
```json
[
  {
    "id": 9,
    "nama": "intanggg",
    "email": "intan@example.com",
    "telepon": "081234567890",
    "tanggal": "2025-01-20",
    "jam": "20:00:00",
    "jumlah_orang": 4,
    "catatan": "Meja dekat jendela",
    "created_at": "2025-10-02T00:07:15.234486"
  }
]
```

**Note**: Hanya field yang diubah perlu disertakan di request body.

---

### 5. Delete Reservasi

**Endpoint:**
```
DELETE /rest/v1/reservasi?id=eq.{id}
```

**Example:**
```
DELETE /rest/v1/reservasi?id=eq.2
```

**Headers:**
```http
apikey: {SUPABASE_API_KEY}
Authorization: Bearer {SUPABASE_API_KEY}
```

**Response 204 No Content:**
```
(Empty body)
```

---

## Integration Details

### Configuration

**File**: `config/api_kelompok.php`

```php
6 => [
    'name' => 'Kelompok 6 - House Cafe',
    'description' => 'House Cafe Reservasi API - Supabase table reservations system',
    'base_url' => 'https://rsjauhzcwslcsoktbplq.supabase.co',
    'endpoints' => [
        'list' => '/rest/v1/reservasi',
        'detail' => '/rest/v1/reservasi?id=eq.{id}',
        'create' => '/rest/v1/reservasi',
        'update' => '/rest/v1/reservasi?id=eq.{id}',
        'delete' => '/rest/v1/reservasi?id=eq.{id}'
    ],
    'icon' => 'bi-calendar-check',
    'color' => '#8B5CF6',
    'type' => 'reservasi',
    'status' => 'active',
    'auth' => [
        'type' => 'supabase',
        'apikey' => 'eyJhbGci...',
        'authorization' => 'Bearer eyJhbGci...'
    ]
]
```

### Service Layer

**File**: `app/Services/ApiDistributionService.php`

**Supabase-Specific Logic:**
```php
// Detect Supabase auth type and add headers
if (isset($config['auth']) && $config['auth']['type'] === 'supabase') {
    $httpClient = $httpClient->withHeaders([
        'apikey' => $config['auth']['apikey'],
        'Authorization' => $config['auth']['authorization'],
        'Content-Type' => 'application/json',
        'Prefer' => 'return=representation'  // For POST/PATCH
    ]);
}
```

**Key Methods:**
- `fetchKelompokData()` - GET reservasi list
- `createProduct()` - POST new reservasi (uses JSON, not multipart)
- `updateProduct()` - PATCH update reservasi
- `deleteProduct()` - DELETE reservasi

### Controller Mapping

**File**: `app/Http/Controllers/ApiDistributionController.php`

```php
$viewMap = [
    'products' => 'api-distribution.kelompok1',
    'bookings' => 'api-distribution.kelompok2',
    'gadgets' => 'api-distribution.kelompok3',
    'food_beverage' => 'api-distribution.kelompok4',
    'reservasi' => 'api-distribution.kelompok6',  // ← Added
];
```

**CRUD Handlers:**
- `store()` - Kelompok 6 uses different field names (nama, email, telepon, etc.)
- `update()` - Same field handling as store
- `destroy()` - Standard DELETE with Supabase headers

### View Implementation

**File**: `resources/views/api-distribution/kelompok6.blade.php`

**Features:**
- ✅ Card-based layout untuk reservasi display
- ✅ Purple theme (#8B5CF6) matching config
- ✅ Create/Edit/Delete modals dengan form validation
- ✅ Date/time pickers (HTML5 input types)
- ✅ Responsive grid layout (Bootstrap 5)
- ✅ Status badges dan hover effects
- ✅ Flash messages untuk success/error

**Form Fields:**
| Field | Type | Validation | Required |
|-------|------|------------|----------|
| `nama` | text | max:255 | ✅ |
| `email` | email | valid email | ✅ |
| `telepon` | tel | pattern: `^\+?[0-9]{10,15}$` | ✅ |
| `tanggal` | date | min: today | ✅ |
| `jam` | time | HH:MM format | ✅ |
| `jumlah_orang` | number | min: 1 | ✅ |
| `catatan` | textarea | max:500 | ❌ |

---

## Data Structure

### Reservasi Object

```typescript
interface Reservasi {
  id: number;
  nama: string;
  email: string;
  telepon: string;
  tanggal: string;        // Format: YYYY-MM-DD
  jam: string;            // Format: HH:MM:SS
  jumlah_orang: number;
  catatan: string | null;
  created_at: string;     // ISO 8601 timestamp
}
```

### Response Format

**Supabase Always Returns Array:**
```json
// GET /reservasi → Array of objects
[{...}, {...}]

// GET /reservasi?id=eq.1 → Array with 1 item
[{...}]

// POST /reservasi → Array with created item
[{...}]

// PATCH /reservasi?id=eq.1 → Array with updated item
[{...}]

// DELETE /reservasi?id=eq.1 → 204 No Content (empty)
```

---

## Access URLs

**Dashboard Overview**: `http://127.0.0.1:8000/api-distribution`
**Kelompok 6 Page**: `http://127.0.0.1:8000/api-distribution/6`
**External Website**: https://v0-house-cafe-website-project.vercel.app/

---

## Sidebar Navigation

Kelompok 6 tampil sebagai **ACTIVE** di sidebar dengan:
- ✅ Status badge online (green dot)
- ✅ Calendar icon (purple color #8B5CF6)
- ✅ Clickable link ke `/api-distribution/6`

---

## Implementation Status

| Feature | Status | Notes |
|---------|--------|-------|
| Display reservasi | ✅ Done | Card layout dengan icons |
| API integration | ✅ Done | Supabase REST API |
| Caching | ✅ Done | 5-minute cache TTL |
| Responsive layout | ✅ Done | Bootstrap 5 grid |
| Create reservasi | ✅ Done | Modal form dengan validation |
| Edit reservasi | ✅ Done | Pre-filled modal form |
| Delete reservasi | ✅ Done | Confirmation dialog |
| Search/Filter | ⏳ Planned | Filter by tanggal, nama |
| Pagination | ⏳ Planned | If needed (Supabase supports it) |

---

## Testing

### Manual Testing

#### 1. View Reservasi List
```bash
# Start server
php artisan serve

# Open browser
http://127.0.0.1:8000/api-distribution/6
```

**Expected Result:**
- ✅ Display all reservasi dari Supabase
- ✅ Card layout dengan purple theme
- ✅ Status badge: ONLINE (green)

#### 2. Create New Reservasi

**Steps:**
1. Click "Tambah Reservasi" button
2. Fill form:
   - Nama: "Test User"
   - Email: "test@example.com"
   - Telepon: "081234567890"
   - Tanggal: Tomorrow's date
   - Jam: "19:00"
   - Jumlah Orang: 4
   - Catatan: "Test reservasi"
3. Click "Simpan Reservasi"

**Expected Result:**
- ✅ Success message: "Reservasi berhasil ditambahkan"
- ✅ New card appears in grid
- ✅ Data saved to Supabase

#### 3. Edit Reservasi

**Steps:**
1. Click "Edit" button on any card
2. Modify nama to "Updated Name"
3. Click "Update Reservasi"

**Expected Result:**
- ✅ Success message: "Reservasi berhasil diupdate"
- ✅ Card shows updated data
- ✅ Cache cleared automatically

#### 4. Delete Reservasi

**Steps:**
1. Click trash icon on any card
2. Confirm deletion in modal
3. Click "Hapus" button

**Expected Result:**
- ✅ Success message: "Reservasi berhasil dihapus"
- ✅ Card removed from grid
- ✅ Data deleted from Supabase

### API Testing with cURL

#### GET All Reservasi
```bash
curl -X GET "https://rsjauhzcwslcsoktbplq.supabase.co/rest/v1/reservasi" \
  -H "apikey: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
```

#### POST Create Reservasi
```bash
curl -X POST "https://rsjauhzcwslcsoktbplq.supabase.co/rest/v1/reservasi" \
  -H "apikey: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Content-Type: application/json" \
  -H "Prefer: return=representation" \
  -d '{
    "nama": "Test User",
    "email": "test@example.com",
    "telepon": "081234567890",
    "tanggal": "2025-10-20",
    "jam": "19:00:00",
    "jumlah_orang": 4,
    "catatan": "Test booking"
  }'
```

#### PATCH Update Reservasi
```bash
curl -X PATCH "https://rsjauhzcwslcsoktbplq.supabase.co/rest/v1/reservasi?id=eq.1" \
  -H "apikey: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Content-Type: application/json" \
  -H "Prefer: return=representation" \
  -d '{"nama": "Updated Name"}'
```

#### DELETE Reservasi
```bash
curl -X DELETE "https://rsjauhzcwslcsoktbplq.supabase.co/rest/v1/reservasi?id=eq.1" \
  -H "apikey: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
```

---

## Troubleshooting

### Issue: API returns 401 Unauthorized

**Solution**: Check Supabase API key validity
```bash
# Verify token in k6.md file
# Ensure both apikey and Authorization headers are set
```

### Issue: Reservasi not displayed

**Solution**: Check response format handling
```php
// In blade view, line 49
$reservasiList = is_array($data) ? $data : (isset($data['data']) ? $data['data'] : []);
```

### Issue: Create/Update fails with 400 Bad Request

**Solution**: Verify JSON format and Content-Type header
```php
// Service should use JSON, not multipart
if ($kelompok_id === 6) {
    $httpClient->post($url, $data);  // JSON body
}
```

### Issue: Route [api.store] not defined

**Solution**: Use correct route name
```php
// ❌ Wrong
route('api.store', $kelompok_id)

// ✅ Correct
route('api.product.store', $kelompok_id)
```

---

## Files Modified/Created

### Modified (3):
- `config/api_kelompok.php` - Activated kelompok 6
- `app/Services/ApiDistributionService.php` - Added Supabase support
- `app/Http/Controllers/ApiDistributionController.php` - Added reservasi mapping

### Created (3):
- `resources/views/api-distribution/kelompok6.blade.php` - Display view
- `docs/kelompok-6/README.md` - Documentation
- `database/migrations/2025_10_09_020829_create_reservasis_table.php` - Optional local DB

**Total Lines**: ~550 lines (code + documentation)

---

## Next Steps (Optional Enhancements)

### Could Have (Future):
- [ ] Search reservasi by nama, email, or tanggal
- [ ] Filter by date range (today, this week, this month)
- [ ] Sort by tanggal (ascending/descending)
- [ ] Export to CSV
- [ ] Calendar view untuk reservasi
- [ ] Email notification untuk konfirmasi reservasi
- [ ] WhatsApp integration untuk reminder

---

## Security Considerations

⚠️ **API Key Exposure**: Supabase API key tersimpan di `config/api_kelompok.php`. Pastikan:
- File ini **tidak** di-commit ke public repository
- Gunakan `.env` untuk production
- Supabase RLS (Row Level Security) enabled

⚠️ **CSRF Protection**: Semua POST/PUT/DELETE forms sudah protected dengan `@csrf` token.

⚠️ **Input Validation**: Client-side (HTML5) dan server-side validation aktif.

---

**Implementation Date**: 2025-10-09
**Developer**: Claude Code AI
**Status**: ✅ Active & Functional
**Version**: 1.0.0
