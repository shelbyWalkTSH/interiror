<?php

namespace App\Http\Controllers;

use App\Models\Interior;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Cart;

class InteriorController extends Controller
{
    public function index(Request $request)
    {
        $query = Interior::query();

        // фильтр по комнатам
        if ($request->rooms) {
            $query->where('rooms', $request->rooms);
        }

        // фильтр по типу
        if ($request->type) {
            $query->where('type', $request->type);
        }

        // фильтр по площади
        if ($request->area) {
            if ($request->area == 'small') {
                $query->where('area', '<=', 50);
            }

            if ($request->area == 'medium') {
                $query->whereBetween('area', [50, 100]);
            }

            if ($request->area == 'large') {
                $query->where('area', '>=', 100);
            }
        }

        $interiors = $query->get();

        return view('home', compact('interiors'));
    }

    public function show($id)
    {
        $interior = Interior::findOrFail($id);
        return view('interior', compact('interior'));
    }

    // 🛒 ДОБАВИТЬ В СОХРАНЁННОЕ
    public function addToCart($id)
{
    Cart::firstOrCreate([
        'user_id' => auth()->id(),
        'interior_id' => $id
    ]);

    return back();
}
    // 📦 СТРАНИЦА СОХРАНЁННОГО
    public function cart()
{
    $items = Cart::where('user_id', auth()->id())
        ->with('interior')
        ->get()
        ->pluck('interior');

    return view('cart', compact('items'));
}}