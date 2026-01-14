<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-orange-600 leading-tight">
            {{ Auth::user()->role === 'admin' ? __('Terminal Kendali Klinik') : __('Riwayat Kesehatan & Antrian') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-xl shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-xl shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @can('admin-only')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-orange-100/50 border border-orange-50">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-2 bg-orange-100 rounded-lg text-orange-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                        </div>
                        <h3 class="text-xl font-black text-gray-800 uppercase tracking-tighter">Tambah Poliklinik</h3>
                    </div>
                    <form action="{{ route('admin.polis.store') }}" method="POST" class="flex gap-3">
                        @csrf
                        <input type="text" name="name" required placeholder="Nama Poli (Contoh: Poli Gigi)" 
                               class="w-full rounded-2xl border-gray-100 bg-gray-50 focus:border-orange-500 focus:ring-orange-500 transition-all">
                        <button type="submit" class="bg-orange-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-orange-700 shadow-lg shadow-orange-200 transition-all active:scale-95">
                            Simpan
                        </button>
                    </form>
                </div>

                <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-orange-100/50 border border-orange-50">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-2 bg-orange-100 rounded-lg text-orange-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <h3 class="text-xl font-black text-gray-800 uppercase tracking-tighter">Tambah Dokter</h3>
                    </div>
                    <form action="{{ route('admin.doctors.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <select name="poli_id" required class="w-full rounded-2xl border-gray-100 bg-gray-50 focus:border-orange-500 focus:ring-orange-500">
                            <option value="">Pilih Poliklinik...</option>
                            @foreach(\App\Models\Poli::all() as $poli)
                                <option value="{{ $poli->id }}">{{ $poli->name }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="name" required placeholder="Nama Lengkap Dokter" class="w-full rounded-2xl border-gray-100 bg-gray-50 focus:border-orange-500 focus:ring-orange-500">
                        <div class="grid grid-cols-3 gap-3">
                            <input type="text" name="schedule_day" placeholder="Senin-Jumat" class="rounded-2xl border-gray-100 bg-gray-50">
                            <input type="time" name="start_time" class="rounded-2xl border-gray-100 bg-gray-50">
                            <input type="time" name="end_time" class="rounded-2xl border-gray-100 bg-gray-50">
                        </div>
                        <button type="submit" class="w-full bg-gray-900 text-white py-4 rounded-2xl font-black hover:bg-orange-600 shadow-xl transition-all duration-300">
                            DAFTARKAN DOKTER
                        </button>
                    </form>
                </div>
            </div>

            <h3 class="text-lg font-black text-gray-400 mb-6 uppercase tracking-[0.2em]">Panggil Antrian Hari Ini</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach($doctors as $doctor)
                <div class="bg-white p-6 rounded-3xl shadow-lg border-2 border-orange-50 hover:border-orange-500 group transition-all duration-500">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h4 class="font-bold text-lg text-gray-800 leading-tight">{{ $doctor->name }}</h4>
                            <p class="text-sm text-orange-500 font-medium">{{ $doctor->poli->name }}</p>
                        </div>
                    </div>
                    <form action="{{ route('admin.queues.callNext', $doctor->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-orange-600 hover:bg-black text-white py-3 rounded-2xl text-sm font-black tracking-widest transition-all">
                            PANGGIL BERIKUTNYA
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-[2.5rem] border border-gray-100">
                <div class="p-8">
                    <h3 class="text-xl font-extrabold text-gray-800 mb-6">Monitoring <span class="text-orange-600">Live</span> Pasien</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="text-gray-400 text-xs uppercase tracking-widest border-b border-gray-100">
                                <tr>
                                    <th class="pb-4">No</th>
                                    <th class="pb-4">Pasien</th>
                                    <th class="pb-4">Dokter</th>
                                    <th class="pb-4">Status</th>
                                    <th class="pb-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($queues as $queue)
                                <tr class="hover:bg-orange-50/20 transition-all">
                                    <td class="py-5">
                                        <div class="w-10 h-10 rounded-full bg-orange-600 flex items-center justify-center text-white font-black">
                                            {{ $queue->queue_number }}
                                        </div>
                                    </td>
                                    <td class="py-5 font-bold">{{ $queue->user->name }}</td>
                                    <td class="py-5 text-gray-500 text-sm">{{ $doctor->name }}</td>
                                    <td class="py-5">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                                            {{ $queue->status == 'WAITING' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                            {{ $queue->status == 'CALLED' ? 'bg-black text-white' : '' }}
                                            {{ $queue->status == 'DONE' ? 'bg-green-100 text-green-600' : '' }}">
                                            {{ $queue->status }}
                                        </span>
                                    </td>
                                    <td class="py-5">
                                        <form action="{{ route('dashboard') }}" method="GET"> <select class="text-[10px] rounded-xl border-gray-200">
                                                <option value="DONE">Set Done</option>
                                                <option value="CANCELED">Cancel</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="py-10 text-center text-gray-400 italic">Antrian masih kosong.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endcan

            @cannot('admin-only')
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-black text-gray-800">Antrian <span class="text-orange-600">Aktif Anda</span></h3>
                <a href="{{ route('queues.create') }}" class="bg-orange-600 text-white px-8 py-3 rounded-2xl font-black hover:bg-black transition-all shadow-xl shadow-orange-200">
                    DAFTAR ANTRIAN BARU
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($queues as $queue)
                <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-gray-100 border-2 border-gray-50 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-orange-500 uppercase mb-2 tracking-widest">{{ $queue->visit_date }}</div>
                        <h4 class="text-xl font-black text-gray-800 leading-tight">{{ $queue->doctor->name }}</h4>
                        <p class="text-gray-400 text-sm mb-4">{{ $queue->doctor->poli->name }}</p>
                        
                        <span class="px-4 py-1.5 rounded-full text-xs font-black uppercase 
                            {{ $queue->status == 'WAITING' ? 'bg-yellow-100 text-yellow-600' : '' }}
                            {{ $queue->status == 'CALLED' ? 'bg-black text-white' : '' }}
                            {{ $queue->status == 'DONE' ? 'bg-green-100 text-green-600' : '' }}">
                            {{ $queue->status }}
                        </span>
                    </div>

                    <div class="text-center">
                        <div class="text-[10px] font-bold text-gray-300 uppercase tracking-widest mb-1">Nomor</div>
                        <div class="text-5xl font-black text-orange-600">{{ $queue->queue_number }}</div>
                    </div>
                </div>
                @empty
                <div class="col-span-2 text-center py-20 bg-gray-50 rounded-[2rem] border-2 border-dashed border-gray-200">
                    <p class="text-gray-400 font-medium">Anda belum memiliki riwayat antrian.</p>
                </div>
                @endforelse
            </div>
            @endcannot

        </div>
    </div>
</x-app-layout>