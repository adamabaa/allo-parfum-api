<?php
// app/Http/Controllers/Api/AnalyticsController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductClick;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    // GET /api/analytics
    // POURQUOI admin seulement ?
    // Les stats business ne doivent pas être publiques —
    // un concurrent pourrait savoir quels produits marchent le mieux.
    public function index(): JsonResponse
    {
        // Top 5 produits les plus cliqués
        $topProducts = Product::withCount('clicks')
            ->orderBy('clicks_count', 'desc')
            ->limit(5)
            ->get()
            ->map(fn($p) => [
                'id'          => $p->id,
                'name'        => $p->name,
                'clicks'      => $p->clicks_count,
                'category'    => $p->category,
                'image_url'   => $p->image_url,
            ]);

        // Clics des 7 derniers jours (pour un graphique)
        $clicksPerDay = ProductClick::select(
                DB::raw('DATE(clicked_at) as date'),
                DB::raw('COUNT(*) as total')
            )
            ->where('clicked_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Total clics toutes périodes
        $totalClicks = ProductClick::count();

        return response()->json([
            'success'       => true,
            'top_products'  => $topProducts,
            'clicks_per_day'=> $clicksPerDay,
            'total_clicks'  => $totalClicks,
        ]);
    }
}