<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ConnexionController extends Controller
{
    public function afficher()
    {
        return view('auth.login');
    }
    public function connecter(Request $request)
    {
        $identifiants = $request->validate(
            [
                'email' => 'required|email',
                'password' => 'required',
            ],
            [
                'email.required' => 'Email obligatoire',
                'email.email' => 'Email non conforme',
                'password.required' => 'Mot de passe obligatoire'
            ]
        );
        if (Auth::attempt($identifiants)) {
            $request->session()->regenerate();
            return redirect()->intended(route('produits.index'));
        }
        return back()
            ->withErrors(['email' => 'Email ou mot de passe incorrect.'])
            ->onlyInput('email');
    }
    public function deconnecter(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
