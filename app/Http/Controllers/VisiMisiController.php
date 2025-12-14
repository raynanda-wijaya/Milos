<?php

namespace App\Http\Controllers;

use App\Models\VisiMisi;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class VisiMisiController extends Controller
{
    public function index()
    {
        $data = VisiMisi::all();
        return view('visimisi.index', compact('data'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        return view('visimisi.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        $request->validate([
            'visi' => 'required|string',
            'misi' => 'required|string',
        ]);

        VisiMisi::create($request->only(['visi', 'misi']));
        return redirect()->route('visimisi.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(VisiMisi $visimisi)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        return view('visimisi.edit', compact('visimisi'));
    }

    public function update(Request $request, VisiMisi $visimisi)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        $request->validate([
            'visi' => 'required|string',
            'misi' => 'required|string',
        ]);

        $visimisi->update($request->only(['visi', 'misi']));
        return redirect()->route('visimisi.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(VisiMisi $visimisi)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        $visimisi->delete();
        return redirect()->route('visimisi.index')->with('success', 'Data berhasil dihapus');
    }
}
