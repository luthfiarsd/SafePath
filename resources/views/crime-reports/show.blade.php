<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <i class="fas fa-eye text-2xl text-white"></i>
                <h2 class="font-bold text-xl text-white leading-tight">
                    {{ __('Detail Laporan') }}
                </h2>
            </div>
            <a href="{{ route('crime-reports.index') }}" class="bg-white text-blue-600 hover:bg-blue-50 px-4 py-2 rounded-lg font-semibold transition-colors flex items-center space-x-2">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-semibold flex items-center">
                        <i class="fas fa-clipboard-list mr-2"></i>
                        Detail Laporan Kejahatan
                    </h3>
                </div>
                <div class="p-8">
                    <div class="mb-8 flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-4">
                                <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
                                <h3 class="text-3xl font-bold text-gray-900">{{ $crimeReport->title }}</h3>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <span class="category-badge">
                                    <i class="fas fa-tag mr-1"></i>
                                    {{ $crimeReport->getCategoryLabel() }}
                                </span>
                                <span class="status-badge-{{ $crimeReport->status }}">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    {{ $crimeReport->getStatusLabel() }}
                                </span>
                                @if($crimeReport->is_anonymous)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800 border border-purple-200">
                                        <i class="fas fa-user-secret mr-1"></i>Laporan Anonim
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="ml-6 flex flex-col space-y-3">
                            @if(!auth()->user()->canManageReports() && $crimeReport->user_id === auth()->id())
                                <a href="{{ route('crime-reports.edit', $crimeReport) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-semibold transition-colors">
                                    <i class="fas fa-edit mr-2"></i>Edit Laporan
                                </a>
                            @endif
                            
                            @if(auth()->user()->canManageReports())
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <label class="block text-sm font-semibold text-blue-800 mb-2">
                                        <i class="fas fa-tasks mr-1"></i>Update Status
                                    </label>
                                    <form action="{{ route('admin.reports.update-status', $crimeReport) }}" 
                                          method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" 
                                                onchange="this.form.submit()"
                                                class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="pending" {{ $crimeReport->status === 'pending' ? 'selected' : '' }}>
                                                🕐 Menunggu Tindak Lanjut
                                            </option>
                                            <option value="under_investigation" {{ $crimeReport->status === 'under_investigation' ? 'selected' : '' }}>
                                                🔍 Dalam Investigasi
                                            </option>
                                            <option value="resolved" {{ $crimeReport->status === 'resolved' ? 'selected' : '' }}>
                                                ✅ Diselesaikan
                                            </option>
                                            <option value="closed" {{ $crimeReport->status === 'closed' ? 'selected' : '' }}>
                                                🔒 Ditutup
                                            </option>
                                        </select>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div class="bg-gray-50 rounded-lg p-6 border-l-4 border-blue-500">
                                <h4 class="flex items-center font-bold text-gray-800 mb-3">
                                    <i class="fas fa-file-alt text-blue-500 mr-2"></i>
                                    Deskripsi Kejadian
                                </h4>
                                <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $crimeReport->description }}</p>
                            </div>

                            <div class="bg-red-50 rounded-lg p-6 border-l-4 border-red-500">
                                <h4 class="flex items-center font-bold text-gray-800 mb-3">
                                    <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                                    Lokasi Kejadian
                                </h4>
                                <p class="text-gray-700 font-medium">{{ $crimeReport->location }}</p>
                                @if($crimeReport->latitude && $crimeReport->longitude)
                                    <div class="mt-3 p-3 bg-white rounded border">
                                        <p class="text-sm text-gray-600 flex items-center">
                                            <i class="fas fa-crosshairs text-red-400 mr-2"></i>
                                            <strong>Koordinat GPS:</strong> 
                                            <span class="ml-2 font-mono">{{ $crimeReport->latitude }}, {{ $crimeReport->longitude }}</span>
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <div class="bg-green-50 rounded-lg p-6 border-l-4 border-green-500">
                                <h4 class="flex items-center font-bold text-gray-800 mb-3">
                                    <i class="fas fa-user-circle text-green-500 mr-2"></i>
                                    Informasi Pelapor
                                </h4>
                                @if($crimeReport->is_anonymous)
                                    <div class="flex items-center text-purple-700 bg-purple-100 px-3 py-2 rounded">
                                        <i class="fas fa-user-secret mr-2"></i>
                                        <span class="font-medium">Laporan Anonim - Identitas Dirahasiakan</span>
                                    </div>
                                @else
                                    <div class="space-y-2">
                                        <p class="text-gray-700 font-medium flex items-center">
                                            <i class="fas fa-user text-green-400 mr-2"></i>
                                            {{ $crimeReport->user->name ?? 'Tidak diketahui' }}
                                        </p>
                                        <p class="text-sm text-gray-600 flex items-center">
                                            <i class="fas fa-envelope text-green-400 mr-2"></i>
                                            {{ $crimeReport->user->email ?? 'Email tidak tersedia' }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <div class="bg-blue-50 rounded-lg p-6 border-l-4 border-blue-500">
                                <h4 class="flex items-center font-bold text-gray-800 mb-3">
                                    <i class="fas fa-calendar-alt text-blue-500 mr-2"></i>
                                    Waktu Pelaporan
                                </h4>
                                <p class="text-gray-700 flex items-center">
                                    <i class="fas fa-clock text-blue-400 mr-2"></i>
                                    <span class="font-medium">{{ $crimeReport->created_at->format('d F Y, H:i') }} WIB</span>
                                </p>
                                <p class="text-sm text-gray-500 mt-2">
                                    {{ $crimeReport->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            @if($crimeReport->latitude && $crimeReport->longitude)
                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                    <div class="bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-4">
                                        <h4 class="font-bold flex items-center">
                                            <i class="fas fa-map text-xl mr-2"></i>
                                            Lokasi di Peta
                                        </h4>
                                    </div>
                                    <div class="p-6">
                                        <div class="bg-gradient-to-br from-red-50 to-blue-50 h-80 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300">
                                            <div class="text-center">
                                                <i class="fas fa-map-pin text-6xl text-red-400 mb-4"></i>
                                                <h5 class="text-lg font-semibold text-gray-700 mb-2">Lokasi Kejadian</h5>
                                                <p class="text-gray-600 mb-4">{{ $crimeReport->location }}</p>
                                                <div class="bg-white px-4 py-2 rounded-lg shadow-sm inline-block">
                                                    <p class="text-sm text-gray-600 font-mono">
                                                        <i class="fas fa-crosshairs text-red-500 mr-2"></i>
                                                        {{ $crimeReport->latitude }}, {{ $crimeReport->longitude }}
                                                    </p>
                                                </div>
                                                <p class="text-xs text-gray-500 mt-4">
                                                    📍 Integrasi peta akan menampilkan lokasi tepat kejadian
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <!-- External Map Links -->
                                        <div class="mt-4 flex flex-wrap gap-2">
                                            <a href="https://www.google.com/maps?q={{ $crimeReport->latitude }},{{ $crimeReport->longitude }}" 
                                               target="_blank"
                                               class="inline-flex items-center px-3 py-2 bg-blue-100 text-blue-700 text-sm rounded-md hover:bg-blue-200 transition-colors">
                                                <i class="fas fa-external-link-alt mr-1"></i>Google Maps
                                            </a>
                                            <a href="https://www.openstreetmap.org/?mlat={{ $crimeReport->latitude }}&mlon={{ $crimeReport->longitude }}&zoom=16" 
                                               target="_blank"
                                               class="inline-flex items-center px-3 py-2 bg-green-100 text-green-700 text-sm rounded-md hover:bg-green-200 transition-colors">
                                                <i class="fas fa-external-link-alt mr-1"></i>OpenStreetMap
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                    <div class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-6 py-4">
                                        <h4 class="font-bold flex items-center">
                                            <i class="fas fa-map text-xl mr-2"></i>
                                            Lokasi di Peta
                                        </h4>
                                    </div>
                                    <div class="p-6">
                                        <div class="bg-gray-100 h-64 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300">
                                            <div class="text-center">
                                                <i class="fas fa-map-marked-alt text-4xl text-gray-400 mb-3"></i>
                                                <h5 class="text-lg font-medium text-gray-600 mb-2">Koordinat Tidak Tersedia</h5>
                                                <p class="text-gray-500 text-sm">Laporan tidak menyertakan koordinat GPS</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Report Statistics -->
                            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-4">
                                    <h4 class="font-bold flex items-center">
                                        <i class="fas fa-chart-bar text-xl mr-2"></i>
                                        Informasi Laporan
                                    </h4>
                                </div>
                                <div class="p-6">
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-center py-2 border-b">
                                            <span class="text-gray-600 flex items-center">
                                                <i class="fas fa-hashtag text-gray-400 mr-2"></i>ID Laporan
                                            </span>
                                            <span class="font-mono text-sm bg-gray-100 px-2 py-1 rounded">#{{ str_pad($crimeReport->id, 6, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b">
                                            <span class="text-gray-600 flex items-center">
                                                <i class="fas fa-tag text-gray-400 mr-2"></i>Kategori
                                            </span>
                                            <span class="category-badge">{{ $crimeReport->getCategoryLabel() }}</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b">
                                            <span class="text-gray-600 flex items-center">
                                                <i class="fas fa-tasks text-gray-400 mr-2"></i>Status
                                            </span>
                                            <span class="status-badge-{{ $crimeReport->status }}">{{ $crimeReport->getStatusLabel() }}</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2">
                                            <span class="text-gray-600 flex items-center">
                                                <i class="fas fa-eye-slash text-gray-400 mr-2"></i>Privasi
                                            </span>
                                            <span class="text-sm {{ $crimeReport->is_anonymous ? 'text-purple-600' : 'text-green-600' }}">
                                                {{ $crimeReport->is_anonymous ? 'Anonim' : 'Publik' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t-2 border-gray-200">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('crime-reports.index') }}" class="btn-secondary flex items-center space-x-2">
                                    <i class="fas fa-arrow-left"></i>
                                    <span>Kembali ke Daftar</span>
                                </a>
                                
                                @if(!auth()->user()->canManageReports() && $crimeReport->user_id === auth()->id())
                                    <a href="{{ route('crime-reports.edit', $crimeReport) }}" class="btn-primary flex items-center space-x-2">
                                        <i class="fas fa-edit"></i>
                                        <span>Edit Laporan</span>
                                    </a>
                                @endif
                            </div>
                            
                            <div class="text-sm text-gray-500 flex items-center space-x-2">
                                <i class="fas fa-info-circle"></i>
                                <span>Laporan dibuat {{ $crimeReport->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>