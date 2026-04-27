@extends('layouts.admin')
@section('title', 'Jadwal Shift Kasir')
@section('page-title', '📅 Jadwal Shift Kasir')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Form Tambah Shift (Kiri) --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-6">
                <h3 class="text-lg font-semibold text-slate-900 mb-4">➕ Tambah Jadwal</h3>
                
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-50 text-green-700 text-sm rounded-lg border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.schedules.store') }}" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Pilih Kasir</label>
                        <select name="user_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                            <option value="">-- Pilih Kasir --</option>
                            @foreach($cashiers as $kasir)
                                <option value="{{ $kasir->id }}">{{ $kasir->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Tanggal</label>
                        <input type="date" name="shift_date" required 
                               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Nama Shift</label>
                        <select name="shift_name" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                            <option value="Pagi">☀️ Pagi (08:00 - 16:00)</option>
                            <option value="Siang">⛅ Siang (12:00 - 20:00)</option>
                            <option value="Malam">🌙 Malam (20:00 - 04:00)</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium text-sm transition-colors shadow-lg shadow-indigo-200">
                        Simpan Jadwal
                    </button>
                </form>
            </div>
        </div>

        {{-- List Jadwal (Kanan) --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-slate-900">📜 Daftar Jadwal</h3>
                    <span class="text-xs text-slate-500 bg-white px-2 py-1 rounded border border-slate-200">Total: {{ $schedules->count() }}</span>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse($schedules as $schedule)
                    <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="flex-shrink-0">
                                @if($schedule->shift_name == 'Pagi')
                                    <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-lg">☀️</div>
                                @elseif($schedule->shift_name == 'Siang')
                                    <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">⛅</div>
                                @else
                                    <div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-lg">🌙</div>
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-slate-900">{{ $schedule->user->name }}</p>
                                <p class="text-xs text-slate-500">
                                    <span class="font-semibold text-indigo-600">{{ $schedule->shift_name }}</span> 
                                    • {{ \Carbon\Carbon::parse($schedule->shift_date)->format('d F Y') }}
                                </p>
                            </div>
                        </div>
                        
                        <form action="{{ route('admin.schedules.destroy', $schedule->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus jadwal ini?')" class="text-red-400 hover:text-red-600 p-2 rounded-full hover:bg-red-50 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                    @empty
                    <div class="p-8 text-center text-slate-500">
                        Belum ada jadwal shift yang dibuat.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection