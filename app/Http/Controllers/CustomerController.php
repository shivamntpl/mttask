<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function create()
    {
        return view('frontend.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required',
            'phone'=>'required',
            'email'=>'required|email',
            'address'=>'required',
            'car_type'=>'required|array'
        ]);

        Customer::create([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'email'=>$request->email,
            'address'=>$request->address,
            'car_type'=>implode(',', $request->car_type),
        ]);
        return back()->with('success','Form submitted successfully');
    }
}
