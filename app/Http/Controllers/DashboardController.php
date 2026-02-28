<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the appropriate dashboard based on user role
     */
    public function index()
    {
        $user = Auth::user();
        
        return match($user->role) {
            'admin' => view('dashboards.admin'),
            'cashier' => view('dashboards.cashier'),
            'staff' => view('dashboards.staff'),
            'manager' => view('dashboards.admin'),
            default => view('dashboard'),
        };
    }
}
