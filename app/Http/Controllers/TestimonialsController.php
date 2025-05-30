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
    public function index()
    {
        $testimonials = Testimonials::with(['user'])->paginate(20);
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
