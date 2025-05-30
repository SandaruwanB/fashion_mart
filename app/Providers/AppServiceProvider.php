<?php

namespace App\Providers;
use App\Models\SalesLines;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Inertia::share([
            'cartItems' => function () {
                if (!Auth::check()) {
                    return [];
                }

                return SalesLines::with('product')
                    ->where('buyer_id', Auth::id())
                    ->where('status', '!=', 'done')
                    ->get()
                    ->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'name' => $item->product->name ?? 'Unknown Product',
                            'image' => $item->product->images[0] ?? null,
                            'qty' => $item->qty,
                            'price' => $item->product->price ?? 0,
                        ];
                    });
            },
        ]);
    }
}
