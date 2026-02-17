<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function experience()
    {
        return view('pages.experience');
    }

    public function booking()
    {
        return view('pages.booking');
    }

    public function events()
    {
        return view('pages.events');
    }

    public function menu()
    {
        return view('pages.menu');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
