<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $popularServices = Service::where('is_popular', true)
            ->orderBy('position')
            ->get();

        return view('pages.home', compact('popularServices'));
    }

    public function services()
    {
        $services = Service::orderBy('position')->get();

        return view('pages.services', compact('services'));
    }

    public function pricing()
    {
        $services = Service::orderBy('position')->get();

        return view('pages.pricing', compact('services'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
