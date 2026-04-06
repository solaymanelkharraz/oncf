<?php

use App\Models\Voyage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| URL will be: http://127.0.0.1:8000/api/voyages
*/

Route::get('/voyages', function () {
    // Return all trips as JSON for the React frontend
    return Voyage::all();
});

// Search route for React (e.g., /api/search?from=Tanger&to=Rabat)
Route::get('/search', function (Request $request) {
    $from = $request->query('from');
    $to = $request->query('to');

    return Voyage::where('villeDepart', $from)
                  ->where('villeDarrivee', $to)
                  ->get();
});