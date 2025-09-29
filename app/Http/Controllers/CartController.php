<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $workId => $item) {
            $work = Work::find($workId);
            if ($work && $work->status === 'published') {
                $cartItems[] = [
                    'work' => $work,
                    'quantity' => 1, // Pour le moment, 1 par œuvre
                    'price' => $work->price,
                ];
                $total += $work->price;
            }
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Work $work)
    {
        // Vérifier que l'œuvre est publiée
        if ($work->status !== 'published') {
            return back()->with('error', 'Cette œuvre n\'est pas disponible.');
        }

        // Vérifier que l'utilisateur n'a pas déjà acheté cette œuvre
        if (auth()->check() && auth()->user()->hasPurchased($work)) {
            return back()->with('error', 'Vous avez déjà acheté cette œuvre.');
        }

        $cart = session('cart', []);

        // Vérifier si l'œuvre est déjà dans le panier
        if (isset($cart[$work->id])) {
            return back()->with('info', 'Cette œuvre est déjà dans votre panier.');
        }

        // Ajouter au panier
        $cart[$work->id] = [
            'work_id' => $work->id,
            'title' => $work->title,
            'price' => $work->price,
            'cover' => $work->cover_image,
            'artist' => $work->artist->stage_name ?? $work->artist->user->name,
            'added_at' => now(),
        ];

        session(['cart' => $cart]);

        return back()->with('success', 'Œuvre ajoutée au panier !');
    }

    public function remove(Request $request, $workId)
    {
        $cart = session('cart', []);

        if (isset($cart[$workId])) {
            unset($cart[$workId]);
            session(['cart' => $cart]);
        }

        return back()->with('success', 'Œuvre retirée du panier.');
    }

    public function clear(Request $request)
    {
        session()->forget('cart');
        return back()->with('success', 'Panier vidé.');
    }

    public function count(Request $request)
    {
        $cart = session('cart', []);
        return response()->json(['count' => count($cart)]);
    }
}