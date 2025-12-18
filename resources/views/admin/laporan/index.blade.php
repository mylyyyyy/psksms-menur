@extends('layouts.admin')
@section('title', 'Laporan Kunjungan Hari Ini')
  <link rel="shortcut icon" href="{{ asset('img/logo.png') }}" type="image/png">
@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
    <h3 class="font-bold text-slate-800 mb-6">Statistik Kunjungan per Poli</h3>
    <div class="space-y-4">
        @foreach($stats as $s)
        <div>
            <div class="flex justify-between mb-1">
                <span class="text-sm font-medium text-slate-700">{{ $s->nama_poli }}</span>
                <span class="text-sm font-bold text-slate-900">{{ $s->antrian_count }} Pasien</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2.5">
                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $s->antrian_count * 5 }}%"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection