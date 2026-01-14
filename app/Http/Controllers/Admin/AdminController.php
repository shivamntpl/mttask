<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Car;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard',[
            'banners'=>Banner::all(),
            'cars'=>Car::all()
        ]);
    }
}
