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
    public function show(int $kelompok)
    {
        // Validate kelompok ID
        if ($kelompok < 1 || $kelompok > 10) {
            abort(404, 'Kelompok tidak ditemukan');
        }

        $result = $this->apiService->fetchKelompokData($kelompok);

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
            'gadgets' => 'api-distribution.kelompok3',
            'food_beverage' => 'api-distribution.kelompok4',
        ];

        $viewName = $viewMap[$result['config']['type']] ?? 'api-distribution.coming-soon';

        return view($viewName, [
            'kelompok_id' => $kelompok,
            'status' => $result['status'],
            'data' => $result['data'] ?? null,
            'error' => $result['error'] ?? null,
            'config' => $result['config'],
            'response_time' => $result['response_time'] ?? null,
            'pageTitle' => $result['config']['name']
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
}
