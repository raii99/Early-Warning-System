<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MahasiswaController
{
    public function index()
    {
        $user = Auth::user();
        $programStudi = $user->program_studi;

        // Ambil data mahasiswa berdasarkan program studi
        $mahasiswa = User::where('role', 'mahasiswa')
                        ->where('program_studi', $programStudi)
                        ->orderBy('name')
                        ->get();

        $stats = [
            'total' => $mahasiswa->count(),
            'semester_1' => $mahasiswa->where('semester', 1)->count(),
            'semester_2' => $mahasiswa->where('semester', 2)->count(),
            'semester_3_plus' => $mahasiswa->where('semester', '>=', 3)->count(),
        ];

        return view('mahasiswa.index', compact('mahasiswa', 'stats', 'user'));
    }

    public function show($id)
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);
        
        // Cek apakah mahasiswa sesuai dengan program studi user yang login
        $user = Auth::user();
        if ($mahasiswa->program_studi !== $user->program_studi) {
            abort(403, 'Unauthorized access.');
        }

        return view('mahasiswa.show', compact('mahasiswa'));
    }
}