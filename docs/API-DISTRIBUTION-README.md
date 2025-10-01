# API Distribution Dashboard - Cafeku

## Overview

API Distribution Dashboard adalah fitur yang mengintegrasikan 10 API dari kelompok mahasiswa Sistem Komputasi dalam satu interface terpadu. Fitur ini memungkinkan monitoring dan visualisasi data dari berbagai API mahasiswa dalam satu dashboard.

## Features

- **Dashboard Overview**: Tampilan cards untuk semua 10 kelompok dengan status indicator
- **Sidebar Navigation**: Navigasi mudah antar kelompok API
- **Kelompok 1 Integration**: Full integration dengan Fashion Products API (rental-baju.netlify.app)
- **Coming Soon Pages**: Placeholder untuk kelompok 2-10 yang belum deploy
- **Status Monitoring**: Real-time status check (online/pending)
- **Response Time Tracking**: Monitoring performance API calls
- **Cache System**: 5 menit cache untuk optimasi performance
- **Error Handling**: Graceful error messages untuk offline APIs

## File Structure

```
Cafeku/
├── config/
│   └── api_kelompok.php                    # Central config untuk 10 kelompok
├── app/
│   ├── Services/
│   │   └── ApiDistributionService.php      # Service layer untuk API calls
│   └── Http/Controllers/
│       └── ApiDistributionController.php   # Controller routing
├── resources/views/
│   ├── layouts/
│   │   └── api-layout.blade.php            # Layout dengan sidebar
│   ├── components/
│   │   └── api-sidebar.blade.php           # Reusable sidebar component
│   └── api-distribution/
│       ├── index.blade.php                 # Overview page
│       ├── kelompok1.blade.php             # Products display
│       └── coming-soon.blade.php           # Placeholder kelompok 2-10
└── routes/
    └── web.php                             # Routes definition
```

## Routes

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | `/api-distribution` | `api.index` | Dashboard overview |
| GET | `/api-distribution/{kelompok}` | `api.show` | Display kelompok data |
| POST | `/api-distribution/{kelompok}/refresh` | `api.refresh` | Clear cache & refresh |

## Usage

### Accessing Dashboard

1. Navigate ke menu utama Cafeku
2. Klik "API Dashboard" di navbar
3. Pilih kelompok dari overview cards atau sidebar

### URL Access

- Dashboard: `http://127.0.0.1:8000/api-distribution`
- Kelompok 1: `http://127.0.0.1:8000/api-distribution/1`
- Kelompok 2-10: `http://127.0.0.1:8000/api-distribution/{2-10}`

## Configuration

### Kelompok 1 (Active)

```php
1 => [
    'name' => 'Kelompok 1 - Fashion Products',
    'description' => 'Maguru Public API - Product endpoints untuk rental fashion',
    'base_url' => 'https://rental-baju.netlify.app',
    'endpoints' => [
        'list' => '/api/public/products',
        'detail' => '/api/public/products/{id}'
    ],
    'icon' => 'bi-bag-fill',
    'color' => '#EC4899',
    'type' => 'products',
    'status' => 'active'
]
```

### Adding New Kelompok (2-10)

Edit `config/api_kelompok.php`:

```php
2 => [
    'name' => 'Kelompok 2 - Your Domain Name',
    'description' => 'API description',
    'base_url' => 'https://your-api-url.netlify.app',
    'endpoints' => [
        'list' => '/api/endpoint',
        'detail' => '/api/endpoint/{id}'
    ],
    'icon' => 'bi-database-fill',  // Bootstrap Icons
    'color' => '#3B82F6',          // Hex color
    'type' => 'generic',           // or 'products'
    'status' => 'active'           // Change from 'pending'
]
```

### Available Icons (Bootstrap Icons)

- `bi-bag-fill` - Shopping/Products
- `bi-database-fill` - Database/Data
- `bi-server` - Server/API
- `bi-grid-fill` - Grid/Dashboard
- `bi-cpu-fill` - Computing
- `bi-clipboard-data` - Analytics
- `bi-diagram-3` - Network
- `bi-layers-fill` - Layers
- `bi-cloud-fill` - Cloud
- `bi-star-fill` - Featured

Full list: https://icons.getbootstrap.com/

## API Service Features

### Caching

```php
// 5 minutes cache untuk data
Cache::remember($cacheKey, 300, function () { ... });

// 1 minute cache untuk status check
Cache::remember($statusKey, 60, function () { ... });
```

### Error Handling

Service menangani 3 status:
- **online**: API reachable dan return 200
- **offline**: Connection timeout/unreachable
- **pending**: Kelompok belum deploy (status: 'pending' di config)

### Timeout & Retry

