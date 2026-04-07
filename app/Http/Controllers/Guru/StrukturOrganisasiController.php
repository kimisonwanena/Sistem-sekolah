<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;

class StrukturOrganisasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $strukturOrganisasis = StrukturOrganisasi::orderBy('kategori')->orderBy('urutan')->get();
        return view('guru.struktur_organisasi.index', compact('strukturOrganisasis'));
    }

    /**
     * Display the specified resource.
     */
    public function show(StrukturOrganisasi $strukturOrganisasi)
    {
        return view('guru.struktur_organisasi.show', compact('strukturOrganisasi'));
    }
}

