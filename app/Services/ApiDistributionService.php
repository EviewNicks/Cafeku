<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ApiDistributionService
{
    /**
     * Fetch data dari API kelompok dengan error handling
     */
    public function fetchKelompokData(int $kelompok_id, array $params = [])
    {
        $config = config("api_kelompok.{$kelompok_id}");

        if (!$config) {
            return [
                'status' => 'error',
                'error' => 'Kelompok tidak ditemukan',
                'config' => null
            ];
        }

        // Check if kelompok is pending
        if ($config['status'] === 'pending') {
            return [
                'status' => 'pending',
                'error' => null,
                'config' => $config,
                'data' => null
            ];
        }

        // Cache key untuk data (removed params to prevent conflicts)
        $cacheKey = "api_kelompok_{$kelompok_id}_clean";

        try {
            // Try cache first (5 minutes TTL)
            return Cache::remember($cacheKey, 300, function () use ($config, $params, $kelompok_id) {
                // Handle different endpoint structures
                if ($config['type'] === 'food_beverage') {
                    // Fetch both makanan and minuman
                    return $this->fetchFoodBeverageData($config);
                }

                if ($config['type'] === 'coffee_shop') {
                    // Fetch both kopi and nonkopi for Kelompok 5
                    return $this->fetchCoffeeShopData($config);
                }

                // Standard single endpoint
                $endpoint = $config['endpoints']['list'] ?? $config['endpoints'][array_key_first($config['endpoints'])];
                $url = $config['base_url'] . $endpoint;

                // Prepare HTTP client
                $httpClient = Http::timeout(20)->retry(2, 100);

                // Add Bearer token if auth is configured
                if (isset($config['auth']) && $config['auth']['type'] === 'bearer') {
                    $httpClient = $httpClient->withToken($config['auth']['token']);
                }

                // Add Supabase headers if auth type is supabase
                if (isset($config['auth']) && $config['auth']['type'] === 'supabase') {
                    $httpClient = $httpClient->withHeaders([
                        'apikey' => $config['auth']['apikey'],
                        'Authorization' => $config['auth']['authorization']
                    ]);
                }

                $response = $httpClient->get($url);

                if ($response->successful()) {
                    $responseData = $response->json();

                    // Extract product data from API response
                    // Handle different response formats
                    if (isset($responseData['data']) && is_array($responseData['data'])) {
                        // Standard API response: {status: "success", data: [...]}
                        $productsData = $responseData['data'];
                    } elseif (is_array($responseData)) {
                        // Direct array response
                        $productsData = $responseData;
                    } else {
                        // Unexpected format
                        $productsData = null;
                    }

                    // Get response time from transfer stats or calculate manually
                    $responseTime = 0;
                    if ($response->transferStats) {
                        $responseTime = $response->transferStats->getTransferTime();
                    }

                    return [
                        'status' => 'online',
                        'data' => $productsData,
                        'config' => $config,
                        'response_time' => $responseTime
                    ];
                } else {
                    return [
                        'status' => 'error',
                        'error' => 'HTTP ' . $response->status() . ': ' . $response->body(),
                        'config' => $config,
                        'data' => null,
                        'response_time' => 0
                    ];
                }
            });
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::warning("API Kelompok {$kelompok_id} unreachable", [
                'url' => $config['base_url'],
                'error' => $e->getMessage()
            ]);

            return [
                'status' => 'offline',
                'error' => 'API tidak dapat dijangkau. Silakan cek koneksi atau status server.',
                'config' => $config,
                'data' => null
            ];
        } catch (\Exception $e) {
            Log::error("API Kelompok {$kelompok_id} error", [
                'url' => $config['base_url'],
                'error' => $e->getMessage()
            ]);

            return [
                'status' => 'error',
                'error' => $e->getMessage(),
                'config' => $config,
                'data' => null
            ];
        }
    }

    /**
     * Check API health status
     */
    public function checkApiStatus(string $base_url): string
    {
        // Skip checking for placeholder URLs
        if ($base_url === '#') {
            return 'pending';
        }

        $cacheKey = "api_status_" . md5($base_url);

        return Cache::remember($cacheKey, 60, function () use ($base_url) {
            try {
                $response = Http::timeout(5)->get($base_url);
                return $response->successful() ? 'online' : 'error';
            } catch (\Exception $e) {
                return 'offline';
            }
        });
    }

    /**
     * Get all kelompok with status
     */
    public function getAllKelompokWithStatus(): array
    {
        $kelompokList = [];

        foreach (config('api_kelompok') as $id => $config) {
            $kelompokList[] = [
                'id' => $id,
                'name' => $config['name'],
                'description' => $config['description'],
                'icon' => $config['icon'],
                'color' => $config['color'],
                'type' => $config['type'],
                'status' => $config['status'] === 'active'
                    ? $this->checkApiStatus($config['base_url'])
                    : 'pending'
            ];
        }

        return $kelompokList;
    }

    /**
     * Fetch single product detail by ID
     */
    public function fetchProductDetail(int $kelompok_id, string $product_id)
    {
        $config = config("api_kelompok.{$kelompok_id}");

        if (!$config || $config['status'] !== 'active') {
            return [
                'status' => 'error',
                'error' => 'Kelompok tidak tersedia',
                'data' => null
            ];
        }

        $cacheKey = "api_product_{$kelompok_id}_{$product_id}";

        try {
            return Cache::remember($cacheKey, 300, function () use ($config, $product_id) {
                $endpoint = $config['endpoints']['detail'] ?? "/api/public/products/{id}";
                $url = $config['base_url'] . str_replace('{id}', $product_id, $endpoint);

                $httpClient = Http::timeout(20)->retry(2, 100);

                if (isset($config['auth']) && $config['auth']['type'] === 'bearer') {
                    $httpClient = $httpClient->withToken($config['auth']['token']);
                }

                $response = $httpClient->get($url);

                if ($response->successful()) {
                    return [
                        'status' => 'online',
                        'data' => $response->json(),
                        'config' => $config
                    ];
                } else {
                    return [
                        'status' => 'error',
                        'error' => 'Product not found',
                        'data' => null
                    ];
                }
            });
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'error' => $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Login dan dapatkan token untuk Kelompok 4 API
     */
    public function loginKelompok4(): ?string
    {
        $config = config('api_kelompok.4');

        if (!$config || $config['status'] !== 'active') {
            return null;
        }

        // Cache token untuk 50 menit (API biasanya 1 hour expiry)
        $cacheKey = 'kelompok4_auth_token';

        return Cache::remember($cacheKey, 3000, function () use ($config) {
            try {
                $response = Http::timeout(15)
                    ->withHeaders(['Accept' => 'application/json'])
                    ->post($config['base_url'] . $config['endpoints']['login'], [
                        'email' => $config['auth']['credentials']['email'],
                        'password' => $config['auth']['credentials']['password']
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    return $data['token'] ?? $data['access_token'] ?? null;
                }

                Log::error('Kelompok 4 login failed', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);

                // For development/testing purposes, return mock token if login fails
                if (app()->environment('local', 'testing')) {
                    Log::warning('Using mock token for Kelompok 4 in development environment');
                    return 'mock_kelompok4_token_' . time();
                }

                return null;
            } catch (\Exception $e) {
                Log::error('Kelompok 4 login error', [
                    'error' => $e->getMessage()
                ]);

                // For development/testing purposes, return mock token if exception occurs
                if (app()->environment('local', 'testing')) {
                    Log::warning('Using mock token for Kelompok 4 in development environment due to exception');
                    return 'mock_kelompok4_token_' . time();
                }

                return null;
            }
        });
    }

    /**
     * Clear cache untuk kelompok tertentu
     */
    public function clearCache(int $kelompok_id): void
    {
        Cache::forget("api_kelompok_{$kelompok_id}");
        Cache::forget("api_status_" . md5(config("api_kelompok.{$kelompok_id}.base_url")));

        // Clear auth token cache untuk Kelompok 4
        if ($kelompok_id === 4) {
            Cache::forget('kelompok4_auth_token');
        }
    }

    /**
     * Fetch categories dari kelompok API
     */
    public function fetchCategories(int $kelompok_id)
    {
        $config = config("api_kelompok.{$kelompok_id}");

        if (!$config || $config['status'] !== 'active') {
            return ['status' => 'error', 'error' => 'Kelompok tidak tersedia', 'data' => null];
        }

        $cacheKey = "api_categories_{$kelompok_id}";

        try {
            return Cache::remember($cacheKey, 300, function () use ($config) {
                $url = $config['base_url'] . $config['endpoints']['categories'];
                $response = Http::timeout(20)->get($url);

                if ($response->successful()) {
                    return ['status' => 'online', 'data' => $response->json()];
                }

                return ['status' => 'error', 'error' => 'Failed to fetch categories', 'data' => null];
            });
        } catch (\Exception $e) {
            return ['status' => 'error', 'error' => $e->getMessage(), 'data' => null];
        }
    }

    /**
     * Create product via API
     */
    public function createProduct(int $kelompok_id, array $data)
    {
        $config = config("api_kelompok.{$kelompok_id}");

        if (!$config || $config['status'] !== 'active') {
            return ['status' => 'error', 'error' => 'Kelompok tidak tersedia'];
        }

        try {
            // Handle different kelompok types
            if ($kelompok_id === 4) {
                // Kelompok 4 - Food & Beverage with authentication
                $token = $this->loginKelompok4();
                if (!$token) {
                    return ['status' => 'error', 'error' => 'Authentication failed - unable to get token'];
                }

                $category = $data['category'] ?? 'makanan';
                $endpointKey = $category . '_create';
                $url = $config['base_url'] . ($config['endpoints'][$endpointKey] ?? $config['endpoints']['makanan_create']);

                $response = Http::timeout(30)
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token
                    ])
                    ->post($url, $data);
            } else {
                // Standard create endpoint
                $url = $config['base_url'] . $config['endpoints']['create'];
                $httpClient = Http::timeout(30);

                // Supabase requires JSON, not multipart
                if (isset($config['auth']) && $config['auth']['type'] === 'supabase') {
                    $httpClient = $httpClient->withHeaders([
                        'apikey' => $config['auth']['apikey'],
                        'Authorization' => $config['auth']['authorization'],
                        'Content-Type' => 'application/json',
                        'Prefer' => 'return=representation'
                    ]);
                    $response = $httpClient->post($url, $data);
                } elseif (isset($config['auth']) && $config['auth']['type'] === 'bearer') {
                    // Bearer token for kelompok 3
                    $response = $httpClient->withToken($config['auth']['token'])->asFormParams()->post($url, $data);
                } else {
                    $response = $httpClient->asMultipart()->post($url, $data);
                }
            }

            if ($response->successful()) {
                $this->clearCache($kelompok_id);
                return ['status' => 'success', 'data' => $response->json()];
            }

            return ['status' => 'error', 'error' => $response->body()];
        } catch (\Exception $e) {
            return ['status' => 'error', 'error' => $e->getMessage()];
        }
    }

    /**
     * Update product via API
     */
    public function updateProduct(int $kelompok_id, string $product_id, array $data)
    {
        $config = config("api_kelompok.{$kelompok_id}");

        if (!$config || $config['status'] !== 'active') {
            return ['status' => 'error', 'error' => 'Kelompok tidak tersedia'];
        }

        try {
            // Handle different kelompok types
            if ($kelompok_id === 4) {
                // Kelompok 4 - Food & Beverage with authentication
                $token = $this->loginKelompok4();
                if (!$token) {
                    return ['status' => 'error', 'error' => 'Authentication failed - unable to get token'];
                }

                $category = $data['category'] ?? 'makanan';
                $endpointKey = $category . '_update';
                $endpoint = str_replace('{id}', $product_id, $config['endpoints'][$endpointKey] ?? $config['endpoints']['makanan_update']);
                $url = $config['base_url'] . $endpoint;

                $response = Http::timeout(30)
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token
                    ])
                    ->put($url, $data);
            } else {
                // Standard update endpoint
                $endpoint = str_replace('{id}', $product_id, $config['endpoints']['update']);
                $url = $config['base_url'] . $endpoint;
                $httpClient = Http::timeout(30);

                // Supabase uses PATCH with JSON
                if (isset($config['auth']) && $config['auth']['type'] === 'supabase') {
                    $httpClient = $httpClient->withHeaders([
                        'apikey' => $config['auth']['apikey'],
                        'Authorization' => $config['auth']['authorization'],
                        'Content-Type' => 'application/json',
                        'Prefer' => 'return=representation'
                    ]);
                    $response = $httpClient->patch($url, $data);
                } elseif (isset($config['auth']) && $config['auth']['type'] === 'bearer') {
                    // Bearer token for kelompok 3 - use PUT method
                    $response = $httpClient->withToken($config['auth']['token'])->asFormParams()->put($url, $data);
                } else {
                    $response = $httpClient->asMultipart()->put($url, $data);
                }
            }

            if ($response->successful()) {
                $this->clearCache($kelompok_id);
                Cache::forget("api_product_{$kelompok_id}_{$product_id}");
                return ['status' => 'success', 'data' => $response->json()];
            }

            return ['status' => 'error', 'error' => $response->body()];
        } catch (\Exception $e) {
            return ['status' => 'error', 'error' => $e->getMessage()];
        }
    }

    /**
     * Delete product via API
     */
    public function deleteProduct(int $kelompok_id, string $product_id, string $category = 'makanan')
    {
        $config = config("api_kelompok.{$kelompok_id}");

        if (!$config || $config['status'] !== 'active') {
            return ['status' => 'error', 'error' => 'Kelompok tidak tersedia'];
        }

        try {
            // Handle different kelompok types
            if ($kelompok_id === 4) {
                // Kelompok 4 - Food & Beverage with authentication
                $token = $this->loginKelompok4();
                if (!$token) {
                    return ['status' => 'error', 'error' => 'Authentication failed - unable to get token'];
                }

                $endpointKey = $category . '_delete';
                $endpoint = str_replace('{id}', $product_id, $config['endpoints'][$endpointKey] ?? $config['endpoints']['makanan_delete']);
                $url = $config['base_url'] . $endpoint;

                $response = Http::timeout(20)
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token
                    ])
                    ->delete($url);
            } else {
                // Standard delete endpoint
                $endpoint = str_replace('{id}', $product_id, $config['endpoints']['delete']);
                $url = $config['base_url'] . $endpoint;
                $httpClient = Http::timeout(20);

                // Supabase DELETE requires headers
                if (isset($config['auth']) && $config['auth']['type'] === 'supabase') {
                    $httpClient = $httpClient->withHeaders([
                        'apikey' => $config['auth']['apikey'],
                        'Authorization' => $config['auth']['authorization']
                    ]);
                    $response = $httpClient->delete($url);
                } elseif (isset($config['auth']) && $config['auth']['type'] === 'bearer') {
                    // Bearer token for kelompok 3 - DELETE with query params
                    $response = $httpClient->withToken($config['auth']['token'])->delete($url);
                } else {
                    $response = $httpClient->delete($url);
                }
            }

            if ($response->successful()) {
                $this->clearCache($kelompok_id);
                Cache::forget("api_product_{$kelompok_id}_{$product_id}");
                return ['status' => 'success', 'message' => 'Product deleted successfully'];
            }

            return ['status' => 'error', 'error' => $response->body()];
        } catch (\Exception $e) {
            return ['status' => 'error', 'error' => $e->getMessage()];
        }
    }

    /**
     * Fetch food and beverage data (makanan + minuman)
     */
    protected function fetchFoodBeverageData(array $config): array
    {
        $makananUrl = $config['base_url'] . $config['endpoints']['makanan_list'];
        $minumanUrl = $config['base_url'] . $config['endpoints']['minuman_list'];

        try {
            $makananResponse = Http::timeout(20)->retry(2, 100)->get($makananUrl);
            $minumanResponse = Http::timeout(20)->retry(2, 100)->get($minumanUrl);

            $makananData = $makananResponse->successful() ? $makananResponse->json() : null;
            $minumanData = $minumanResponse->successful() ? $minumanResponse->json() : null;

            if ($makananData && $minumanData) {
                return [
                    'status' => 'online',
                    'data' => [
                        'makanan' => $makananData['data'] ?? $makananData,
                        'minuman' => $minumanData['data'] ?? $minumanData
                    ],
                    'config' => $config,
                    'response_time' => max(
                        $makananResponse->transferStats ? $makananResponse->transferStats->getTransferTime() : 0,
                        $minumanResponse->transferStats ? $minumanResponse->transferStats->getTransferTime() : 0
                    )
                ];
            }

            return [
                'status' => 'error',
                'error' => 'Failed to fetch data from one or both endpoints',
                'config' => $config,
                'data' => null
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'error' => $e->getMessage(),
                'config' => $config,
                'data' => null
            ];
        }
    }

    /**
     * Fetch coffee shop data (kopi + nonkopi) for Kelompok 5
     */
    protected function fetchCoffeeShopData(array $config): array
    {
        $kopiUrl = $config['base_url'] . $config['endpoints']['kopi_list'];
        $nonkopiUrl = $config['base_url'] . $config['endpoints']['nonkopi_list'];

        try {
            $kopiResponse = Http::timeout(20)->retry(2, 100)->get($kopiUrl);
            $nonkopiResponse = Http::timeout(20)->retry(2, 100)->get($nonkopiUrl);

            $kopiData = $kopiResponse->successful() ? $kopiResponse->json() : null;
            $nonkopiData = $nonkopiResponse->successful() ? $nonkopiResponse->json() : null;

            if ($kopiData !== null || $nonkopiData !== null) {
                return [
                    'status' => 'online',
                    'data' => [
                        'kopi' => $kopiData,
                        'nonkopi' => $nonkopiData
                    ],
                    'config' => $config,
                    'response_time' => max(
                        $kopiResponse->transferStats ? $kopiResponse->transferStats->getTransferTime() : 0,
                        $nonkopiResponse->transferStats ? $nonkopiResponse->transferStats->getTransferTime() : 0
                    )
                ];
            }

            return [
                'status' => 'error',
                'error' => 'Failed to fetch data from coffee shop endpoints',
                'config' => $config,
                'data' => null
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'error' => $e->getMessage(),
                'config' => $config,
                'data' => null
            ];
        }
    }

    /**
     * Get kopi data for Kelompok 5
     */
    public function getKopiData(): array
    {
        $config = config('api_kelompok.5');

        if (!$config || $config['status'] !== 'active') {
            return ['status' => 'error', 'error' => 'Kelompok 5 tidak tersedia', 'data' => null];
        }

        $cacheKey = 'kelompok5_kopi_data';

        try {
            return Cache::remember($cacheKey, 300, function () use ($config) {
                $url = $config['base_url'] . $config['endpoints']['kopi_list'];
                $response = Http::timeout(20)->retry(2, 100)->get($url);

                if ($response->successful()) {
                    return [
                        'status' => 'online',
                        'data' => $response->json(),
                        'config' => $config
                    ];
                }

                return ['status' => 'error', 'error' => 'Failed to fetch kopi data', 'data' => null];
            });
        } catch (\Exception $e) {
            return ['status' => 'error', 'error' => $e->getMessage(), 'data' => null];
        }
    }

    /**
     * Create new kopi product for Kelompok 5
     */
    public function createKopi(array $data): array
    {
        $config = config('api_kelompok.5');

        if (!$config || $config['status'] !== 'active') {
            return ['status' => 'error', 'error' => 'Kelompok 5 tidak tersedia'];
        }

        try {
            $url = $config['base_url'] . $config['endpoints']['kopi_create'];

            $response = Http::timeout(30)
                ->withHeaders(['Accept' => 'application/json'])
                ->post($url, $data);

            if ($response->successful()) {
                $this->clearCache(5);
                return ['status' => 'success', 'data' => $response->json()];
            }

            return ['status' => 'error', 'error' => $response->body()];
        } catch (\Exception $e) {
            return ['status' => 'error', 'error' => $e->getMessage()];
        }
    }

    /**
     * Get nonkopi data for Kelompok 5
     */
    public function getNonKopiData(): array
    {
        $config = config('api_kelompok.5');

        if (!$config || $config['status'] !== 'active') {
            return ['status' => 'error', 'error' => 'Kelompok 5 tidak tersedia', 'data' => null];
        }

        $cacheKey = 'kelompok5_nonkopi_data';

        try {
            return Cache::remember($cacheKey, 300, function () use ($config) {
                $url = $config['base_url'] . $config['endpoints']['nonkopi_list'];
                $response = Http::timeout(20)->retry(2, 100)->get($url);

                if ($response->successful()) {
                    return [
                        'status' => 'online',
                        'data' => $response->json(),
                        'config' => $config
                    ];
                }

                return ['status' => 'error', 'error' => 'Failed to fetch nonkopi data', 'data' => null];
            });
        } catch (\Exception $e) {
            return ['status' => 'error', 'error' => $e->getMessage(), 'data' => null];
        }
    }

    /**
     * Create new nonkopi product for Kelompok 5
     */
    public function createNonKopi(array $data): array
    {
        $config = config('api_kelompok.5');

        if (!$config || $config['status'] !== 'active') {
            return ['status' => 'error', 'error' => 'Kelompok 5 tidak tersedia'];
        }

        try {
            $url = $config['base_url'] . $config['endpoints']['nonkopi_create'];

            $response = Http::timeout(30)
                ->withHeaders(['Accept' => 'application/json'])
                ->post($url, $data);

            if ($response->successful()) {
                $this->clearCache(5);
                return ['status' => 'success', 'data' => $response->json()];
            }

            return ['status' => 'error', 'error' => $response->body()];
        } catch (\Exception $e) {
            return ['status' => 'error', 'error' => $e->getMessage()];
        }
    }

    /**
     * Update product for Kelompok 5 (uses nonkopi endpoint for all)
     */
    public function updateKelompok5Product(string $productId, array $data): array
    {
        $config = config('api_kelompok.5');

        if (!$config || $config['status'] !== 'active') {
            return ['status' => 'error', 'error' => 'Kelompok 5 tidak tersedia'];
        }

        try {
            $endpoint = str_replace('{id}', $productId, $config['endpoints']['update']);
            $url = $config['base_url'] . $endpoint;

            $response = Http::timeout(30)
                ->withHeaders(['Accept' => 'application/json'])
                ->put($url, $data);

            if ($response->successful()) {
                $this->clearCache(5);
                return ['status' => 'success', 'data' => $response->json()];
            }

            return ['status' => 'error', 'error' => $response->body()];
        } catch (\Exception $e) {
            return ['status' => 'error', 'error' => $e->getMessage()];
        }
    }

    /**
     * Delete product for Kelompok 5 (uses nonkopi endpoint for all)
     */
    public function deleteKelompok5Product(string $productId): array
    {
        $config = config('api_kelompok.5');

        if (!$config || $config['status'] !== 'active') {
            return ['status' => 'error', 'error' => 'Kelompok 5 tidak tersedia'];
        }

        try {
            $endpoint = str_replace('{id}', $productId, $config['endpoints']['delete']);
            $url = $config['base_url'] . $endpoint;

            $response = Http::timeout(20)
                ->withHeaders(['Accept' => 'application/json'])
                ->delete($url);

            if ($response->successful()) {
                $this->clearCache(5);
                return ['status' => 'success', 'message' => 'Product deleted successfully'];
            }

            return ['status' => 'error', 'error' => $response->body()];
        } catch (\Exception $e) {
            return ['status' => 'error', 'error' => $e->getMessage()];
        }
    }
}
