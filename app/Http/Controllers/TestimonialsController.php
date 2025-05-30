<?php

namespace App\Http\Controllers;

use App\Models\Testimonials;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TestimonialsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $testimonials = Testimonials::with('user')
            ->when($search, function ($query, $search) {
                $query->where('comment', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
                    });
            })
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('admin/Testimonials', [
            'testimonials' => $testimonials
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

    public function enable(string $id)
    {
        $testimonial = Testimonials::findOrFail($id);
        $testimonial->update([
            'is_approved' => true
        ]);
        return redirect()->back()->with('success', 'Testimonial successfully updated');
    }

    public function disable(string $id)
    {
        $testimonial = Testimonials::findOrFail($id);
        $testimonial->update([
            'is_approved' => false
        ]);
        return redirect()->back()->with('success', 'Testimonial successfully updated');
    }

    /**
     * Display the specified resource.
     */
    public function show(Testimonials $testimonials)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testimonials $testimonials)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Testimonials $testimonials)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $testimonial = Testimonials::findOrFail($id);
        $testimonial->delete();

        return redirect()->back()->with('success', 'Testimonial successfully removed');
    }
}
