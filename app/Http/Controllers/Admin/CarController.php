<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function index()
    {
        return view('admin.cars.index',[
            'cars'=>Car::all()
        ]);
    }

    public function create()
    {
        return view('admin.cars.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required',
            'type'=>'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $data = $request->all();
        if($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            Storage::disk('public')->put('images/car/'.$imageName, file_get_contents($image));
            $data['image'] = $imageName;
        }
        Car::create($data);
        return redirect()->route('car.index')->with('success','Car Added');
    }

    public function edit(Car $car)
    {
        return view('admin.cars.edit',compact('car'));
    }

    public function update(Request $request, int $id)
    {
        $car = Car::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        'type' => 'required|in:most,latest',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if($request->hasFile('image')) {
            if ($car->image && Storage::disk('public')->exists('images/car/'.$car->image)) {
            Storage::disk('public')->delete('images/car/'.$car->image);
            }
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            Storage::disk('public')->put('images/car/'.$imageName, file_get_contents($image));
            $validated['image'] = $imageName;
        }
        $car->update($validated);
        return redirect()->route('car.index')->with('success','Car Updated');
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return back()->with('success','Car Deleted');
    }
}
