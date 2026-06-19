<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('admin.dashboard');
    }

    public function petugas()
    {
        return view('petugas.dashboard');
    }

    public function masyarakat()
    {
        return view('masyarakat.dashboard');
    }
}