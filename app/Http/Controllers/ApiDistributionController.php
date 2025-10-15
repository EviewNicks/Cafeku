<?php

namespace App\Http\Controllers;

use App\Services\ApiDistributionService;
use Illuminate\Http\Request;

class ApiDistributionController extends Controller
{
    protected $apiService;

    public function __construct(ApiDistributionService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Display overview halaman dengan list 10 kelompok
     */
    public function index()
    {
        $kelompokList = $this->apiService->getAllKelompokWithStatus();

        return view('api-distribution.index', [
            'kelompokList' => $kelompokList,
            'pageTitle' => 'API Distribution Dashboard'
        ]);
    }

    /**
     * Display data dari kelompok tertentu
     */
    public function show(Request $request, int $kelompok)
    {
        // Validate kelompok ID
        if ($kelompok < 1 || $kelompok > 10) {
            abort(404, 'Kelompok tidak ditemukan');
        }

        // Extract query parameters
        $params = $request->only(['page', 'limit', 'search', 'status']);

        $result = $this->apiService->fetchKelompokData($kelompok, $params);

        // Jika status pending, tampilkan coming soon page
        if ($result['status'] === 'pending') {
            return view('api-distribution.coming-soon', [
                'kelompok_id' => $kelompok,
                'config' => $result['config'],
                'pageTitle' => $result['config']['name']
            ]);
        }

        // Tentukan view berdasarkan tipe data
        $viewMap = [
            'products' => 'api-distribution.kelompok1',
            'bookings' => 'api-distribution.kelompok2',
            'gadgets' => 'api-distribution.kelompok3',
            'food_beverage' => 'api-distribution.kelompok4',
            'coffee_shop' => 'api-distribution.kelompok5',
            'reservasi' => 'api-distribution.kelompok6',
        ];

        $viewName = $viewMap[$result['config']['type']] ?? 'api-distribution.coming-soon';

        return view($viewName, [
            'kelompok_id' => $kelompok,
            'status' => $result['status'],
            'data' => $result['data'] ?? null,
            'error' => $result['error'] ?? null,
            'config' => $result['config'],
            'response_time' => $result['response_time'] ?? null,
            'pageTitle' => $result['config']['name'],
            'params' => $params
        ]);
    }

    /**
     * Display product detail
     */
    public function detail(int $kelompok, string $productId)
    {
        if ($kelompok < 1 || $kelompok > 10) {
            abort(404, 'Kelompok tidak ditemukan');
        }

        $result = $this->apiService->fetchProductDetail($kelompok, $productId);

        if ($result['status'] !== 'online') {
            return redirect()->route('api.show', $kelompok)
                ->with('error', $result['error'] ?? 'Product tidak ditemukan');
        }

        return view('api-distribution.kelompok1-detail', [
            'kelompok_id' => $kelompok,
            'product' => $result['data'],
            'config' => $result['config'],
            'pageTitle' => $result['data']['name'] ?? 'Product Detail'
        ]);
    }

    /**
     * Refresh cache untuk kelompok
     */
    public function refresh(int $kelompok)
    {
        $this->apiService->clearCache($kelompok);

        return redirect()->route('api.show', $kelompok)
            ->with('success', 'Cache berhasil di-refresh');
    }

    /**
     * Get categories untuk filter dropdown
     */
    public function getCategories(int $kelompok)
    {
        $result = $this->apiService->fetchCategories($kelompok);
        return response()->json($result);
    }

    /**
     * Create new product
     */
    public function store(Request $request, int $kelompok)
    {
        // Handle different field structures for each kelompok
        if ($kelompok === 3) {
            // Kelompok 3 - GadgetHouse fields
            $data = $request->only(['product_id', 'product_title', 'product_price', 'product_img1']);
            // Convert price to integer
            if (isset($data['product_price'])) {
                $data['product_price'] = (int)str_replace(['.', ','], '', $data['product_price']);
            }
            $result = $this->apiService->createProduct($kelompok, $data);
        } elseif ($kelompok === 4) {
            // Kelompok 4 - Food & Beverage fields
            $data = $request->only(['name', 'description', 'price', 'category', 'image']);
            // Convert price to float for API compatibility
            if (isset($data['price'])) {
                $data['price'] = (float)str_replace(['.', ','], '', $data['price']);
            }
            // Ensure category is set (default to makanan if not provided)
            if (empty($data['category'])) {
                $data['category'] = 'makanan';
            }
            $result = $this->apiService->createProduct($kelompok, $data);
        } elseif ($kelompok === 5) {
            // Kelompok 5 - Coffee Shop fields
            $productType = $request->input('product_type', 'kopi'); // kopi or nonkopi

            if ($productType === 'kopi') {
                $data = $request->only(['name', 'description', 'category', 'price', 'image']);
                $data['category'] = 'kopi'; // Force category to kopi
                $result = $this->apiService->createKopi($data);
            } else {
                $data = $request->only(['name', 'description', 'category', 'price']);
                $data['category'] = 'nonkopi'; // Force category to nonkopi
                $result = $this->apiService->createNonKopi($data);
            }

            // Convert price to integer for API compatibility
            if (isset($data['price'])) {
                $data['price'] = (int)str_replace(['.', ','], '', $data['price']);
            }
        } elseif ($kelompok === 6) {
            // Kelompok 6 (reservasi) uses different field names
            $data = $request->only(['nama', 'email', 'telepon', 'tanggal', 'jam', 'jumlah_orang', 'catatan']);
            $result = $this->apiService->createProduct($kelompok, $data);
        } else {
            // Default kelompok 1 and others
            $data = $request->only(['code', 'name', 'description', 'modalAwal', 'currentPrice', 'quantity', 'categoryId', 'sizes']);
            $result = $this->apiService->createProduct($kelompok, $data);
        }

        if ($result['status'] === 'success') {
            $message = $kelompok === 6 ? 'Reservasi berhasil ditambahkan' : 'Product berhasil ditambahkan';
            return redirect()->route('api.show', $kelompok)->with('success', $message);
        }

        return redirect()->back()
            ->with('error', $result['error'] ?? 'Gagal menambahkan data');
    }

    /**
     * Update existing product
     */
    public function update(Request $request, int $kelompok, string $productId)
    {
        // Handle different field structures for each kelompok
        if ($kelompok === 3) {
            // Kelompok 3 - GadgetHouse fields
            $data = $request->only(['product_id', 'product_title', 'product_price', 'product_img1']);
            // Convert price to integer
            if (isset($data['product_price'])) {
                $data['product_price'] = (int)str_replace(['.', ','], '', $data['product_price']);
            }
            $result = $this->apiService->updateProduct($kelompok, $productId, $data);
        } elseif ($kelompok === 4) {
            // Kelompok 4 - Food & Beverage fields
            $data = $request->only(['name', 'description', 'price', 'category', 'image']);
            // Convert price to float for API compatibility
            if (isset($data['price'])) {
                $data['price'] = (float)str_replace(['.', ','], '', $data['price']);
            }
            // Preserve category if not being updated
            if (empty($data['category'])) {
                $data['category'] = 'makanan'; // Default fallback
            }
            $result = $this->apiService->updateProduct($kelompok, $productId, $data);
        } elseif ($kelompok === 5) {
            // Kelompok 5 - Coffee Shop fields
            $productType = $request->input('product_type', 'kopi'); // kopi or nonkopi

            if ($productType === 'kopi') {
                $data = $request->only(['name', 'description', 'category', 'price', 'image']);
                $data['category'] = 'kopi'; // Force category to kopi
            } else {
                $data = $request->only(['name', 'description', 'category', 'price']);
                $data['category'] = 'nonkopi'; // Force category to nonkopi
            }

            // Convert price to integer for API compatibility
            if (isset($data['price'])) {
                $data['price'] = (int)str_replace(['.', ','], '', $data['price']);
            }

            $result = $this->apiService->updateKelompok5Product($productId, $data);
        } elseif ($kelompok === 6) {
            // Kelompok 6 (reservasi) uses different field names
            $data = $request->only(['nama', 'email', 'telepon', 'tanggal', 'jam', 'jumlah_orang', 'catatan']);
            $result = $this->apiService->updateProduct($kelompok, $productId, $data);
        } else {
            // Default kelompok 1 and others
            $data = $request->only(['code', 'name', 'description', 'modalAwal', 'currentPrice', 'quantity', 'categoryId', 'sizes']);
            $result = $this->apiService->updateProduct($kelompok, $productId, $data);
        }

        if ($result['status'] === 'success') {
            $message = $kelompok === 6 ? 'Reservasi berhasil diupdate' : 'Product berhasil diupdate';
            return redirect()->route('api.show', $kelompok)->with('success', $message);
        }

        return redirect()->back()
            ->with('error', $result['error'] ?? 'Gagal mengupdate data');
    }

    /**
     * Delete product
     */
    public function destroy(int $kelompok, string $productId)
    {
        // Handle different delete methods for each kelompok
        if ($kelompok === 5) {
            $result = $this->apiService->deleteKelompok5Product($productId);
        } else {
            $result = $this->apiService->deleteProduct($kelompok, $productId);
        }

        if ($result['status'] === 'success') {
            $message = $kelompok === 6 ? 'Reservasi berhasil dihapus' : 'Product berhasil dihapus';
            return redirect()->route('api.show', $kelompok)->with('success', $message);
        }

        return redirect()->back()
            ->with('error', $result['error'] ?? 'Gagal menghapus data');
    }
}
