<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Car;
class FrontendController extends Controller
{
    public function index()
    {
        $data['banners'] = Banner::first();
        $data['mostCars'] = Car::where('type','most')->get();
        $data['latestCars'] = Car::where('type','latest')->get();
        return view('frontend.home')->with($data);
    }
}
