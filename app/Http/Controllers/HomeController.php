<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\DashboardSlide;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $slides = DashboardSlide::where('is_active', '=', true)->get();
        return Inertia::render('Home', ['slides' => $slides]);
    }
}
