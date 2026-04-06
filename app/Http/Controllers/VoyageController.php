<?php

namespace App\Http\Controllers;

use App\Models\Voyage;
use Illuminate\Http\Request;

class VoyageController extends Controller
{
    /**
     * Display the initial search form with unique city lists. [cite: 245]
     */
    public function formRecherche()
    {
        // Pluck unique cities to fill the select dropdowns [cite: 248-249]
        $villesDepart = Voyage::distinct()->pluck('villeDepart');
        $villesArrivee = Voyage::distinct()->pluck('villeDarrivee');

        return view('rechercher', compact('villesDepart', 'villesArrivee')); 
    }

    /**
     * Process the search inputs and return matching trips. [cite: 251-252]
     */
    public function resultatRecherche(Request $request)
    {
        $vd = $request->ville_depart; 
        $va = $request->ville_arrivee; 

        // Re-fetch cities so the dropdowns stay populated on the results page [cite: 255-257]
        $villesDepart = Voyage::distinct()->pluck('villeDepart');
        $villesArrivee = Voyage::distinct()->pluck('villeDarrivee');

        // Filter voyages based on user selection [cite: 258-260]
        $voyages = Voyage::where('villeDepart', $vd)
                         ->where('villeDarrivee', $va)
                         ->get();

        return view('rechercher', compact('voyages', 'villesDepart', 'villesArrivee', 'vd', 'va')); 
    }
}