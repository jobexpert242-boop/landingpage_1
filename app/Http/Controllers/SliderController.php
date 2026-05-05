<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SliderController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Products/Slider', [
            'sliders' => Slider::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        foreach ($request->file('images') as $image) {
            $path = $image->store('images/slider', 'public');

            Slider::create([
                'image' => $path
            ]);
        }

        return back()->with('status', 'Images Uploaded');
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);

        if ($slider->image && Storage::disk('public')->exists($slider->image)) {
            Storage::disk('public')->delete($slider->image);
        }

        $slider->delete();

        return back()->with('status', 'Image Deleted');
    }
}
