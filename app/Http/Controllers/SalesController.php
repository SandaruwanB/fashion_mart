<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\SalesLines;
use Illuminate\Support\Facades\Auth;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request){
        $search = $request->input('search');

        $sales = SalesLines::with(['buyer', 'product'])
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->whereHas('product', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
                    })->orWhereHas('buyer', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
                    });
                });
            })
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('admin/Sales', [
            'sales' => $sales,
        ]);
    }

    public function getHistory(Request $request){
        $search = $request->input('search');
        $authUser = Auth::user()->id;

        $sales = SalesLines::with('product')
            ->where('buyer_id', $authUser)
            ->when($search, function ($query, $search) {
                $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('user/Purchases', [
            'sales' => $sales,
        ]);
    }

    public function getCart(){
        $authUser = Auth::user()->id;
        $sales = SalesLines::with(['product'])->where('buyer_id', $authUser)->where('status','!=', 'done')->get();
        return Inertia::render('user/Cart', [
            'cartData' => $sales
        ]);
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
        $buyerId = auth()->id();
        $product = Product::findOrFail($request->product_id);
        $total_price = $product->price * $request->qty;

        SalesLines::create([
            'buyer_id' => $buyerId,
            'product_id' => $request->product_id,
            'status' => 'draft',
            'qty' => $request->qty,
            'unit_price' => $product->price,
            'total_price' => $total_price
        ]);

        return redirect()->back()->with('success', 'cart item successfully added');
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

    public function validateOrders()
    {
        $buyerId = auth()->id();
        $salesLines = SalesLines::with('product')
        ->where('buyer_id', $buyerId)
        ->where('status', '!=', 'done')
        ->get();

        foreach ($salesLines as $line) {
            $product = $line->product;

            if ($product) {
                $product->available_qty = max(0, $product->available_qty - $line->qty);
                $product->sold_qty = ($product->sold_qty ?? 0) + $line->qty;
                $product->save();
            }
            $line->status = 'done';
            $line->save();
        }
        return redirect()->back()->with('success', 'cart item successfully validated');
    }

    public function updateQty(Request $request, string $id)
    {
        $saleOrder = SalesLines::findOrFail($id);

        $saleOrder->update([
            'qty' => $request->qty
        ]);

    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function removeCartItem(string $id)
    {
        $cartItem = SalesLines::findOrFail($id);
        $cartItem->delete();

        return redirect()->back()->with('success', 'cart item successfully removed');
    }
}
