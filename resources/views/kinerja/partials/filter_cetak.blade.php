<div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6">
    <form action="{{ route('kinerja.cetak') }}" method="GET" target="_blank" class="flex flex-col md:flex-row gap-4 items-end">
        
        @if(isset($user))
            <input type="hidden" name="user_id" value="{{ $user->id }}">
        @endif

        <div class="w-full md:w-auto">
            <label class="block text-xs font-bold text-gray-500 mb-1">Bulan</label>
            <select name="bulan" class="rounded-lg border-gray-300 text-sm focus:ring-kejaksaan-primary w-full md:w-40">
                @for ($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ date('n') == $i ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="w-full md:w-auto">
            <label class="block text-xs font-bold text-gray-500 mb-1">Tahun</label>
            <select name="tahun" class="rounded-lg border-gray-300 text-sm focus:ring-kejaksaan-primary w-full md:w-32">
                @for ($y = date('Y'); $y >= date('Y')-2; $y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
        </div>

        <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2 rounded-lg text-sm font-bold flex items-center gap-2 transition shadow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Laporan
        </button>
    </form>
</div>