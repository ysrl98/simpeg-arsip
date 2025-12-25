<x-app-layout>
    @section('title', 'Dashboard')

    <div class="bg-gradient-to-r from-kejaksaan-dark to-kejaksaan-primary rounded-xl p-6 text-white shadow-lg mb-8 relative overflow-hidden">
        <div class="absolute right-0 top-0 h-full w-1/2 bg-white opacity-5 transform skew-x-12"></div>
        <h3 class="text-2xl font-bold relative z-10">Selamat Datang, {{ Auth::user()->name }}!</h3>
        <p class="text-kejaksaan-gold text-sm mt-1 relative z-10">
            {{ Auth::user()->nip }} | {{ Auth::user()->jabatan->nama_jabatan ?? 'Pegawai' }}
        </p>
        <p class="mt-4 text-sm opacity-90 relative z-10 max-w-xl">
            Sistem Informasi Manajemen Arsip Kepegawaian (E-Arsip) Kejaksaan Negeri Banjarmasin.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-kejaksaan-gold">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">{{ $stats['card1_label'] }}</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['card1_value'] }}</p>
                </div>
                <div class="p-3 bg-green-50 rounded-full text-kejaksaan-primary">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">{{ $stats['card2_label'] }}</p>
                    <p class="text-xl font-bold text-gray-800 mt-1 line-clamp-1" title="{{ $stats['card2_value'] }}">
                        {{ $stats['card2_value'] }}
                    </p>
                </div>
                <div class="p-3 bg-blue-50 rounded-full text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">{{ $stats['card3_label'] }}</p>
                    <p class="text-xl font-bold text-gray-800 mt-1 line-clamp-1" title="{{ $stats['card3_value'] }}">
                        {{ $stats['card3_value'] }}
                    </p>
                </div>
                <div class="p-3 bg-red-50 rounded-full text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">{{ $stats['card4_label'] }}</p>
                    <p class="text-xl font-bold text-gray-800 mt-1">{{ $stats['card4_value'] }}</p>
                </div>
                <div class="p-3 bg-purple-50 rounded-full text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm lg:col-span-2">
            <h4 class="text-lg font-bold text-gray-800 mb-4">Statistik Upload ({{ date('Y') }})</h4>
            <div class="h-64">
                <canvas id="uploadChart"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h4 class="text-lg font-bold text-gray-800 mb-4">Aktivitas Terbaru</h4>
            <div class="space-y-4">
                @forelse($recentActivities as $activity)
                    <div class="flex items-start">
                        @php
                            $colors = [1 => 'bg-red-500', 2 => 'bg-yellow-500', 3 => 'bg-green-500', 4 => 'bg-blue-500', 5 => 'bg-purple-500', 6 => 'bg-gray-500'];
                            $colorClass = $colors[$activity->kategori] ?? 'bg-gray-300';
                        @endphp
                        <div class="w-2 h-2 mt-2 {{ $colorClass }} rounded-full mr-3 shrink-0"></div>
                        
                        <div class="overflow-hidden">
                            <p class="text-sm font-semibold text-gray-700 truncate" title="{{ $activity->judul }}">
                                {{ $activity->judul }}
                            </p>
                            <p class="text-[10px] text-gray-500">
                                {{ $activity->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-400 text-sm py-4">Belum ada aktivitas.</div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('uploadChart').getContext('2d');
        const chartData = @json($chartData); 

        new Chart(ctx, {
            type: 'bar', 
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Dokumen',
                    data: chartData, 
                    backgroundColor: 'rgba(21, 111, 53, 0.8)', 
                    borderColor: 'rgba(21, 111, 53, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    </script>
</x-app-layout>