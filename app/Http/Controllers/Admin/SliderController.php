<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $slides = Slider::orderBy('urutan')->get();

        return view('admin.slider', ['slides' => $slides, 'total_slider' => $slides->count()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:15360',
        ]);

        $file = $request->file('gambar');
        $ext = strtolower((string) $file->getClientOriginalExtension());
        $stem = preg_replace('/[^a-zA-Z0-9_-]+/', '_', (string) pathinfo(basename((string) $file->getClientOriginalName()), PATHINFO_FILENAME));
        $stem = trim($stem ?? '', '_') ?: 'slider';
        $name = time().'_'.$stem.($ext !== '' ? '.'.$ext : '');

        $file->storeAs('uploads/slider', $name, 'public');

        $publicDir = public_path('storage/uploads/slider');
        if (! file_exists($publicDir)) {
            @mkdir($publicDir, 0755, true);
        }
        $srcPath = storage_path('app/public/uploads/slider/'.$name);
        $dstPath = $publicDir.'/'.$name;
        if (file_exists($srcPath) && ! file_exists($dstPath)) {
            @copy($srcPath, $dstPath);
        }

        Slider::create([
            'gambar' => $name,
            'judul' => $request->judul,
            'urutan' => (Slider::max('urutan') ?? 0) + 1,
            'status' => 'aktif',
        ]);

        Cache::forget('home_page_data');

        return redirect()->route('admin.slider.index')->with('success', 'Slide berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        Storage::disk('public')->delete('uploads/slider/'.$slider->gambar);

        $pubPath = public_path('storage/uploads/slider/'.$slider->gambar);
        if (file_exists($pubPath)) {
            @unlink($pubPath);
        }

        $slider->delete();

        Cache::forget('home_page_data');

        return redirect()->route('admin.slider.index')->with('success', 'Slide berhasil dihapus!');
    }
}
