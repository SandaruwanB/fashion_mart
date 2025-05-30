<?php

namespace App\Http\Controllers;

use App\Models\SellerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        $buyerId = auth()->id();

        $request->validate([
            'nic' => 'required',
            'contact' => 'required',
            'address' => 'required',
        ]);
        SellerRequest::create([
            'nic' => $request->nic,
            'contact' => $request->contact,
            'address' => $request->address,
            'buyer_id' => $buyerId
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(SellerRequest $sellerRequest)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SellerRequest $sellerRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SellerRequest $sellerRequest)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SellerRequest $sellerRequest)
    {
        //
    }
}
