<div class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Kelola Tagihan</h1>
    <nav aria-label="Kelola tagihan" class="flex flex-wrap gap-2 border-b border-gray-200">
        <a href="{{ route('tagihan.index') }}" @class([
            'border-b-2 px-4 py-3 text-sm font-semibold',
            'border-indigo-600 text-indigo-700' => $tabAktif === 'massal',
            'border-transparent text-gray-600 hover:text-gray-900' =>
                $tabAktif !== 'massal',
        ])>
            Tagihan Massal
        </a>
        <a href="{{ route('tagihan.perorangan') }}" @class([
            'border-b-2 px-4 py-3 text-sm font-semibold',
            'border-indigo-600 text-indigo-700' => $tabAktif === 'perorangan',
            'border-transparent text-gray-600 hover:text-gray-900' =>
                $tabAktif !== 'perorangan',
        ])>
            Tagihan Perorangan
        </a>
        <a href="{{ route('tagihan.sinkronisasi') }}" @class([
            'border-b-2 px-4 py-3 text-sm font-semibold',
            'border-indigo-600 text-indigo-700' => $tabAktif === 'sinkronisasi',
            'border-transparent text-gray-600 hover:text-gray-900' =>
                $tabAktif !== 'sinkronisasi',
        ])>
            Sinkronisasi Tagihan
        </a>
    </nav>
</div>
