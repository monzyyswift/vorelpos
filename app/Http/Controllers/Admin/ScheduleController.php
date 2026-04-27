<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        // Ambil data shift, join dengan user untuk dapat nama kasir
        // Urutkan dari tanggal yang paling depan
        $schedules = Shift::with('user')
            ->orderBy('shift_date', 'asc')
            ->get();
            
        // Ambil semua user dengan role 'kasir' untuk dropdown
        $cashiers = User::where('role', 'kasir')->get();

        return view('admin.schedules.index', compact('schedules', 'cashiers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'shift_date' => 'required|date',
            'shift_name' => 'required|string'
        ]);

        Shift::create($request->all());

        return back()->with('success', 'Jadwal shift berhasil ditambahkan.');
    }
    
    public function destroy($id)
    {
        Shift::find($id)->delete();
        return back()->with('success', 'Jadwal shift dihapus.');
    }
}