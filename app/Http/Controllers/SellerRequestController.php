<?php

namespace App\Http\Controllers;

use App\Models\SellerRequest;
use App\Models\Roles;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SellerRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $requests = SellerRequest::with('buyer')
            ->when($search, function ($query, $search) {
                $query->where('nic', 'like', '%' . $search . '%')
                    ->orWhere('contact', 'like', '%' . $search . '%')
                    ->orWhere('address', 'like', '%' . $search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/UserRequests', [
            'requests' => $requests
        ]);
    }

    public function approve(string $id)
    {
        $role = Roles::where('name', 'seller')->first(); // use first() not get()

        if (!$role) {
            abort(404, 'Seller role not found');
        }

        $request = SellerRequest::findOrFail($id);
        $request->update([
            'status' => true,
        ]);

        $user = User::findOrFail($request->buyer_id);
        $user->update([
            'role_id' => $role->id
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
            'status' => false,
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
    public function destroy(string $id)
    {
        $request = SellerRequest::findOrFail($id);
        $request->delete();
    }
}
