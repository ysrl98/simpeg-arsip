<x-app-layout>
    @section('title', 'Audit Log Aktivitas')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Jejak Audit Sistem (Activity Log)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-700">Riwayat Aktivitas User</h3>
                        <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            Total Record: {{ $logs->total() }}
                        </span>
                    </div>

                    <div class="overflow-x-auto border rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Waktu
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        User / NIP
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Deskripsi
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        IP Address
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($logs as $log)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    {{-- Kolom Waktu --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $log->created_at->format('d M Y') }}
                                        <br>
                                        <span class="text-xs">{{ $log->created_at->format('H:i:s') }}</span>
                                    </td>

                                    {{-- Kolom User --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $log->user->name ?? 'User Terhapus' }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $log->user->nip ?? '-' }}
                                        </div>
                                    </td>

                                    {{-- Kolom Aksi (Dengan Logika Warna) --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $colorClass = 'bg-gray-100 text-gray-800'; // Default
                                            
                                            if (stripos($log->action, 'Hapus') !== false) {
                                                $colorClass = 'bg-red-100 text-red-800';
                                            } elseif (stripos($log->action, 'Upload') !== false || stripos($log->action, 'Tambah') !== false) {
                                                $colorClass = 'bg-green-100 text-green-800';
                                            } elseif (stripos($log->action, 'Edit') !== false || stripos($log->action, 'Update') !== false) {
                                                $colorClass = 'bg-yellow-100 text-yellow-800';
                                            }
                                        @endphp
                                        
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $colorClass }}">
                                            {{ $log->action }}
                                        </span>
                                    </td>

                                    {{-- Kolom Deskripsi --}}
                                    <td class="px-6 py-4 text-sm text-gray-500 break-words max-w-xs">
                                        {{ $log->description }}
                                    </td>

                                    {{-- Kolom IP --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $log->ip_address }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500 bg-gray-50">
                                        <p class="text-lg font-medium">Belum ada aktivitas tercatat</p>
                                        <p class="text-sm">Sistem akan mencatat otomatis saat ada upload atau penghapusan data.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $logs->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>