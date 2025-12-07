<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between space-y-3 sm:space-y-0">
            <div class="flex items-center space-x-2 sm:space-x-3">
                <i class="fas fa-file-alt text-xl sm:text-2xl text-white"></i>
                <h2 class="font-bold text-lg sm:text-xl text-white leading-tight">
                    {{ __('Daftar Laporan Kriminalitas') }}
                </h2>
            </div>
            <a href="{{ route('crime-reports.create') }}" class="bg-white text-blue-600 hover:bg-blue-50 px-3 py-2 sm:px-4 rounded-lg font-semibold transition-colors flex items-center justify-center space-x-2 text-sm sm:text-base">
                <i class="fas fa-plus"></i>
                <span>Buat Laporan Baru</span>
            </a>
        </div>
    </x-slot>

    <div class="py-4 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card">
                <div class="card-header">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between space-y-2 sm:space-y-0">
                        <h3 class="text-base sm:text-lg font-semibold flex items-center">
                            <i class="fas fa-list mr-2"></i>
                            Laporan Saya
                        </h3>
                        <div class="text-xs sm:text-sm text-blue-100">
                            Total: {{ $reports->count() }} laporan
                        </div>
                    </div>
                </div>
                <div class="p-4 sm:p-6">

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($reports->count() > 0)
                        <div class="space-y-3 sm:space-y-4">
                            @foreach($reports as $report)
                                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow p-4 sm:p-6">
                                    <!-- Mobile Layout: Stack vertically -->
                                    <div class="block sm:hidden">
                                        <div class="flex items-center space-x-2 mb-2">
                                            <h4 class="text-base font-semibold text-gray-900 flex-1">{{ $report->title }}</h4>
                                            @if($report->is_anonymous)
                                                <span class="px-2 py-1 text-xs font-medium text-purple-800 bg-purple-100 rounded-full">
                                                    <i class="fas fa-user-secret mr-1"></i>Anonim
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <span class="status-badge-{{ $report->status }} mb-2 inline-block">
                                            {{ $report->getStatusLabel() }}
                                        </span>
                                        
                                        <p class="text-gray-600 mb-3 text-sm">{{ Str::limit($report->description, 80) }}</p>
                                        
                                        <div class="flex flex-col space-y-1 text-xs text-gray-500 mb-3">
                                            <span class="flex items-center">
                                                <i class="fas fa-map-marker-alt text-red-500 mr-1"></i>
                                                {{ Str::limit($report->location, 30) }}
                                            </span>
                                            <span class="flex items-center">
                                                <i class="fas fa-calendar text-blue-500 mr-1"></i>
                                                {{ $report->created_at->format('d/m/Y H:i') }}
                                            </span>
                                            <span class="category-badge text-xs">
                                                <i class="fas fa-tag mr-1"></i>
                                                {{ $report->getCategoryLabel() }}
                                            </span>
                                        </div>
                                        
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('crime-reports.show', $report) }}" 
                                               class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-100 text-blue-700 text-sm rounded-md hover:bg-blue-200 transition-colors">
                                                <i class="fas fa-eye mr-1"></i>Lihat
                                            </a>
                                            @if(auth()->user()->canManageReports() || $report->user_id === auth()->id())
                                                <a href="{{ route('crime-reports.edit', $report) }}" 
                                                   class="inline-flex items-center justify-center px-3 py-2 bg-yellow-100 text-yellow-700 text-sm rounded-md hover:bg-yellow-200 transition-colors">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Desktop Layout: Side by side -->
                                    <div class="hidden sm:flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3 mb-2">
                                                <h4 class="text-lg font-semibold text-gray-900">{{ $report->title }}</h4>
                                                @if($report->is_anonymous)
                                                    <span class="px-2 py-1 text-xs font-medium text-purple-800 bg-purple-100 rounded-full">
                                                        <i class="fas fa-user-secret mr-1"></i>Anonim
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            <p class="text-gray-600 mb-3">{{ Str::limit($report->description, 100) }}</p>
                                            
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
                                                <span class="flex items-center">
                                                    <i class="fas fa-map-marker-alt text-red-500 mr-1"></i>
                                                    {{ $report->location }}
                                                </span>
                                                <span class="flex items-center">
                                                    <i class="fas fa-calendar text-blue-500 mr-1"></i>
                                                    {{ $report->created_at->format('d M Y, H:i') }}
                                                </span>
                                                <span class="category-badge">
                                                    <i class="fas fa-tag mr-1"></i>
                                                    {{ $report->getCategoryLabel() }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div class="ml-6 flex flex-col items-end space-y-3">
                                            <span class="status-badge-{{ $report->status }}">
                                                {{ $report->getStatusLabel() }}
                                            </span>
                                            
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('crime-reports.show', $report) }}" 
                                                   class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 text-sm rounded-md hover:bg-blue-200 transition-colors">
                                                    <i class="fas fa-eye mr-1"></i>Lihat
                                                </a>
                                                
                                                @if(!auth()->user()->canManageReports() && $report->user_id === auth()->id())
                                                    <a href="{{ route('crime-reports.edit', $report) }}" 
                                                       class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 text-sm rounded-md hover:bg-green-200 transition-colors">
                                                        <i class="fas fa-edit mr-1"></i>Edit
                                                    </a>
                                                    
                                                    <form action="{{ route('crime-reports.destroy', $report) }}" 
                                                          method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 text-sm rounded-md hover:bg-red-200 transition-colors"
                                                                onclick="return confirm('Yakin ingin menghapus laporan ini?')">
                                                            <i class="fas fa-trash mr-1"></i>Hapus
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($reports->hasPages())
                        <div class="mt-8">
                            {{ $reports->links() }}
                        </div>
                        @endif
                    @else
                        <div class="text-center py-16">
                            <i class="fas fa-file-alt text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Laporan</h3>
                            <p class="text-gray-500 mb-8">Anda belum membuat laporan kejahatan. Mulai dengan membuat laporan pertama Anda.</p>
                            <a href="{{ route('crime-reports.create') }}" class="btn-danger">
                                <i class="fas fa-plus mr-2"></i>Buat Laporan Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>