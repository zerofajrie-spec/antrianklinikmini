<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-orange-600 leading-tight tracking-tighter">
            {{ __('Registrasi Antrian Digital') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-white">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-[3rem] shadow-2xl shadow-orange-100 border border-orange-50 overflow-hidden">
                <div class="bg-orange-600 p-8 text-white">
                    <h3 class="text-xl font-bold italic">Sistem Antrian Klinik Mini</h3>
                    <p class="text-orange-100 text-sm">Silakan lengkapi data kunjungan Anda secara akurat.</p>
                </div>

                <div class="p-10">
                    <form action="{{ route('queues.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Spesialis / Dokter</label>
                            <select name="doctor_id" required 
                                    class="w-full rounded-2xl border-gray-100 bg-gray-50 focus:border-orange-500 focus:ring-orange-500 transition-all py-3">
                                <option value="">-- Pilih Dokter Tujuan --</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">
                                        {{ $doctor->name }} ({{ $doctor->poli->name }}) - Jatah: {{ $doctor->schedule_day }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('doctor_id')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Rencana Tanggal Kunjungan</label>
                            <input type="date" name="visit_date" required min="{{ date('Y-m-d') }}"
                                   class="w-full rounded-2xl border-gray-100 bg-gray-50 focus:border-orange-500 focus:ring-orange-500 transition-all py-3">
                            <x-input-error :messages="$errors->get('visit_date')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Keluhan Utama (Min. 10 Karakter)</label>
                            <textarea name="complaint" required rows="4" 
                                      placeholder="Jelaskan kondisi kesehatan yang Anda rasakan secara detail..."
                                      class="w-full rounded-2xl border-gray-100 bg-gray-50 focus:border-orange-500 focus:ring-orange-500 transition-all"></textarea>
                            <p class="text-[10px] text-gray-400 mt-1 italic">*Wajib diisi minimal 10 karakter sesuai standar medis.</p>
                            <x-input-error :messages="$errors->get('complaint')" class="mt-2" />
                        </div>

                        <div class="pt-4">
                            <button type="submit" 
                                    class="w-full bg-black hover:bg-orange-600 text-white font-black py-4 rounded-2xl shadow-xl shadow-gray-200 transition-all duration-300 transform active:scale-95 flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                                KONFIRMASI PENDAFTARAN
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-8 text-center">
                <p class="text-xs text-gray-400">Kuota harian dibatasi maksimal 20 pasien per dokter.</p>
                <a href="{{ route('dashboard') }}" class="text-xs font-bold text-orange-600 hover:underline mt-2 inline-block">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</x-app-layout>