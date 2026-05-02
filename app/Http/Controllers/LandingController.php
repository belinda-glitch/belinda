<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $services = \App\Models\Service::orderBy('price', 'asc')->get();
        return view('welcome', compact('services'));
    }

    public function profil()
    {
        return view('profil');
    }

    public function layanan()
    {
        $services = \App\Models\Service::all();
        return view('layanan', compact('services'));
    }

    public function kontak()
    {
        return view('kontak');
    }
}
