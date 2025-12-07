<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Laporan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($reports->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-4 py-2 text-left">ID</th>
                                        <th class="px-4 py-2 text-left">Judul</th>
                                        <th class="px-4 py-2 text-left">Pelapor</th>
                                        <th class="px-4 py-2 text-left">Kategori</th>
                                        <th class="px-4 py-2 text-left">Lokasi</th>
                                        <th class="px-4 py-2 text-left">Status</th>
                                        <th class="px-4 py-2 text-left">Tanggal</th>
                                        <th class="px-4 py-2 text-left">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reports as $report)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-2">#{{ $report->id }}</td>
                                            <td class="px-4 py-2">
                                                <div class="font-medium">{{ Str::limit($report->title, 40) }}</div>
                                                @if($report->is_anonymous)
                                                    <span class="text-xs text-purple-600">Anonim</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2">
                                                @if($report->is_anonymous)
                                                    <span class="text-gray-500 italic">Anonim</span>
                                                @else
                                                    <div>{{ $report->user->name ?? 'Tidak diketahui' }}</div>
                                                    <div class="text-xs text-gray-500">{{ $report->user->email ?? '' }}</div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2">
                                                <span class="px-2 py-1 text-xs rounded-full bg-gray-200">
                                                    {{ $report->category_label }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2">{{ Str::limit($report->location, 30) }}</td>
                                            <td class="px-4 py-2">
                                                <form action="{{ route('admin.reports.update-status', $report) }}" 
                                                      method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" 
                                                            onchange="this.form.submit()"
                                                            class="text-xs px-2 py-1 rounded-full border-0
                                                                @if($report->status === 'pending') bg-yellow-200 text-yellow-800
                                                                @elseif($report->status === 'under_investigation') bg-blue-200 text-blue-800
                                                                @elseif($report->status === 'resolved') bg-green-200 text-green-800
                                                                @else bg-gray-200 text-gray-800 @endif">
                                                        <option value="pending" {{ $report->status === 'pending' ? 'selected' : '' }}>
                                                            Menunggu
                                                        </option>
                                                        <option value="under_investigation" {{ $report->status === 'under_investigation' ? 'selected' : '' }}>
                                                            Dalam Investigasi
                                                        </option>
                                                        <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>
                                                            Selesai
                                                        </option>
                                                        <option value="closed" {{ $report->status === 'closed' ? 'selected' : '' }}>
                                                            Ditutup
                                                        </option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="px-4 py-2">
                                                <div>{{ $report->created_at->format('d/m/Y') }}</div>
                                                <div class="text-xs text-gray-500">{{ $report->created_at->format('H:i') }}</div>
                                            </td>
                                            <td class="px-4 py-2">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('crime-reports.show', $report) }}" 
                                                       class="text-blue-600 hover:text-blue-900 text-sm">
                                                        Detail
                                                    </a>
                                                    
                                                    <form action="{{ route('crime-reports.destroy', $report) }}" 
                                                          method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="text-red-600 hover:text-red-900 text-sm"
                                                                onclick="return confirm('Yakin ingin menghapus laporan ini?')">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            {{ $reports->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500">Belum ada laporan yang masuk.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>