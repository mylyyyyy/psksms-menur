<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;

class RekapController extends Controller
{
    public function index()
    {
        // PERBAIKAN: Ganti 'created_at' menjadi 'waktu_daftar'
        $rekap = Antrian::with(['pasien', 'poli'])
                    ->orderBy('tanggal', 'desc')
                    ->orderBy('waktu_daftar', 'desc') 
                    ->get();

        return view('admin.rekap.index', compact('rekap'));
    }
}