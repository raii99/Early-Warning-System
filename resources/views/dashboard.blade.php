<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Early Warning System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <a href="{{ url('/') }}" class="text-xl font-bold">
                        <i class="fas fa-exclamation-triangle mr-2"></i>EWS
                    </a>
                    <span class="text-sm opacity-75">Early Warning System</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                    <span class="bg-blue-500 px-3 py-1 rounded-full text-sm capitalize">
                        <i class="fas fa-user mr-1"></i>{{ Auth::user()->role }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm transition">
                            <i class="fas fa-sign-out-alt mr-1"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 px-4">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-tachometer-alt mr-3 text-blue-600"></i>Dashboard
            </h1>
            <p class="text-gray-600 mt-2">Selamat datang di Early Warning System</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- User Info Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-user text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-semibold text-gray-600">Informasi Akun</h3>
                        <p class="text-lg font-bold text-gray-900">{{ Auth::user()->name }}</p>
                    </div>
                </div>
                <div class="mt-4 space-y-1 text-sm">
                    <p><span class="font-medium">Email:</span> {{ Auth::user()->email }}</p>
                    <p><span class="font-medium">Role:</span> <span class="capitalize">{{ Auth::user()->role }}</span></p>
                    @if(Auth::user()->role === 'mahasiswa')
                        <p><span class="font-medium">NIM:</span> {{ Auth::user()->nim }}</p>
                    @endif
                </div>
            </div>

            <!-- Early Warning Stats Card -->
            @if(Auth::user()->role === 'admin')
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
                <div class="flex items-center">
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-semibold text-gray-600">Early Warning</h3>
                        <p class="text-lg font-bold text-red-600">{{ $stats['total_warnings'] ?? 0 }} Peringatan</p>
                    </div>
                </div>
                <div class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tinggi:</span>
                        <span class="font-bold text-red-600">{{ $stats['warning_tinggi'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Sedang:</span>
                        <span class="font-bold text-yellow-600">{{ $stats['warning_sedang'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Rendah:</span>
                        <span class="font-bold text-green-600">{{ $stats['warning_rendah'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
            @endif

            <!-- Mahasiswa Stats Card -->
            @if(in_array(Auth::user()->role, ['admin', 'dosen']))
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-users text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-semibold text-gray-600">Status Mahasiswa</h3>
                        <p class="text-lg font-bold text-gray-900">{{ $stats['total_mahasiswa'] ?? $stats['total_mahasiswa_bimbingan'] ?? 0 }} Total</p>
                    </div>
                </div>
                <div class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Aman:</span>
                        <span class="font-bold text-green-600">{{ $stats['mahasiswa_aman'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Waspada:</span>
                        <span class="font-bold text-yellow-600">{{ $stats['mahasiswa_waspada'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Berisiko:</span>
                        <span class="font-bold text-red-600">{{ $stats['mahasiswa_berisiko'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
            @endif

            <!-- Status Akademik Card (Untuk Mahasiswa) -->
            @if(Auth::user()->role === 'mahasiswa')
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-{{ $stats['status_color'] ?? 'green' }}-500">
                <div class="flex items-center">
                    <div class="bg-{{ $stats['status_color'] ?? 'green' }}-100 p-3 rounded-full">
                        <i class="fas fa-{{ $stats['status_icon'] ?? 'check-circle' }} text-{{ $stats['status_color'] ?? 'green' }}-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-semibold text-gray-600">Status Akademik</h3>
                        <p class="text-lg font-bold text-{{ $stats['status_color'] ?? 'green' }}-600">{{ $stats['status_akademik'] ?? 'Aman' }}</p>
                    </div>
                </div>
                <div class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">IPK:</span>
                        <span class="font-bold {{ Auth::user()->ipk < 2.0 ? 'text-red-600' : (Auth::user()->ipk < 2.5 ? 'text-yellow-600' : 'text-green-600') }}">
                            {{ Auth::user()->ipk }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">SKS:</span>
                        <span class="font-bold">{{ Auth::user()->total_sks }}/144</span>
                    </div>
                    @if($stats['peringatan_aktif'] ?? false)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Peringatan:</span>
                        <span class="font-bold capitalize text-{{ $stats['peringatan_aktif'] == 'tinggi' ? 'red' : ($stats['peringatan_aktif'] == 'sedang' ? 'yellow' : 'green') }}-600">
                            {{ $stats['peringatan_aktif'] }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- System Status Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-chart-bar text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-semibold text-gray-600">Statistik</h3>
                        <p class="text-lg font-bold text-gray-900">
                            @if(Auth::user()->role === 'admin')
                                {{ $stats['total_users'] ?? 0 }} Users
                            @elseif(Auth::user()->role === 'dosen')
                                {{ $stats['mata_kuliah_diampu'] ?? 0 }} MK
                            @else
                                {{ $stats['total_nilai'] ?? 0 }} Nilai
                            @endif
                        </p>
                    </div>
                </div>
                <div class="mt-4 space-y-1 text-sm">
                    @if(Auth::user()->role === 'admin')
                        <p><span class="font-medium">Mahasiswa:</span> {{ $stats['total_mahasiswa'] ?? 0 }}</p>
                        <p><span class="font-medium">Dosen:</span> {{ $stats['total_dosen'] ?? 0 }}</p>
                        <p><span class="font-medium">Mata Kuliah:</span> {{ $stats['total_courses'] ?? 0 }}</p>
                    @elseif(Auth::user()->role === 'dosen')
                        <p><span class="font-medium">Mahasiswa:</span> {{ $stats['total_mahasiswa_bimbingan'] ?? 0 }}</p>
                        <p><span class="font-medium">Aman:</span> {{ $stats['mahasiswa_aman'] ?? 0 }}</p>
                        <p><span class="font-medium">Berisiko:</span> {{ $stats['mahasiswa_berisiko'] ?? 0 }}</p>
                    @else
                        <p><span class="font-medium">Progress SKS:</span> {{ $stats['progress_sks'] ?? 0 }}%</p>
                        <p><span class="font-medium">Semester:</span> {{ Auth::user()->semester }}</p>
                        <p><span class="font-medium">Status:</span> {{ $stats['status_akademik'] ?? 'Aman' }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Early Warning Overview -->
        @if(in_array(Auth::user()->role, ['admin', 'dosen']))
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">
                <i class="fas fa-chart-pie mr-2 text-blue-500"></i>Overview Status Mahasiswa
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Aman Card -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-green-800">Aman</h4>
                            <p class="text-2xl font-bold text-green-600">{{ $stats['mahasiswa_aman'] ?? 0 }}</p>
                            <p class="text-sm text-green-600 mt-1">IPK ≥ 2.50</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="mt-3 bg-green-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $stats['total_mahasiswa'] > 0 ? ($stats['mahasiswa_aman'] / $stats['total_mahasiswa']) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <!-- Waspada Card -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-yellow-800">Waspada</h4>
                            <p class="text-2xl font-bold text-yellow-600">{{ $stats['mahasiswa_waspada'] ?? 0 }}</p>
                            <p class="text-sm text-yellow-600 mt-1">IPK 2.00 - 2.49</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <i class="fas fa-exclamation-circle text-yellow-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="mt-3 bg-yellow-200 rounded-full h-2">
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $stats['total_mahasiswa'] > 0 ? ($stats['mahasiswa_waspada'] / $stats['total_mahasiswa']) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <!-- Berisiko Card -->
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-red-800">Berisiko</h4>
                            <p class="text-2xl font-bold text-red-600">{{ $stats['mahasiswa_berisiko'] ?? 0 }}</p>
                            <p class="text-sm text-red-600 mt-1">IPK < 2.00</p>
                        </div>
                        <div class="bg-red-100 p-3 rounded-full">
                            <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="mt-3 bg-red-200 rounded-full h-2">
                        <div class="bg-red-500 h-2 rounded-full" style="width: {{ $stats['total_mahasiswa'] > 0 ? ($stats['mahasiswa_berisiko'] / $stats['total_mahasiswa']) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Quick Actions & Content lainnya tetap sama -->
        <!-- ... (quick actions section dari sebelumnya) ... -->

    </main>
    @if(Auth::user()->role === 'admin')
<a href="{{ route('mahasiswa.index') }}" class="bg-indigo-50 hover:bg-indigo-100 p-4 rounded-lg border border-indigo-200 transition">
    <div class="flex items-center">
        <i class="fas fa-users text-indigo-600 text-xl mr-3"></i>
        <div>
            <h4 class="font-semibold text-indigo-800">Data Mahasiswa</h4>
            <p class="text-sm text-gray-600">Lihat semua data mahasiswa</p>
        </div>
    </div>
</a>
@endif

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-4 mt-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Early Warning System - Teknik Informatika. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>