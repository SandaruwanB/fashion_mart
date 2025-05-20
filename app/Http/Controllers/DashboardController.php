<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\SalesLines;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        return Inertia::render('admin/Dashboard');
    }

    public function indexSeller()
    {
        $sellerId = auth()->id();

        $productIds = Product::where('seller_id', $sellerId)->pluck('id');
        $totalOrders = SalesLines::whereIn('product_id', $productIds)->count();
        $totalEarnings = SalesLines::whereIn('product_id', $productIds)->sum('total_price');
        $monthlySales = SalesLines::whereIn('product_id', $productIds)
            ->selectRaw('MONTH(created_at) as month, SUM(total_price) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $totalProducts = $productIds->count();

        return Inertia::render('seller/Dashboard', [
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders,
            'totalEarnings' => $totalEarnings,
            'monthlySales' => $monthlySales,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
