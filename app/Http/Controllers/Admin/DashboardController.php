<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Kita return HTML + Tailwind langsung di controller untuk testing sementara
        return '
        <div style="font-family: sans-serif; padding: 40px; text-align: center;">
            <h1 style="color: #1e293b; margin-bottom: 10px;">Selamat Datang di Dashboard Admin Easily Travel, Daf!</h1>
            <p style="color: #64748b; margin-bottom: 30px;">Route, Middleware, dan Seeder kamu sudah aman 100%.</p>
            
            <form method="POST" action="' . route('logout') . '">
                ' . csrf_field() . '
                <button type="submit" style="background-color: #ef4444; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
                    Logout dari Admin
                </button>
            </form>
        </div>
        ';
    }
}