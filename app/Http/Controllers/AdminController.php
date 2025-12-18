<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // 1. Ambil Antrian yang sedang 'dipanggil' (Pasien Aktif)
        $current = Antrian::with('poli', 'pasien')
                    ->whereDate('tanggal', $today)
                    ->where('status', 'dipanggil')
                    ->first();

        // 2. Ambil List Antrian yang masih 'menunggu'
        $waiting = Antrian::with('poli', 'pasien')
                    ->whereDate('tanggal', $today)
                    ->where('status', 'menunggu')
                    ->orderBy('nomor_antrian', 'asc')
                    ->get();

        // 3. Statistik Sederhana
        $total   = Antrian::whereDate('tanggal', $today)->count();
        $sisa    = Antrian::whereDate('tanggal', $today)->where('status', 'menunggu')->count();
        $selesai = Antrian::whereDate('tanggal', $today)->where('status', 'selesai')->count();

        return view('admin.dashboard', compact('current', 'waiting', 'total', 'sisa', 'selesai'));
    }

    public function panggil($id)
    {
        // Set semua yang statusnya 'dipanggil' jadi 'selesai' dulu (agar tidak ada 2 pasien aktif)
        Antrian::where('status', 'dipanggil')->whereDate('tanggal', Carbon::today())->update(['status' => 'selesai']);

        // Set pasien baru jadi 'dipanggil'
        $antrian = Antrian::findOrFail($id);
        $antrian->update(['status' => 'dipanggil', 'waktu_panggil' => now()]);

        return redirect()->back()->with('success', 'Memanggil nomor ' . $antrian->nomor_antrian);
    }

    public function selesai($id)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->update(['status' => 'selesai']);
        return redirect()->back()->with('success', 'Antrian selesai.');
    }

    public function lewati($id)
    {
        // Fitur tambahan: Jika pasien dipanggil 3x tidak datang, klik lewati
        $antrian = Antrian::findOrFail($id);
        $antrian->update(['status' => 'batal']); // Atau status khusus 'dilewati'
        return redirect()->back()->with('warning', 'Antrian dilewati.');
    }
}