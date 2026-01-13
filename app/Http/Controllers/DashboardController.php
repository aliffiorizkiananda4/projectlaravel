<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect('/admin');
        }

        if ($role === 'officer') {
            return redirect('/officer');
        }

        return redirect('/user');
    }
}
