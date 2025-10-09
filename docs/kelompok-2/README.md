# Kelompok 2 - Tripnesia Travel Booking API

## Overview

Tripnesia adalah travel booking system API untuk flight, hotel, dan tour reservations. API ini sudah diintegrasikan ke dalam Cafeku API Distribution Dashboard.

## API Details

**Base URL**: `https://tripnesia-vm51.vercel.app`
**Type**: Bookings API
**Status**: ✅ Active
**Icon**: `bi-airplane-fill` (airplane)
**Color**: `#3B82F6` (blue)

## Endpoints

### 1. Get All Bookings
```
GET /api/bookings?action=list
```

**Response:**
```json
{
  "data": [
    {
      "id": 3,
      "name": "Budie namaku",
      "type": "flight",
      "destination": "Raja Ampat",
      "date": "2026-01-15"
    }
  ]
}
```

### 2. Create Booking
```
POST /api/bookings?action=create
Content-Type: application/json

{
  "name": "Budie namaku",
  "type": "flight",
  "destination": "Raja Ampat",
  "date": "2026-01-15"
}
```

**Response 201 Created:**
```json
{
  "message": "Booking created successfully",
  "data": {
    "id": 10,
    "name": "Budie namaku",
    "type": "flight",
    "destination": "Raja Ampat",
    "date": "2026-01-15"
  }
}
```

### 3. Update Booking
```
PUT /api/bookings?action=update&id=3
Content-Type: application/json

{
  "id": 3,
  "name": "Budie namaku",
  "type": "flight",
  "destination": "Raja Ampat",
  "date": "2026-01-15"
}
```

**Response 200 OK:**
```json
{
  "message": "Booking updated successfully",
  "data": {
    "id": 3,
    "name": "Budie namaku",
    "type": "flight",
    "destination": "Raja Ampat",
    "date": "2026-01-15"
  }
}
```

### 4. Delete Booking
```
DELETE /api/bookings?action=delete&id=7
```

**Response 200 OK:**
```json
{
  "message": "Booking with id 7 deleted successfully",
  "data": [
    {
      "id": 7,
      "name": "Budi aer",
      "type": "flight",
      "destination": "Raja Ampat",
      "date": "2025-01-10"
    }
  ]
}
```

## Integration Details

### Configuration
File: `config/api_kelompok.php`

```php
2 => [
    'name' => 'Kelompok 2 - Tripnesia',
    'description' => 'Tripnesia API - Travel booking system (flight, hotel, tour)',
    'base_url' => 'https://tripnesia-vm51.vercel.app',
    'endpoints' => [
        'list' => '/api/bookings?action=list',
        'detail' => '/api/bookings?action=detail&id={id}',
        'create' => '/api/bookings?action=create',
        'update' => '/api/bookings?action=update&id={id}',
        'delete' => '/api/bookings?action=delete&id={id}'
    ],
    'icon' => 'bi-airplane-fill',
    'color' => '#3B82F6',
    'type' => 'bookings',
    'status' => 'active'
]
```

### View Implementation
File: `resources/views/api-distribution/kelompok2.blade.php`

Features:
- ✅ Card-based layout untuk bookings
- ✅ Booking type icons (flight/hotel/tour)
- ✅ Destination & date display
- ✅ Action buttons (detail, edit, delete)
- ✅ Responsive grid layout
- ✅ Status badges
- ✅ Hover effects

### Controller Mapping
File: `app/Http/Controllers/ApiDistributionController.php`

```php
$viewMap = [
    'products' => 'api-distribution.kelompok1',
    'bookings' => 'api-distribution.kelompok2',  // Added
    'gadgets' => 'api-distribution.kelompok3',
    'food_beverage' => 'api-distribution.kelompok4',
];
```

## Access URLs

**Dashboard Overview**: `http://127.0.0.1:8000/api-distribution`
**Kelompok 2 Page**: `http://127.0.0.1:8000/api-distribution/2`

## Sidebar Navigation

Kelompok 2 sekarang tampil sebagai **ACTIVE** di sidebar dengan:
- ✅ Status badge online (green dot)
- ✅ Airplane icon (blue color)
- ✅ Clickable link ke /api-distribution/2

## Data Structure

### Booking Object
| Field | Type | Description |
|-------|------|-------------|
| `id` | integer | Unique booking ID |
| `name` | string | Customer name |
| `type` | string | Booking type (flight/hotel/tour) |
| `destination` | string | Travel destination |
| `date` | string | Travel date (YYYY-MM-DD) |

### Booking Types
- **flight** → Airplane icon (`bi-airplane-fill`)
- **hotel** → Building icon (`bi-building-fill`)
- **tour** → Map icon (`bi-map-fill`)

## Implementation Status

| Feature | Status | Notes |
|---------|--------|-------|
| Display bookings | ✅ Done | Card layout dengan type icons |
| API integration | ✅ Done | Fetch dari external API |
| Caching | ✅ Done | 5-minute cache TTL |
| Responsive layout | ✅ Done | Bootstrap grid system |
| CRUD UI | ⏳ Planned | Modals untuk Create/Edit/Delete |
| Search/Filter | ⏳ Planned | Filter by type, destination |
| Pagination | ⏳ Planned | If API supports it |

## Testing

### Manual Test
1. Start server: `php artisan serve`
2. Navigate: `http://127.0.0.1:8000/api-distribution/2`
3. Verify: Bookings displayed dengan correct icons & data
4. Check: Sidebar shows Kelompok 2 as ACTIVE

### API Test
```bash
# List bookings
curl https://tripnesia-vm51.vercel.app/api/bookings?action=list

# Create booking
curl -X POST https://tripnesia-vm51.vercel.app/api/bookings?action=create \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","type":"flight","destination":"Bali","date":"2026-03-01"}'
```

## Next Steps

### MVP Enhancement
- [ ] Add Create booking modal
- [ ] Add Edit booking functionality
- [ ] Add Delete confirmation
- [ ] Add search by destination
- [ ] Add filter by type (flight/hotel/tour)

### Nice to Have
- [ ] Date range filter
- [ ] Export bookings to CSV
- [ ] Booking statistics dashboard
- [ ] Calendar view for bookings

## Files Changed

**Modified (2)**:
- `config/api_kelompok.php` - Activated kelompok 2
- `app/Http/Controllers/ApiDistributionController.php` - Added bookings mapping

**Added (1)**:
- `resources/views/api-distribution/kelompok2.blade.php` - Display view

**Total**: 3 files, +126 lines

---

**Implementation Date**: 2025-10-09
**Developer**: Claude Code AI
**Status**: ✅ Active & Functional
**Commit**: `9dcfe5c`
