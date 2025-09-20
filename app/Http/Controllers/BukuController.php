<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index(){
    //     //
    //     // $data_buku = Buku::all()->sortBy('id');
    //     // $data_buku = Buku::all()->take(5)->get();
    //     $data_buku = Buku::orderByDesc('tgl_terbit')->take(5)->get();
        
        
    //     return view('buku.index', compact('data_buku'));
    // }


// public function index(Request $request)
// {
//     // Mengambil semua nama penulis unik untuk dropdown
//     $authors = Buku::distinct()->pluck('penulis');

//     // Query dasar
//     $query = Buku::query();

//     // Jika ada penulis yang dipilih dari dropdown
//     if ($request->has('penulis') && $request->penulis != '') {
//         $query->where('penulis', $request->penulis);
//     }

//     $data_buku = $query->get();

//     return view('buku.index', [
//         'data_buku' => $data_buku,
//         'authors' => $authors,
//         'selected_author' => $request->penulis
//     ]);
// }

    // public function index() 
    // {
    //     $data_buku = Buku::all();

    //     // Menghitung statistik
    //     $total_buku = Buku::count();
    //     $total_harga = Buku::sum('harga');
    //     $harga_tertinggi = Buku::max('harga');
    //     $harga_terendah = Buku::min('harga');

    //     return view('buku.index', compact(
    //         'data_buku', 
    //         'total_buku', 
    //         'total_harga', 
    //         'harga_tertinggi', 
    //         'harga_terendah'
    //     ));
    // }

public function index(Request $request)
{
    $search_query = $request->input('search');
    
    $query = Buku::query();

    if ($search_query) {
        $query->where('judul', 'like', '%' . $search_query . '%');
    }

    $data_buku = $query->get();

    return view('buku.index', [
        'data_buku' => $data_buku,
        'search_query' => $search_query
    ]);
}


    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
