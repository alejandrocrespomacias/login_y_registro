<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            // Si es admin, mostrar lista de usuarios
            $usuarios = User::all();
            return view('dashboard.admin', compact('usuarios'));
        } else {
            // Si es usuario normal, mostrar su información
            return view('dashboard.user', compact('user'));
        }
    }
}