<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {        
        return view('backend.pages.dashboard.index', [
            'title' => 'Dashboard',
        ]);
    }

    public function portofolio(): View
    {
        notify()->success('Selamat datang di halaman management portofolio!', 'Halo Admin');
        
        return view('backend.pages.portofolio.index', [
            'title' => 'Portofolio',
        ]);
    }

    public function login(): View
    {        
        return view('backend.pages.auth.login', [
            'title' => 'Login',
        ]);
    }
}
