<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\SalesLines;
use App\Models\User;
use App\Models\Testimonials;
use App\Models\ProductCateg;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $totalSellers = User::whereHas('role', function ($query) {
            $query->where('name', 'seller');
        })->count();
        $totalBuyers = User::whereHas('role', function ($query) {
            $query->where('name', 'buyer');
        })->count();
        $totalProducts = Product::count();
        $totalTestimonials = Testimonials::count();
        $totalCategories = ProductCateg::count();
        $totalSalesQty = SalesLines::where('status', 'done')->sum('qty');

        $monthlySales = SalesLines::where('status', 'done')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(total_price) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthlySales = collect($monthlySales);

        $salesData = [];
        for ($i = 1; $i <= 12; $i++) {
            $salesData[] = $monthlySales->get($i, 0);
        }

        $monthlyUsers = User::whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month');
        $monthlyUsers = collect($monthlyUsers);
        $userRegistrationArray = [];
        for ($i = 1; $i <= 12; $i++) {
            $userRegistrationArray[] = $monthlyUsers->get($i, 0);
        }

        return Inertia::render('admin/Dashboard', [
            'totalProducts' => $totalProducts,
            'totalSellers' => $totalSellers,
            'totalBuyers' => $totalBuyers,
            'totalTestimonials' => $totalTestimonials,
            'totalCategories' => $totalCategories,
            'totalSalesQty' => $totalSalesQty,
            'salesArray' => $salesData,
            'userArray' => $userRegistrationArray,
        ]);
    }

    public function indexSeller()
    {
        $sellerId = auth()->id();

        $productIds = Product::where('seller_id', $sellerId)->pluck('id');
        $totalOrders = SalesLines::whereIn('product_id', $productIds)->count();
        $totalEarnings = SalesLines::whereIn('product_id', $productIds)->where('status', 'done')->sum('total_price');
        $monthlySales = SalesLines::whereIn('product_id', $productIds)->where('status', 'done')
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
