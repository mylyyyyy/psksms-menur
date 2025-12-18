<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Poli;
use App\Models\Antrian;
use App\Models\Pasien;
use Carbon\Carbon;

class AntrianController extends Controller
{
    public function index()
    {
        // Ambil semua data poli untuk ditampilkan di tombol pilihan
        $poli = Poli::all();
        return view('kiosk.index', compact('poli'));
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'nik' => 'required|numeric|digits_between:10,20',
            'id_poli' => 'required',
        ]);

        // 2. Cek Pasien (Simulasi: Jika NIK belum ada, buat baru otomatis)
        // Di sistem nyata, ini harusnya cek ke database BPJS/SIMRS
        $pasien = Pasien::firstOrCreate(
            ['nik' => $request->nik],
            [
                'nama' => 'Pasien Baru (' . substr($request->nik, -4) . ')',
                'alamat' => 'Alamat belum diupdate',
                'jenis_kelamin' => 'L', // Default sementara
                'no_hp' => '08123456789'
            ]
        );

        // 3. Ambil Kode Poli (Misal: Poli Umum = A, Gigi = B)
        // Kita buat manual array mapping kode biar gampang
        $kodePoli = [
            1 => 'A', // Umum
            2 => 'B', // Gigi
            3 => 'C', // Anak
            4 => 'D', // KIA
            5 => 'E', // Lansia
        ];
        
        $kode = $kodePoli[$request->id_poli] ?? 'X'; // Default X jika tidak ketemu

        // 4. Hitung Nomor Antrian Hari Ini
        $today = Carbon::today();
        $count = Antrian::where('id_poli', $request->id_poli)
                        ->whereDate('tanggal', $today)
                        ->count();
        
        $nomorUrut = $count + 1;
        // Format Nomor: A-001, B-012, dst
        // $finalNomor = $kode . '-' . sprintf("%03d", $nomorUrut); 
        // Karena database kamu tipe datanya INT untuk nomor_antrian, kita simpan angka saja dulu
        
        // 5. Simpan ke Database
        Antrian::create([
            'id_pasien' => $pasien->id_pasien,
            'id_poli' => $request->id_poli,
            'tanggal' => $today,
            'nomor_antrian' => $nomorUrut,
            'status' => 'menunggu',
            'waktu_daftar' => now(),
        ]);

        // Kirim pesan sukses ke halaman
        return redirect()->route('home')->with('success', $nomorUrut)->with('nama_poli', $request->id_poli);
    }
}