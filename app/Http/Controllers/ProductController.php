<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\ProductCateg;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        return Inertia::render('admin/Products');
    }

    public function indexUser(){
        $categs = ProductCateg::all();
        return Inertia::render('Products', ['categs' => $categs]);
    }

    public function indexSeller(Request $request){
        return Inertia::render('seller/Products');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function getUsersProducts(Request $request){
        $user = Auth::user()->id;
        $search = $request->input('search');

        $query = Product::where('seller_id', $user);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('created_at', 'DESC')->paginate(20)->withQueryString();;
        return Inertia::render('user/Products', ['products' => $products, 'filters' => ['search' => $search]]);
    }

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
