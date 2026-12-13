<?php

namespace App\Http\Controllers;

use App\Models\Mouvement;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        //on verifie que l'utilisateur a acces a la page
        abort_unless(in_array(Auth::user()->role, ['gerant', 'admin']), 403);

        $totalProduits = Produit::count();
        $enRupture = Produit::where('stock', '<=', 0)->count();
        $aRecommander = Produit::whereColumn('stock', '<=', 'seuil_alerte')
            ->orderBy('stock')
            ->get();

        $derniersMouvements = Mouvement::with(['produit', 'user'])
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact('totalProduits', 'enRupture', 'aRecommander', 'derniersMouvements'));
    }
}
