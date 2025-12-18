<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Puskesmas Menur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="container mx-auto px-6 py-3 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <img src="{{ asset('img/surabaya.png') }}" alt="SBY" class="h-10 w-auto">
                <div class="h-8 w-px bg-slate-200"></div>
                <img src="{{ asset('img/logo.png') }}" alt="Puskesmas" class="h-10 w-10">
                <div class="hidden md:block">
                    <h1 class="font-bold text-slate-800 leading-none">Dashboard Petugas</h1>
                    <p class="text-xs text-slate-500 uppercase tracking-wide">Puskesmas Menur</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->nama ?? 'Admin' }}</p>
                    <p class="text-xs text-green-600">● Online</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-100 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-8 flex-1">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm">Total Antrian</p>
                    <h3 class="text-3xl font-bold text-slate-800">{{ $total }}</h3>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">📊</div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm">Sisa Menunggu</p>
                    <h3 class="text-3xl font-bold text-orange-600">{{ $sisa }}</h3>
                </div>
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-xl">⏳</div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm">Sudah Selesai</p>
                    <h3 class="text-3xl font-bold text-green-600">{{ $selesai }}</h3>
                </div>
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-xl">✅</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white rounded-3xl shadow-lg border border-slate-100 overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-500 to-emerald-500"></div>
                    
                    <div class="p-8 text-center">
                        <h2 class="text-slate-400 font-medium uppercase tracking-widest mb-4">Sedang Dilayani</h2>
                        
                        @if($current)
                            <div class="text-8xl font-bold text-slate-800 mb-2 font-mono tracking-tighter">
                                {{ $current->nomor_antrian }}
                            </div>
                            <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-bold mb-6">
                                {{ $current->poli->nama_poli }}
                            </div>
                            
                            <div class="bg-slate-50 rounded-xl p-6 mb-8 mx-auto max-w-lg border border-slate-100">
                                <p class="text-slate-500 text-sm mb-1">Nama Pasien</p>
                                <p class="text-2xl font-semibold text-slate-800">{{ $current->pasien->nama }}</p>
                                <div class="flex justify-center gap-4 mt-2 text-sm text-slate-500">
                                    <span>NIK: {{ $current->pasien->nik }}</span>
                                    <span>•</span>
                                    <span>{{ $current->pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <form action="{{ route('admin.panggil', $current->id_antrian) }}" method="POST">
                                    @csrf
                                    <button class="w-full py-4 bg-yellow-100 text-yellow-700 rounded-xl font-bold hover:bg-yellow-200 transition flex items-center justify-center gap-2">
                                        📢 Panggil Ulang
                                    </button>
                                </form>
                                <form action="{{ route('admin.selesai', $current->id_antrian) }}" method="POST">
                                    @csrf
                                    <button class="w-full py-4 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition flex items-center justify-center gap-2">
                                        ✅ Selesaikan
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="py-12">
                                <div class="text-6xl mb-4">☕</div>
                                <h3 class="text-xl font-semibold text-slate-800">Tidak ada pasien aktif</h3>
                                <p class="text-slate-500">Silakan panggil antrian berikutnya dari daftar tunggu.</p>
                            </div>
                        @endif
                    </div>
                </div>

                @if($current)
                <div class="bg-red-50 border border-red-100 p-4 rounded-xl flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-red-800">Pasien Tidak Muncul?</h4>
                        <p class="text-xs text-red-600">Klik tombol ini jika pasien dipanggil 3x tidak datang.</p>
                    </div>
                    <form action="{{ route('admin.lewati', $current->id_antrian) }}" method="POST">
                        @csrf
                        <button class="px-4 py-2 bg-white border border-red-200 text-red-600 rounded-lg text-sm font-bold hover:bg-red-600 hover:text-white transition">
                            Lewati Pasien 🚫
                        </button>
                    </form>
                </div>
                @endif
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 flex flex-col h-[600px]">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50 rounded-t-3xl">
                    <h3 class="font-bold text-slate-800">Antrian Berikutnya</h3>
                    <span class="px-3 py-1 bg-blue-600 text-white text-xs rounded-full font-bold">{{ $waiting->count() }}</span>
                </div>

                <div class="flex-1 overflow-y-auto p-4 space-y-3">
                    @forelse($waiting as $item)
                        <div class="group bg-white border border-slate-100 p-4 rounded-xl hover:border-blue-400 hover:shadow-md transition-all cursor-pointer flex justify-between items-center relative overflow-hidden">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500 opacity-0 group-hover:opacity-100 transition"></div>
                            
                            <div>
                                <span class="text-2xl font-bold text-slate-800 font-mono">{{ $item->nomor_antrian }}</span>
                                <div class="text-xs text-slate-500 mt-1">{{ $item->poli->nama_poli }}</div>
                                <div class="text-sm font-semibold text-slate-700 truncate w-32">{{ $item->pasien->nama }}</div>
                            </div>

                            <form action="{{ route('admin.panggil', $item->id_antrian) }}" method="POST">
                                @csrf
                                <button class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm">
                                    ▶
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-10 text-slate-400">
                            <p class="text-4xl mb-2">🎉</p>
                            <p>Tidak ada antrian menunggu.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>

    <footer class="text-center py-4 text-xs text-slate-400">
        &copy; 2025 Puskesmas Menur - Dashboard System V.1.0
    </footer>

</body>
</html>