<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\ServiceType;

class HomeController extends Controller
{
    public function index()
    {
        $serviceTypes = ServiceType::where('is_active', true)->get();
        $countries = Country::where('is_active', true)
                          ->where('type', 'international')
                          ->get();
        
        return view('home', compact('serviceTypes', 'countries'));
    }

    public function tracking()
    {
        return view('tracking');
    }

    public function contact()
    {
        return view('contact');
    }

    public function about()
    {
        return view('about');
    }
}