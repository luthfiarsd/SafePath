<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between space-y-3 sm:space-y-0">
            <div class="flex items-center space-x-2 sm:space-x-3">
                <i class="fas fa-plus-circle text-xl sm:text-2xl text-white"></i>
                <h2 class="font-bold text-lg sm:text-xl text-white leading-tight">
                    {{ __('Buat Laporan Baru') }}
                </h2>
            </div>
            <a href="{{ route('crime-reports.index') }}" class="bg-white text-blue-600 hover:bg-blue-50 px-3 py-2 sm:px-4 rounded-lg font-semibold transition-colors flex items-center justify-center space-x-2 text-sm sm:text-base">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </x-slot>

    <div class="py-4 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-base sm:text-lg font-semibold flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Form Pelaporan Kejahatan
                    </h3>
                </div>
                <div class="p-4 sm:p-6 lg:p-8">
                    <form action="{{ route('crime-reports.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-4 sm:mb-6">
                            <div>
                                <label for="title" class="flex items-center text-xs sm:text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-heading text-blue-500 mr-2"></i>
                                    Judul Laporan
                                </label>
                                <input type="text" 
                                       id="title" 
                                       name="title" 
                                       value="{{ old('title') }}"
                                       class="w-full px-3 py-2 sm:px-4 sm:py-3 border-2 border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base"
                                       placeholder="Contoh: Pencurian motor di depan rumah"
                                       required>
                                @error('title')
                                    <p class="mt-2 text-xs sm:text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="category" class="flex items-center text-xs sm:text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-tags text-red-500 mr-2"></i>
                                    Kategori
                                </label>
                                <select id="category" 
                                        name="category" 
                                        class="w-full px-3 py-2 sm:px-4 sm:py-3 border-2 border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base"
                                        required>
                                    <option value="">-- Pilih Kategori Kejahatan --</option>
                                    <option value="theft" {{ old('category') == 'theft' ? 'selected' : '' }}>🔓 Pencurian</option>
                                    <option value="assault" {{ old('category') == 'assault' ? 'selected' : '' }}>👊 Penyerangan</option>
                                    <option value="vandalism" {{ old('category') == 'vandalism' ? 'selected' : '' }}>🎨 Vandalisme</option>
                                    <option value="fraud" {{ old('category') == 'fraud' ? 'selected' : '' }}>💳 Penipuan</option>
                                    <option value="drug_related" {{ old('category') == 'drug_related' ? 'selected' : '' }}>💊 Terkait Narkoba</option>
                                    <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>📝 Lainnya</option>
                                </select>
                                @error('category')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="description" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-file-alt text-green-500 mr-2"></i>
                                Deskripsi Kejadian
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="5"
                                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                      placeholder="Jelaskan secara detail kronologi kejadian, barang yang hilang/rusak, ciri-ciri pelaku (jika ada), dan informasi penting lainnya..."
                                      required>{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="location" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                                Lokasi Kejadian
                            </label>
                            <input type="text" 
                                   id="location" 
                                   name="location" 
                                   value="{{ old('location') }}"
                                   placeholder="Contoh: Jl. Sudirman No. 123, Jakarta Pusat"
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   required>
                            @error('location')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Coordinates Section -->
                        <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-center mb-3">
                                <i class="fas fa-map text-blue-500 mr-2"></i>
                                <h4 class="text-sm font-semibold text-blue-700">Koordinat Lokasi (Opsional)</h4>
                            </div>
                            <p class="text-xs text-blue-600 mb-4">Koordinat membantu petugas menemukan lokasi dengan lebih presisi</p>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="latitude" class="block text-xs font-medium text-gray-700 mb-1">
                                        Latitude
                                    </label>
                                    <input type="number" 
                                           id="latitude" 
                                           name="latitude" 
                                           value="{{ old('latitude') }}"
                                           step="any"
                                           placeholder="-6.175392"
                                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('latitude')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="longitude" class="block text-xs font-medium text-gray-700 mb-1">
                                        Longitude
                                    </label>
                                    <input type="number" 
                                           id="longitude" 
                                           name="longitude" 
                                           value="{{ old('longitude') }}"
                                           step="any"
                                           placeholder="106.827153"
                                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('longitude')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Anonymous Option -->
                        <div class="mb-8 bg-purple-50 border border-purple-200 rounded-lg p-4">
                            <div class="flex items-start space-x-3">
                                <input type="checkbox" 
                                       id="is_anonymous" 
                                       name="is_anonymous" 
                                       value="1"
                                       {{ old('is_anonymous') ? 'checked' : '' }}
                                       class="mt-1 h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                                <div>
                                    <label for="is_anonymous" class="flex items-center text-sm font-medium text-purple-700">
                                        <i class="fas fa-user-secret mr-2"></i>
                                        Laporan Anonim
                                    </label>
                                    <p class="mt-1 text-xs text-purple-600">
                                        Identitas Anda tidak akan ditampilkan kepada publik, namun tetap dapat diakses oleh petugas untuk keperluan investigasi.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row justify-between items-center space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-200">
                            <div class="text-sm text-gray-500 flex items-center">
                                <i class="fas fa-info-circle mr-2"></i>
                                Semua laporan akan ditinjau dalam 24 jam
                            </div>
                            <div class="flex space-x-3">
                                <a href="{{ route('crime-reports.index') }}" class="btn-secondary">
                                    <i class="fas fa-times mr-2"></i>Batal
                                </a>
                                <button type="submit" class="btn-danger">
                                    <i class="fas fa-paper-plane mr-2"></i>Kirim Laporan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>