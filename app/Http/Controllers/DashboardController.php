<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\EarlyWarning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Data stats untuk semua role
        $stats = [];
        
        if ($user->role === 'admin') {
            $stats = $this->getAdminStats();
        } elseif ($user->role === 'dosen') {
            $stats = $this->getDosenStats($user);
        } elseif ($user->role === 'mahasiswa') {
            $stats = $this->getMahasiswaStats($user);
        }
        
        return view('dashboard', compact('user', 'stats'));
    }

    private function getAdminStats()
    {
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        
        // Hitung mahasiswa berdasarkan status early warning
        $mahasiswaAman = User::where('role', 'mahasiswa')
            ->where('ipk', '>=', 2.5)
            ->count();
            
        $mahasiswaWaspada = User::where('role', 'mahasiswa')
            ->whereBetween('ipk', [2.0, 2.49])
            ->count();
            
        $mahasiswaBerisiko = User::where('role', 'mahasiswa')
            ->where('ipk', '<', 2.0)
            ->count();

        // Data early warnings aktif
        $earlyWarnings = EarlyWarning::where('is_active', true)->get();
        $warningRendah = $earlyWarnings->where('tingkat_risiko', 'rendah')->count();
        $warningSedang = $earlyWarnings->where('tingkat_risiko', 'sedang')->count();
        $warningTinggi = $earlyWarnings->where('tingkat_risiko', 'tinggi')->count();

        return [
            'total_users' => User::count(),
            'total_mahasiswa' => $totalMahasiswa,
            'total_dosen' => User::where('role', 'dosen')->count(),
            'total_courses' => Course::count(),
            'mahasiswa_aman' => $mahasiswaAman,
            'mahasiswa_waspada' => $mahasiswaWaspada,
            'mahasiswa_berisiko' => $mahasiswaBerisiko,
            'warning_rendah' => $warningRendah,
            'warning_sedang' => $warningSedang,
            'warning_tinggi' => $warningTinggi,
            'total_warnings' => $earlyWarnings->count(),
        ];
    }

    private function getDosenStats($user)
    {
        // Untuk dosen, hitung mahasiswa bimbingan (contoh sederhana)
        $totalMahasiswaBimbingan = User::where('role', 'mahasiswa')->count(); // Simulasi
        
        $mahasiswaAman = User::where('role', 'mahasiswa')
            ->where('ipk', '>=', 2.5)
            ->count();
            
        $mahasiswaWaspada = User::where('role', 'mahasiswa')
            ->whereBetween('ipk', [2.0, 2.49])
            ->count();
            
        $mahasiswaBerisiko = User::where('role', 'mahasiswa')
            ->where('ipk', '<', 2.0)
            ->count();

        $earlyWarnings = EarlyWarning::where('is_active', true)->get();

        return [
            'total_mahasiswa_bimbingan' => $totalMahasiswaBimbingan,
            'mahasiswa_aman' => $mahasiswaAman,
            'mahasiswa_waspada' => $mahasiswaWaspada,
            'mahasiswa_berisiko' => $mahasiswaBerisiko,
            'total_warnings' => $earlyWarnings->count(),
            'mata_kuliah_diampu' => 3, // Contoh
        ];
    }

    private function getMahasiswaStats($user)
    {
        $earlyWarning = EarlyWarning::where('student_id', $user->id)
            ->where('is_active', true)
            ->first();

        $status = 'Aman';
        $status_color = 'green';
        $status_icon = 'check-circle';
        
        if ($user->ipk < 2.0) {
            $status = 'Berisiko';
            $status_color = 'red';
            $status_icon = 'exclamation-triangle';
        } elseif ($user->ipk < 2.5) {
            $status = 'Waspada';
            $status_color = 'yellow';
            $status_icon = 'exclamation-circle';
        }

        return [
            'status_akademik' => $status,
            'status_color' => $status_color,
            'status_icon' => $status_icon,
            'peringatan_aktif' => $earlyWarning ? $earlyWarning->tingkat_risiko : null,
            'total_nilai' => $user->grades->count(),
            'sks_diambil' => $user->total_sks,
            'progress_sks' => round(($user->total_sks / 144) * 100, 1), // 144 SKS untuk S1
        ];
    }
}