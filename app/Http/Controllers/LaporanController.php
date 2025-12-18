<?php
namespace App\Http\Controllers;
use App\Models\Antrian;
use App\Models\Poli;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {
        // Hitung total pasien per poli hari ini
        $stats = Poli::withCount(['antrian' => function($query){
            $query->whereDate('tanggal', Carbon::today());
        }])->get();

        return view('admin.laporan.index', compact('stats'));
    }
}