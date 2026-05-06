<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Interior;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {

            if (!auth()->check() || auth()->user()->role !== 'admin') {
                abort(403);
            }

            return $next($request);
        });
    }

    public function index()
    {
        $interiors = Interior::all();
        return view('admin.index', compact('interiors'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        Interior::create([
            'title' => $request->title,
            'image' => $request->image,
            'area' => $request->area,
            'rooms' => $request->rooms,
            'type' => $request->type,
            'description' => $request->description,
        ]);

        return redirect('/admin')->with('success', 'Добавлено');
    }

    public function delete($id)
    {
        Interior::findOrFail($id)->delete();
        return back();
    }

    public function edit($id)
    {
        $interior = Interior::findOrFail($id);
        return view('admin.edit', compact('interior'));
    }

    public function update(Request $request, $id)
    {
        $interior = Interior::findOrFail($id);

        $interior->update([
            'title' => $request->title,
            'image' => $request->image,
            'area' => $request->area,
            'rooms' => $request->rooms,
            'type' => $request->type,
            'description' => $request->description,
        ]);

        return redirect('/admin')->with('success', 'Обновлено');
    }
}