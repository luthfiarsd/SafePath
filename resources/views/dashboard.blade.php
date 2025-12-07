<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between space-y-2 sm:space-y-0">
            <div class="flex items-center space-x-2 sm:space-x-3">
                <i class="fas fa-tachometer-alt text-xl sm:text-2xl text-white"></i>
                <h2 class="font-bold text-lg sm:text-xl text-white leading-tight">
                    {{ __('SafePath Dashboard') }}
                </h2>
            </div>
            <div class="text-white text-xs sm:text-sm">
                Welcome, {{ auth()->user()->name }}
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome Card -->
            <div class="card mb-6 sm:mb-8">
                <div class="card-header">
                    <h3 class="text-base sm:text-lg font-semibold flex items-center">
                        <i class="fas fa-shield-alt mr-2"></i>
                        <span class="hidden sm:inline">Sistem Pelaporan Kejahatan</span> SafePath
                    </h3>
                </div>
                <div class="p-4 sm:p-6">
                    <div class="text-gray-700 mb-4 text-sm sm:text-base">
                        Selamat datang di SafePath, platform pelaporan kejahatan yang aman dan terpercaya. 
                        Laporkan kejahatan dengan mudah dan pantau status laporan Anda secara real-time.
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                        <a href="{{ route('crime-reports.create') }}" class="btn-danger flex items-center justify-center space-x-2 text-sm sm:text-base">
                            <i class="fas fa-plus"></i>
                            <span>Buat Laporan Baru</span>
                        </a>
                        <a href="{{ route('crime-reports.index') }}" class="btn-primary flex items-center justify-center space-x-2 text-sm sm:text-base">
                            <i class="fas fa-list"></i>
                            <span>Lihat Laporan Saya</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg p-4 sm:p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-xs sm:text-sm">Total Laporan Saya</p>
                            <p class="text-2xl sm:text-3xl font-bold">{{ auth()->user()->crimeReports()->count() }}</p>
                        </div>
                        <i class="fas fa-file-alt text-4xl text-blue-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-100 text-sm">Menunggu Tindak Lanjut</p>
                            <p class="text-3xl font-bold">{{ auth()->user()->crimeReports()->where('status', 'pending')->count() }}</p>
                        </div>
                        <i class="fas fa-clock text-4xl text-yellow-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm">Sudah Diselesaikan</p>
                            <p class="text-3xl font-bold">{{ auth()->user()->crimeReports()->where('status', 'resolved')->count() }}</p>
                        </div>
                        <i class="fas fa-check-circle text-4xl text-green-200"></i>
                    </div>
                </div>
            </div>

            <!-- Recent Reports -->
            @if(auth()->user()->crimeReports()->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-semibold flex items-center">
                        <i class="fas fa-history mr-2"></i>
                        Laporan Terbaru
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach(auth()->user()->crimeReports()->latest()->take(5)->get() as $report)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">{{ $report->title }}</h4>
                                <p class="text-sm text-gray-600">{{ Str::limit($report->description, 60) }}</p>
                                <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                    <span><i class="fas fa-map-marker-alt mr-1"></i>{{ $report->location }}</span>
                                    <span><i class="fas fa-calendar mr-1"></i>{{ $report->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                            <div class="ml-4 flex items-center space-x-3">
                                <span class="status-badge-{{ $report->status }}">
                                    {{ $report->getStatusLabel() }}
                                </span>
                                <a href="{{ route('crime-reports.show', $report) }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @else
            <div class="card">
                <div class="p-8 text-center">
                    <i class="fas fa-file-alt text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Laporan</h3>
                    <p class="text-gray-500 mb-6">Anda belum membuat laporan kejahatan. Mulai dengan membuat laporan pertama Anda.</p>
                    <a href="{{ route('crime-reports.create') }}" class="btn-danger">
                        <i class="fas fa-plus mr-2"></i>Buat Laporan Pertama
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
