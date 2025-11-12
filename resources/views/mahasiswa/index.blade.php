<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - EWS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <a href="{{ url('/dashboard') }}" class="text-xl font-bold">
                        <i class="fas fa-arrow-left mr-2"></i>
                    </a>
                    <a href="{{ url('/') }}" class="text-xl font-bold">
                        <i class="fas fa-exclamation-triangle mr-2"></i>EWS
                    </a>
                    <span class="text-sm opacity-75">Data Mahasiswa</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">Total: {{ $mahasiswa->count() }} Mahasiswa</span>
                    <a href="{{ route('dashboard') }}" class="bg-blue-500 hover:bg-blue-400 px-3 py-1 rounded text-sm">
                        <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 px-4">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-users mr-3 text-blue-600"></i>Data Mahasiswa
            </h1>
            <p class="text-gray-600 mt-2">Daftar lengkap mahasiswa beserta statistik akademik</p>
        </div>

        <!-- Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $mahasiswa->count() }}</div>
                <div class="text-sm text-gray-600">Total Mahasiswa</div>
            </div>
            <div class="bg-green-50 rounded-lg shadow p-4 text-center border-l-4 border-green-500">
                <div class="text-2xl font-bold text-green-600">{{ $mahasiswa->where('status', 'aman')->count() }}</div>
                <div class="text-sm text-gray-600">Status Aman</div>
            </div>
            <div class="bg-yellow-50 rounded-lg shadow p-4 text-center border-l-4 border-yellow-500">
                <div class="text-2xl font-bold text-yellow-600">{{ $mahasiswa->where('status', 'waspada')->count() }}</div>
                <div class="text-sm text-gray-600">Status Waspada</div>
            </div>
            <div class="bg-red-50 rounded-lg shadow p-4 text-center border-l-4 border-red-500">
                <div class="text-2xl font-bold text-red-600">{{ $mahasiswa->where('status', 'berisiko')->count() }}</div>
                <div class="text-sm text-gray-600">Status Berisiko</div>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" id="searchInput" placeholder="Cari nama mahasiswa atau NIM..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <select id="statusFilter" class="w-full md:w-auto px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        <option value="aman">Aman</option>
                        <option value="waspada">Waspada</option>
                        <option value="berisiko">Berisiko</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Mahasiswa Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Mahasiswa
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                NIM
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Semester
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                IPK
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                IPS
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                SKS
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="mahasiswaTable">
                        @foreach($mahasiswa as $mhs)
                        <tr class="hover:bg-gray-50 transition mahasiswa-row" data-status="{{ $mhs->status }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-user text-blue-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $mhs->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $mhs->program_studi }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 font-mono">{{ $mhs->nim }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Semester {{ $mhs->semester }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold 
                                    {{ $mhs->ipk < 2.0 ? 'text-red-600' : ($mhs->ipk < 2.5 ? 'text-yellow-600' : 'text-green-600') }}">
                                    {{ number_format($mhs->ipk, 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold 
                                    {{ $mhs->ips_terbaru < 2.0 ? 'text-red-600' : ($mhs->ips_terbaru < 2.5 ? 'text-yellow-600' : 'text-green-600') }}">
                                    {{ number_format($mhs->ips_terbaru, 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <div class="font-medium">{{ $mhs->sks_diambil }} Diambil</div>
                                    <div class="text-xs text-gray-500">{{ $mhs->sks_lulus }} Lulus</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $mhs->status == 'aman' ? 'bg-green-100 text-green-800' : 
                                       ($mhs->status == 'waspada' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    <i class="fas fa-{{ $mhs->status == 'aman' ? 'check-circle' : ($mhs->status == 'waspada' ? 'exclamation-circle' : 'exclamation-triangle') }} mr-1"></i>
                                    {{ ucfirst($mhs->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('mahasiswa.show', $mhs->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </a>
                                <a href="#" class="text-green-600 hover:text-green-900">
                                    <i class="fas fa-chart-line mr-1"></i>Progress
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Empty State -->
        @if($mahasiswa->count() == 0)
        <div class="text-center py-12">
            <i class="fas fa-users text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900">Tidak ada data mahasiswa</h3>
            <p class="text-gray-500 mt-2">Data mahasiswa belum tersedia.</p>
        </div>
        @endif
    </main>

    <script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.mahasiswa-row');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Filter by status
    document.getElementById('statusFilter').addEventListener('change', function(e) {
        const status = e.target.value;
        const rows = document.querySelectorAll('.mahasiswa-row');
        
        rows.forEach(row => {
            if (status === '' || row.getAttribute('data-status') === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    </script>
</body>
</html>