<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        // Middleware para proteger las rutas
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // Métodos como showLoginForm(), login(), logout(), etc.
}
