<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mandiri - Puskesmas Menur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* Efek saat opsi poli dipilih */
        .poli-radio:checked + div {
            border-color: #3B82F6; /* Biru */
            background-color: #EFF6FF; /* Biru Sangat Muda */
            transform: scale(1.05);
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.5);
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4 bg-[url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center bg-no-repeat bg-fixed">
    
    <div class="absolute inset-0 bg-white/90 backdrop-blur-sm"></div>

    <div class="relative w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
        
     <div class="w-full md:w-1/3 bg-gradient-to-br from-blue-700 to-blue-900 p-8 text-white flex flex-col justify-between items-center text-center relative overflow-hidden">
            
            <div class="absolute top-0 left-0 w-full h-full bg-white opacity-5 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>

            <div class="mt-8 z-10 w-full">
                <div class="flex justify-center items-center gap-4 mb-6 bg-white/10 p-4 rounded-2xl backdrop-blur-sm border border-white/20 shadow-lg">
                    <img src="{{ asset('img/surabaya.png') }}" alt="Logo Surabaya" class="w-14 h-auto drop-shadow-md">
                    <div class="w-[1px] h-10 bg-white/30"></div>
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Puskesmas" class="w-14 h-14 bg-white rounded-full p-1 drop-shadow-md">
                </div>

                <h1 class="text-3xl font-bold uppercase tracking-wider text-shadow-sm">Puskesmas<br>Menur</h1>
                <p class="text-blue-200 text-sm mt-2 font-light">Sistem Antrian Terpadu</p>
            </div>
            
            <div class="mb-4 hidden md:block z-10">
                <div class="bg-blue-800/50 p-4 rounded-xl border border-blue-500/30">
                    <p class="text-xs text-blue-300 uppercase mb-1">Jam Operasional</p>
                    <p class="font-bold text-lg">08:00 - 14:00 WIB</p>
                </div>
            </div>
        </div>

        <div class="w-full md:w-2/3 p-8 md:p-12">
            
            @if(session('success'))
                <div class="text-center py-10">
                    <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">
                        ✓
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Pendaftaran Berhasil!</h2>
                    <p class="text-gray-500 mb-6">Silakan menunggu panggilan.</p>
                    
                    <div class="bg-gray-100 p-6 rounded-xl border border-gray-300 inline-block min-w-[200px]">
                        <p class="text-sm text-gray-500 uppercase">Nomor Antrian Anda</p>
                        <span class="text-6xl font-bold text-blue-600">{{ session('success') }}</span>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('home') }}" class="bg-blue-600 text-white px-8 py-3 rounded-full hover:bg-blue-700 transition shadow-lg font-semibold">
                            Kembali ke Menu Utama
                        </a>
                    </div>
                </div>
            @else
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Ambil Nomor Antrian</h2>
                
                <form action="{{ route('antrian.daftar') }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-gray-600 font-semibold mb-2">Masukkan NIK / Identitas</label>
                        <input type="number" name="nik" placeholder="Contoh: 357801..." 
                            class="w-full bg-gray-50 text-gray-800 text-lg p-4 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:ring-0 outline-none transition placeholder-gray-400" required>
                    </div>

                    <div class="mb-8">
                        <label class="block text-gray-600 font-semibold mb-3">Pilih Layanan Poli</label>
                        <div class="grid grid-cols-2 gap-4">
                            @foreach($poli as $p)
                            <label class="cursor-pointer group">
                                <input type="radio" name="id_poli" value="{{ $p->id_poli }}" class="hidden poli-radio" required>
                                <div class="border-2 border-gray-200 rounded-xl p-4 text-center transition-all duration-200 group-hover:border-blue-300 bg-white h-full flex flex-col justify-center items-center">
                                    <div class="text-3xl mb-2 text-blue-500">
                                        @if(Str::contains(strtolower($p->nama_poli), 'gigi')) 🦷 
                                        @elseif(Str::contains(strtolower($p->nama_poli), 'anak')) 👶 
                                        @elseif(Str::contains(strtolower($p->nama_poli), 'kia')) 🤰 
                                        @else 🩺 @endif
                                    </div>
                                    <span class="font-bold text-gray-700 group-hover:text-blue-600">{{ $p->nama_poli }}</span>
                                    <span class="text-xs text-gray-400 mt-1">{{ $p->estimasi_menit }} Menit</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transform transition hover:-translate-y-1">
                        CETAK NOMOR ANTRIAN
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="fixed bottom-4 text-center w-full text-xs text-gray-400">
        &copy; 2025 Sistem Antrian Puskesmas Menur
    </div>

</body>
</html>