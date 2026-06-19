<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    /**
     * Display the home page
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Jika admin mencoba akses home, redirect ke dashboard admin
        if (Session::has('role') && Session::get('role') === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        
        return view('user.home');
    }
}