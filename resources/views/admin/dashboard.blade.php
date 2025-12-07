<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between space-y-2 sm:space-y-0">
            <div class="flex items-center space-x-2 sm:space-x-3">
                <i class="fas fa-user-shield text-xl sm:text-2xl text-white"></i>
                <h2 class="font-bold text-lg sm:text-xl text-white leading-tight">
                    {{ __('Dashboard Admin') }}
                </h2>
            </div>
            <div class="text-white text-xs sm:text-sm">
                {{ auth()->user()->role == 'admin' ? 'Administrator' : 'Officer' }}
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg p-4 sm:p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-xs sm:text-sm">Total Laporan</p>
                            <p class="text-2xl sm:text-3xl font-bold">{{ $totalReports }}</p>
                        </div>
                        <div class="p-2 sm:p-3 bg-blue-400 bg-opacity-30 rounded-full">
                            <i class="fas fa-file-alt text-lg sm:text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-4 sm:p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-100 text-xs sm:text-sm">Menunggu Review</p>
                            <p class="text-2xl sm:text-3xl font-bold">{{ $pendingReports }}</p>
                        </div>
                        <div class="p-2 sm:p-3 bg-yellow-400 bg-opacity-30 rounded-full">
                            <i class="fas fa-clock text-lg sm:text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-600 rounded-full">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Dalam Investigasi</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $underInvestigationReports }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-500 rounded-full">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Selesai</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $resolvedReports }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Reports -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium">Laporan Terbaru</h3>
                            <a href="{{ route('admin.reports') }}" class="text-blue-600 hover:text-blue-900 text-sm">
                                Lihat Semua
                            </a>
                        </div>

                        @if($recentReports->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentReports as $report)
                                    <div class="border-l-4 border-blue-500 pl-4 py-2">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-medium text-gray-900">{{ $report->title }}</h4>
                                                <p class="text-sm text-gray-600">{{ $report->location }}</p>
                                                <div class="flex items-center space-x-2 mt-1">
                                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-200">
                                                        {{ $report->category_label }}
                                                    </span>
                                                    @if($report->is_anonymous)
                                                        <span class="text-xs text-purple-600">Anonim</span>
                                                    @else
                                                        <span class="text-xs text-gray-500">{{ $report->user->name ?? 'Tidak diketahui' }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <span class="text-xs text-gray-500">
                                                {{ $report->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">Belum ada laporan</p>
                        @endif
                    </div>
                </div>

                <!-- Category Statistics -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium mb-4">Statistik Kategori</h3>
                        
                        @if($reportsByCategory->count() > 0)
                            <div class="space-y-3">
                                @php
                                    $categoryLabels = [
                                        'theft' => 'Pencurian',
                                        'assault' => 'Penyerangan',
                                        'vandalism' => 'Vandalisme',
                                        'fraud' => 'Penipuan',
                                        'drug_related' => 'Terkait Narkoba',
                                        'other' => 'Lainnya'
                                    ];
                                    $maxCount = $reportsByCategory->max('count');
                                @endphp
                                
                                @foreach($reportsByCategory as $categoryData)
                                    @php
                                        $percentage = $maxCount > 0 ? ($categoryData->count / $maxCount) * 100 : 0;
                                    @endphp
                                    <div>
                                        <div class="flex justify-between text-sm mb-1">
                                            <span class="font-medium">{{ $categoryLabels[$categoryData->category] ?? $categoryData->category }}</span>
                                            <span class="text-gray-600">{{ $categoryData->count }}</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">Belum ada data kategori</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>