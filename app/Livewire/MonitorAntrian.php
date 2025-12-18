<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\Antrian; // Pastikan Model Antrian sudah ada

class MonitorAntrian extends Component
{
    public function render()
    {
        // Ambil antrian yang sedang dipanggil
        // Kita pakai Model saja biar lebih rapi daripada raw query
        $antrianSekarang = Antrian::with(['pasien', 'poli'])
                            ->where('status', 'dipanggil')
                            ->whereDate('tanggal', now())
                            ->first();

        // Ambil 5 antrian berikutnya yang statusnya menunggu
        $antrianBerikutnya = Antrian::with(['pasien', 'poli'])
                            ->where('status', 'menunggu')
                            ->whereDate('tanggal', now())
                            ->orderBy('nomor_antrian', 'asc')
                            ->limit(5)
                            ->get();

        return view('livewire.monitor-antrian', [
            'current' => $antrianSekarang,
            'next' => $antrianBerikutnya
        ]);
    }
}