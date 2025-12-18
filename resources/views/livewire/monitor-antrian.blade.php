<div wire:poll.2s class="flex h-screen bg-gray-900 text-white font-sans overflow-hidden">
    <div class="w-2/3 flex flex-col justify-center items-center border-r border-gray-700 p-10 relative">
        <h2 class="text-4xl font-light mb-8 text-gray-300 tracking-widest uppercase">Nomor Antrian</h2>
        
        @if($current)
            <div class="text-[12rem] md:text-[16rem] font-bold leading-none text-green-400 animate-pulse drop-shadow-2xl">
                {{ $current->nomor_antrian }}
            </div>
            
            <div class="mt-8 text-5xl md:text-6xl font-bold text-yellow-400 text-center">
                {{ $current->poli->nama_poli ?? '-' }}
            </div>

            <p class="mt-6 text-3xl text-white opacity-80">
                Sdr/i. {{ $current->pasien->nama ?? '-' }}
            </p>

            <div class="mt-4 px-6 py-2 bg-green-600 rounded-full text-xl font-semibold animate-bounce">
                SILAKAN MASUK RUANGAN
            </div>
        @else
            <div class="text-6xl text-gray-600 font-thin italic">Belum ada panggilan</div>
        @endif
    </div>

    <div class="w-1/3 bg-gray-800 flex flex-col">
        <div class="bg-gray-700 p-6 shadow-md z-10">
            <h3 class="text-2xl font-bold text-white flex items-center gap-2">
                <span>⏭️</span> Antrian Berikutnya
            </h3>
        </div>

        <div class="flex-1 p-6 space-y-4 overflow-y-auto">
            @forelse($next as $item)
            <div class="bg-gray-700 p-5 rounded-xl flex justify-between items-center shadow-lg border-l-4 border-blue-500 transform transition hover:scale-105">
                <span class="text-4xl font-bold text-white font-mono">{{ $item->nomor_antrian }}</span>
                <div class="text-right">
                    <div class="text-lg font-semibold text-yellow-400">{{ $item->poli->nama_poli ?? '-' }}</div>
                    <div class="text-sm text-gray-300 truncate w-32">{{ $item->pasien->nama ?? '-' }}</div>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-500 mt-10">
                Tidak ada antrian menunggu.
            </div>
            @endforelse
        </div>
        
        <div class="bg-blue-900 p-3 text-white text-lg font-semibold">
            <marquee>Selamat Datang di Puskesmas Menur. Budayakan antre, jaga jarak, dan pakai masker. Terima kasih.</marquee>
        </div>
    </div>
</div>