<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('name')->paginate(10);
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        User::create($request->validated());

        return redirect()->route('users.index')->with('succes', 'Compte créé avec succès.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $donnees = $request->validated();

        if (blank($donnees['password'] ?? null)) {
            unset($donnees['password']);
        }

        if ($user->is(Auth::user())) {
            unset($donnees['role']);
        }

        $user->update($donnees);

        return redirect()->route('users.index')->with('succes', 'Compte modifié avec succès.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->is(Auth::user())) {
            return back()->with('erreur', 'Tu ne peux pas supprimer ton propre compte.');
        }

        if ($user->mouvements()->exists()) {
            return back()->with('erreur', 'Impossible de supprimer un compte qui a enregistré des mouvements.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('succes', 'Compte supprimé avec succès.');
    }
}