```php
Http::timeout(20)      // 20 detik timeout (sesuai spec)
    ->retry(2, 100)    // Retry 2x dengan 100ms delay
    ->get($url);
```

## Display Views

### Overview Page (index.blade.php)

- Grid layout dengan cards
- Status badges (online/pending/offline)
- Icon dengan color coding
- Hover effects untuk UX

### Kelompok 1 (kelompok1.blade.php)

**Features:**
- Product card grid dengan images
- Category badges dengan custom colors
- Price display (current & modal)
- Stock quantity dari sizes
- Size availability badges
- Pagination info
- Response time tracking
- Refresh button dengan CSRF

**Data Structure:**
```json
{
  "products": [
    {
      "id": "uuid",
      "code": "87Y9",
      "name": "Product Name",
      "category": { "name": "...", "color": "#..." },
      "currentPrice": 50000,
      "modalAwal": 150000,
      "imageUrl": "https://...",
      "status": "AVAILABLE",
      "sizes": [...]
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 5,
    "totalPages": 1
  }
}
```

### Coming Soon (coming-soon.blade.php)

**Features:**
- Large icon display
- Status badge "COMING SOON"
- Developer instructions
- Configuration example
- Back to dashboard button

## Testing

### Manual Testing

1. **Config Load**
```powershell
php artisan config:cache
php artisan tinker
>>> config('api_kelompok.1')
```

2. **Service Test**
```powershell
php artisan tinker
>>> $service = new App\Services\ApiDistributionService();
>>> $result = $service->fetchKelompokData(1);
>>> dd($result);
```

3. **Routes Check**
```powershell
php artisan route:list --name=api
```

4. **Browser Test**
- Navigate: `http://127.0.0.1:8000/api-distribution`
- Click Kelompok 1 → verify products display
- Click Kelompok 2-10 → verify "coming soon" page
- Check responsive layout (mobile view)

### Expected Results

**Kelompok 1 (Active):**
- ✅ Products display dengan images
- ✅ Response time < 3 detik
- ✅ Cache working (5 min TTL)
- ✅ Refresh button clears cache

**Kelompok 2-10 (Pending):**
- ✅ Coming soon page displays
- ✅ Status badge shows "PENDING"
- ✅ Configuration instructions visible
- ✅ Back button works

## Performance Optimization

### Caching Strategy

- **Data Cache**: 5 minutes (300 seconds)
- **Status Cache**: 1 minute (60 seconds)
- **Cache Key**: Based on kelompok_id + params

### Response Time

- Target: < 3 detik per API call
- Timeout: 20 detik maximum
- Retry: 2 attempts dengan 100ms delay

### Loading States

- Bootstrap spinner untuk requests > 1 detik
- Error fallback untuk failed requests
- Status indicators (online/offline/pending)

## Troubleshooting

### Issue: Config tidak load

```powershell
php artisan config:clear
php artisan config:cache
```

### Issue: Routes 404

```powershell
php artisan route:clear
php artisan route:cache
```

### Issue: API timeout

Check di `app/Services/ApiDistributionService.php`:
```php
Http::timeout(20)  // Increase if needed
```

### Issue: Cache tidak refresh

```powershell
php artisan cache:clear
```

Atau gunakan refresh button di UI.

### Issue: View tidak found

Check apakah folder `resources/views/api-distribution/` exist dengan files:
- index.blade.php
- kelompok1.blade.php
- coming-soon.blade.php

## Next Steps

### Adding Kelompok 2-10

1. Deploy API kelompok ke Netlify/server
2. Update `config/api_kelompok.php`:
   - Change `base_url` dari `#` ke actual URL
   - Add `endpoints` details
   - Change `status` dari `'pending'` ke `'active'`
   - Update `name` dan `description`
3. Clear config cache: `php artisan config:clear`
4. Test di browser

### Custom Views per Kelompok

Jika kelompok memiliki data structure berbeda:

1. Create view: `resources/views/api-distribution/kelompok{X}.blade.php`
2. Update controller logic di `show()` method
3. Add conditional rendering based on `type` config

### Adding Features

**Search/Filter:**
- Add search form di index page
- Pass query params ke service
- Update API calls dengan parameters

**Pagination:**
- Add pagination UI
- Handle page params
- Update API calls

**Detail Modal:**
- Add modal component
- AJAX call untuk detail endpoint
- Display detailed info

## Credits

**Developer**: Claude Code AI Assistant
**Framework**: Laravel 11
**Frontend**: Bootstrap 5 + Bootstrap Icons
**API Source**: Kelompok mahasiswa Sistem Komputasi

## License

Part of Cafeku project - Internal use for academic purposes.
