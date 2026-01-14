<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function edit()
    {
        $banner = Banner::first();
        return view('admin.banners.index', compact('banner'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);
        $existing = Banner::first();
        if ($request->hasFile('image')) {
            if ($existing && $existing->image && Storage::disk('public')->exists('images/banner/' . $existing->image)) {
                Storage::disk('public')->delete('images/banner/' . $existing->image);
            }
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            Storage::disk('public')->put('images/banner/' . $imageName, file_get_contents($image));
            $data['image'] = $imageName;
        }
        Banner::updateOrCreate(['id' => 1], $data);
        return back()->with('success','Banner Updated Successfully');
    }
}
