<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use App\Models\DashboardSlide;
use Illuminate\Http\Request;

class DashboardSlideController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $slides = DashboardSlide::all();
        return Inertia::render('admin/Slider', ['slides' => $slides]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('admin/forms/Slider');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required',
            'heading' => 'required',
            'sub_title' => 'required'
        ]);

        DashboardSlide::create([
            'image' => $request->image,
            'heading' => $request->heading,
            'sub_title' => $request->sub_title
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(DashboardSlide $dashboardSlide)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DashboardSlide $dashboardSlide)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DashboardSlide $dashboardSlide)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DashboardSlide $dashboardSlide)
    {
        //
    }
}
