<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoController extends Controller
{
    public function index()
    {
        return view('demo', ['comptes' => config('demo.comptes')]);
    }

    public function connecter(Request $request, string $role)
    {
        $compte = config("demo.comptes.$role");
        abort_if($compte === null, 404);

        $user = User::where('email', $compte['email'])->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('accueil');
    }
}
