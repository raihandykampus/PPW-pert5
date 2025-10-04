<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        //
        $data_buku = Buku::all()->sortBy('id');

        return view('buku.index', compact('data_buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        //
        $buku = new Buku();
        $buku->judul = $request->judul;
        $buku->penulis = $request->penulis;
        $buku->harga = $request->harga;
        $buku->tgl_terbit = $request->tgl_terbit;
        $buku->save();

        return redirect('/buku');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $buku = Buku::find($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, string $id)
    {

        $buku = Buku::findOrFail($id);
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'harga' => 'required|integer',
            'tgl_terbit' => 'required|date',
        ]);

        $buku->judul = $validated['judul'];
        $buku->penulis = $validated['penulis'];
        $buku->harga = $validated['harga'];
        $buku->tgl_terbit = $validated['tgl_terbit'];
        $buku->save();

        if (array_key_exists('failed', $validated) && $validated['failed']()) {
            return redirect('/buku/edit/'.$id)->withErrors($validated)->withInput();
        }

        return redirect('/buku')->with('success', 'Book Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $buku = Buku::find($id);
        $buku->delete();
        return redirect('/buku');
    }
}
