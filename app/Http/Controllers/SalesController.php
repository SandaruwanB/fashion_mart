<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\SalesLines;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        return Inertia::render('admin/Sales');
    }

    public function indexSeller(Request $request){
        $sellerId = auth()->id();

        $productIds = Product::where('seller_id', $sellerId)->pluck('id');
        $orders = SalesLines::with(['product', 'buyer'])->whereIn('product_id', $productIds)->where('status', 'done')->orderByDesc('created_at')->paginate(20);
        return Inertia::render('seller/Orders', ['sales' => $orders]);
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
