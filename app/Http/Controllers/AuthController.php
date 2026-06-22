<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Verificamos credenciales fijas
        if ($request->username === 'admin_vet' && $request->password === '12345678') {
            session(['es_admin' => true]);
            return redirect('/dashboard');
        }

        return back()->withErrors(['username' => 'Usuario o contraseña incorrectos.']);
    }
}
