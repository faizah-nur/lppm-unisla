<div class="pt-28 pb-16 bg-gray-50 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <div class="mb-6">
            <nav class="flex text-sm text-gray-500">
                <a href="{{ route('pusat-riset.index') }}" wire:navigate
                    class="hover:text-emerald-600 transition-colors font-medium">Pusat Riset</a>
                <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                        clip-rule="evenodd"></path>
                </svg>
                <span
                    class="text-gray-700 font-medium truncate max-w-[200px] md:max-w-xs">{{ $center->acronym ?? $center->name }}</span>
            </nav>
        </div>

        <!-- Header Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 p-8 mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-50 rounded-bl-full -z-10 opacity-50"></div>

            <div class="flex flex-col md:flex-row items-start gap-6">
                <div
                    class="w-16 h-16 bg-emerald-600 rounded-2xl flex items-center justify-center text-white shrink-0 shadow-lg">
                    @svg($center->icon ?? 'heroicon-o-beaker', 'w-8 h-8')
                </div>
                <div>
                    <span
                        class="inline-block bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-lg uppercase tracking-wider mb-2">
                        {{ $center->acronym }}
                    </span>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 mb-3 leading-tight">
                        {{ $center->name }}
                    </h1>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $center->description ?? 'Deskripsi belum tersedia.' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Struktur Organisasi -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h2 class="text-xl font-bold text-emerald-950">Struktur Organisasi</h2>
            </div>

            <div class="p-6 space-y-8">
                <!-- Ketua & Sekretaris -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($center->members->whereIn('role', ['Ketua', 'Sekretaris']) as $leader)
                        <div class="flex items-center gap-4 p-4 rounded-2xl border border-emerald-100 bg-emerald-50/30">
                            <div class="w-12 h-12 rounded-full bg-emerald-600 text-white flex items-center justify-center text-lg font-bold shrink-
                            <div class="w-12
                                h-12 rounded-full bg-emerald-600 text-white flex items-center justify-center text-lg
                                font-bold shrink-0">
                                {{ substr($leader->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider mb-0.5">
                                    {{ $leader->role }}</p>
                                <p class="text-sm font-semibold text-gray-900 leading-snug">{{ $leader->name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Daftar Anggota Biasa -->
                <div>
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        Anggota
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @forelse ($center->members->where('role', 'Anggota') as $member)
                            <div
                                class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 bg-gray-50/50 hover:bg-gray-50 transition-colors">
                                <div
                                    class="w-9 h-9 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-sm font-bold shrink-0">
                                    {{ substr($member->name, 0, 1) }}
                                </div>
                                <p class="text-sm text-gray-700 font-medium leading-snug">{{ $member->name }}</p>
                            </div>
                        @empty
                            <div
                                class="col-span-full text-center py-6 text-gray-400 text-sm border border-dashed border-gray-200 rounded-xl">
                                Belum ada anggota terdaftar.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
