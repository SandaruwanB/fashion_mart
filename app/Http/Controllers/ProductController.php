<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\ProductCateg;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $products = Product::with(['seller:id,name'])->paginate(20);
        return Inertia::render('admin/Products', ['products' => $products]);
    }

    public function indexUser(){
        $categs = ProductCateg::all();
        $products = Product::paginate(15);
        return Inertia::render('Products', ['categs' => $categs, 'products' => $products]);
    }

    public function indexSeller(Request $request){
        $user = Auth::user()->id;
        $products = Product::where('seller_id', $user)->paginate(12);
        return Inertia::render('seller/Products', ['products' => $products]);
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

        $products = $query->orderBy('created_at', 'DESC')->paginate(10)->withQueryString();
        return Inertia::render('user/Products', ['products' => $products, 'filters' => ['search' => $search]]);
    }

    public function create()
    {
        $categs = ProductCateg::all();
        return Inertia::render('seller/forms/Product', ['categs' => $categs]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userId = Auth::user()->id;
        Product::create([
            'name' => $request->name,
            'sub_name' => $request->sub_name,
            'description' => $request->description,
            'available_qty' => $request->available_qty,
            'price' => $request->price,
            'images' => $request->images,
            'categ_id' => $request->categ_id,
            'seller_id' => $userId
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categs = ProductCateg::all();
        $product = Product::findOrFail($id);
        return Inertia::render('seller/forms/Product', ['product' => $product, 'categs' => $categs]);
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
        $product = Product::findOrFail($id);
        $product->update([
            'name' => $request->name,
            'sub_name' => $request->sub_name,
            'description' => $request->description,
            'available_qty' => $request->available_qty,
            'price' => $request->price,
            'images' => $request->images,
            'categ_id' => $request->categ_id
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
    }
}
