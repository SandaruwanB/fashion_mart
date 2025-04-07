<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\ProductCateg;
use Inertia\Inertia;

class ProductCategController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $categories = ProductCateg::orderBy('created_at', 'DESC')->paginate(12);
        return Inertia::render('admin/ProductCategory', ['categs' => $categories]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categ = [];
        return Inertia::render('admin/forms/ProductCategory', ['categ' => $categ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
            'name' => 'required',
            'type' => 'required'
        ]);

        ProductCateg::create([
            'image' => $request->image,
            'name' => $request->name,
            'type' => $request->type
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categ = ProductCateg::findOrFail($id);
        return Inertia::render('admin/forms/ProductCategory', ['categ' => $categ]);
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
        $categ = ProductCateg::findOrFail($id);
        $categ->update([
            'image' => $request->image,
            'name' => $request->name,
            'type' => $request->type
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categ = ProductCateg::findOrFail($id);
        $categ->delete();
    }
}
