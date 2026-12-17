<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $slides = Slider::where('status', 'aktif')
            ->orderBy('urutan')
            ->limit(6)
            ->get()
            ->filter(fn (Slider $slide): bool => $slide->resolveImageUrl() !== null)
            ->values();

        return view('public.home', compact('slides'));
    }
}
