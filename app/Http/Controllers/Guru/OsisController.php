<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Osis;
use App\Models\Mpk;
use Illuminate\Http\Request;

class OsisController extends Controller
{
    /**
     * Display a listing of OSIS and MPK data for Guru.
     */
    public function index()
    {
        $osis = Osis::where('status', 'aktif')->orderBy('kategori')->orderBy('urutan')->get();
        $mpk = Mpk::where('status', 'aktif')->orderBy('urutan')->get();
        
        return view('guru.osis.index', compact('osis', 'mpk'));
    }
}
