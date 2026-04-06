<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voyage;
use App\Models\Commande;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function show()
    {
        return view('cart');
    }

    public function add(Request $request)
    {
        $voyage = Voyage::findOrFail($request->voyage_id);
        $cart = session()->get('cart', []);

        $qteToAdd = max(1, (int) $request->input('qte', 1));

        if (isset($cart[$voyage->id])) {
            $cart[$voyage->id]['qte'] += $qteToAdd;
        } else {
            $cart[$voyage->id] = [
                "code_voyage" => $voyage->code_voyage,
                "prix" => $voyage->prixVoyage,
                "qte" => $qteToAdd,
                "villeDepart" => $voyage->villeDepart,
                "villeDarrivee" => $voyage->villeDarrivee
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.show')->with('success', 'Billet ajouté au panier !');
    }

    public function update(Request $request)
    {
        $newQte = (int) $request->input('qte', 0);
        
        if ($request->id && $newQte > 0) {
            $cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                $cart[$request->id]["qte"] = $newQte;
                session()->put('cart', $cart);
                return redirect()->back()->with('success', 'Quantité mise à jour !');
            }
        }
        
        return redirect()->back()->with('error', 'Quantité invalide !');
    }

    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
                return redirect()->back()->with('success', 'Billet supprimé de votre panier !');
            }
        }
        return redirect()->back();
    }

    public function showVoyageurs()
    {
        if (!session()->has('cart') || count(session('cart')) == 0) {
            return redirect()->route('welcome')->with('error', 'Votre panier est vide.');
        }
        return view('voyageurs');
    }

    public function storeCommande(Request $request)
    {
        $cart = session()->get('cart');
        if (!$cart || count($cart) == 0) {
            return redirect()->route('welcome')->with('error', 'Votre panier est vide.');
        }

        try {
            $commandeId = DB::transaction(function () use ($cart) {
                // To avoid breaking on an empty database without auth, we fetch the first user 
                // or create a default guest profile if it doesn't exist.
                $user = \App\Models\User::first();
                if (!$user) {
                    $user = \App\Models\User::create([
                        'name' => 'Client Par Défaut',
                        'email' => 'client_' . uniqid() . '@oncf.ma',
                        'password' => bcrypt('password123')
                    ]);
                }

                $commande = Commande::create([
                    'id_client' => $user->id,
                    'date_comm' => now(),
                ]);

                foreach ($cart as $voyageId => $details) {
                    $commande->voyages()->attach($voyageId, ['qte' => $details['qte']]);
                }
                
                return $commande->id; 
            });

            session()->forget('cart');
            
            return redirect()->route('checkout.success', ['id' => $commandeId])
                             ->with('success', 'Commande validée avec succès !');
                             
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors du traitement de la commande : ' . $e->getMessage());
        }
    }

    public function success($id)
    {
        // Fail gracefully if someone manually types a wrong ID
        $commande = Commande::with(['voyages', 'client'])->findOrFail($id);
        
        return view('success', compact('commande'));
    }
}
