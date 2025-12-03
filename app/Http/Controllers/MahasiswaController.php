<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
<<<<<<< HEAD
    public function store(Request $request) //insert data
=======
    public function store(Request $request)
>>>>>>> 8acde8d3a6f16fbfd01f6038eeb82589f5fbfdf7
    {
        //
    }

    /**
     * Display the specified resource.
     */
<<<<<<< HEAD
    public function show(string $param1) //melihat detail data
    {
        if($param1=="detail"){
            return view('halaman-mahasiswa-detail');
        }else if ($param1=="profil"){
=======
    public function show(string $param1)
    {
        if($param1 == 'detail'){
            return view('halaman-mahasiswa-detail');
        }else if($param1 == 'profil'){
>>>>>>> 8acde8d3a6f16fbfd01f6038eeb82589f5fbfdf7
            return view('halaman-mahasiswa-profil');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
<<<<<<< HEAD
    public function edit(string $id) //menampilkan form data yang mau diedit
=======
    public function edit(string $id)
>>>>>>> 8acde8d3a6f16fbfd01f6038eeb82589f5fbfdf7
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
<<<<<<< HEAD
    public function update(Request $request, string $id) //Store data ke database, idnyapa, data seperti apa
=======
    public function update(Request $request, string $id)
>>>>>>> 8acde8d3a6f16fbfd01f6038eeb82589f5fbfdf7
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
<<<<<<< HEAD
    public function destroy(string $id) //menghapus, id berapa yag mau dihapus
=======
    public function destroy(string $id)
>>>>>>> 8acde8d3a6f16fbfd01f6038eeb82589f5fbfdf7
    {
        //
    }
}
