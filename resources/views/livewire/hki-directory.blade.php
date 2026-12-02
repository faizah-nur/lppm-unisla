@section('title', 'Karya Tercatat HKI - litbangpemas')

<div x-data="{ showHkiModal: false }" class="bg-gray-50 min-h-screen">
    <!-- 1. HERO SECTION -->
    <div
        class="relative bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 pt-32 pb-20 text-center text-white border-b border-emerald-800/50 overflow-hidden">
        <!-- Ornamen Dekoratif Latar Belakang -->
        <div class="absolute inset-0 opacity-20 pointer-events-none"
            style="background-image: radial-gradient(circle at 20% 30%, rgba(250,204,21,.35), transparent 40%), radial-gradient(circle at 80% 70%, rgba(16,185,129,.35), transparent 45%);">
        </div>
        <div
            class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,.04)_1px,transparent_1px)] bg-[size:48px_48px] pointer-events-none">
        </div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Ikon Hero -->
            <div
                class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-white/15 backdrop-blur-sm shadow-inner">
                <svg class="w-8 h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>

            <!-- Judul Utama -->
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4">
                Karya Tercatat <span
                    class="bg-gradient-to-r from-yellow-300 to-emerald-300 bg-clip-text text-transparent">Hak Kekayaan
                    Intelektual</span>
            </h1>

            <!-- Deskripsi -->
            <p class="text-emerald-100/80 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                Daftar paten, hak cipta, dan kekayaan intelektual sivitas akademika Universitas Islam Lamongan yang
                telah terdaftar resmi.
            </p>
        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- 1. BAGIAN GRAFIK (Tren 5 Tahun Terakhir & Distribusi Jenis HKI) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Grafik Tren Rekapan HKI (Smooth Area Line Chart) -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Rekapan HKI (5 Tahun Terakhir)</h2>
                        <p class="text-xs text-gray-500">Berdasarkan tahun permohonan karya HKI</p>
                    </div>
                    <span
                        class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 text-xs font-semibold px-3 py-1 rounded-full border border-emerald-200 w-max">
                        {{ $chartLabels[0] ?? '' }} – {{ end($chartLabels) ?: '' }}
                    </span>
                </div>

                <div wire:ignore class="relative h-64 w-full mt-auto"
                    x-data
                    x-init="
                        if (typeof Chart !== 'undefined') {
                            const canvas = $refs.hkiRecapChart;
                            const existing = Chart.getChart(canvas);
                            if (existing) existing.destroy();

                            const ctx = canvas.getContext('2d');
                            const gradient = ctx.createLinearGradient(0, 0, 0, 240);
                            gradient.addColorStop(0, 'rgba(16, 185, 129, 0.22)');
                            gradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

                            const labels = {{ \Illuminate\Support\Js::from($chartLabels) }};
                            const totals = {{ \Illuminate\Support\Js::from($chartTotals) }};
                            const hakCipta = {{ \Illuminate\Support\Js::from($chartHakCipta) }};
                            const paten = {{ \Illuminate\Support\Js::from($chartPaten) }};
                            const lainnya = {{ \Illuminate\Support\Js::from($chartLainnya) }};

                            new Chart(ctx, {
                                type: 'line',
                                data: {
                                    labels,
                                    datasets: [{
                                        label: 'Total HKI',
                                        data: totals,
                                        borderColor: '#10b981',
                                        backgroundColor: gradient,
                                        borderWidth: 2.5,
                                        tension: 0.4,
                                        fill: true,
                                        pointRadius: 2.5,
                                        pointHoverRadius: 6,
                                        pointBackgroundColor: '#10b981',
                                        pointBorderColor: '#ffffff',
                                        pointBorderWidth: 2
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    interaction: {
                                        mode: 'index',
                                        intersect: false
                                    },
                                    plugins: {
                                        legend: { display: false },
                                        tooltip: {
                                            backgroundColor: 'rgba(17, 24, 39, 0.92)',
                                            padding: 10,
                                            cornerRadius: 10,
                                            callbacks: {
                                                afterBody: (items) => {
                                                    const i = items[0]?.dataIndex ?? 0;
                                                    const lines = [
                                                        'Hak Cipta: ' + (hakCipta[i] ?? 0),
                                                        'Paten: ' + (paten[i] ?? 0)
                                                    ];
                                                    if ((lainnya[i] ?? 0) > 0) {
                                                        lines.push('Lainnya: ' + lainnya[i]);
                                                    }
                                                    return lines;
                                                }
                                            }
                                        }
                                    },
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            border: { display: false, dash: [4, 4] },
                                            grid: {
                                                color: 'rgba(229, 231, 235, 0.8)'
                                            },
                                            ticks: {
                                                precision: 0,
                                                color: '#9ca3af',
                                                font: { size: 11 }
                                            }
                                        },
                                        x: {
                                            border: { display: false },
                                            grid: { display: false },
                                            ticks: {
                                                color: '#6b7280',
                                                font: { size: 11 }
                                            }
                                        }
                                    }
                                }
                            });
                        }
                    ">
                    <canvas x-ref="hkiRecapChart"></canvas>
                </div>
            </div>

            <!-- Distribusi Jenis HKI (Donut Chart) -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
                <h3 class="text-lg font-bold text-gray-900 mb-1">Distribusi Jenis</h3>
                <p class="text-xs text-gray-500 mb-4">Semua karya HKI tercatat</p>

                @if (array_sum($donutValues) > 0)
                    <div wire:ignore class="relative flex-grow flex items-center justify-center h-64"
                        x-data
                        x-init="
                            if (typeof Chart !== 'undefined') {
                                const canvas = $refs.hkiDonutChart;
                                const existing = Chart.getChart(canvas);
                                if (existing) existing.destroy();

                                const donutLabels = {{ \Illuminate\Support\Js::from($donutLabels) }};
                                const donutValues = {{ \Illuminate\Support\Js::from($donutValues) }};
                                const donutColors = {{ \Illuminate\Support\Js::from($donutColors) }};

                                const percentLabelPlugin = {
                                    id: 'percentLabelPlugin',
                                    afterDatasetsDraw(chart) {
                                        const { ctx, data } = chart;
                                        const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                                        if (!total) return;

                                        ctx.save();
                                        chart.getDatasetMeta(0).data.forEach((arc, index) => {
                                            const value = data.datasets[0].data[index];
                                            const pct = Math.round((value / total) * 100);
                                            if (pct < 4) return;
                                            const pos = arc.tooltipPosition();
                                            ctx.fillStyle = '#ffffff';
                                            ctx.font = 'bold 11px sans-serif';
                                            ctx.textAlign = 'center';
                                            ctx.textBaseline = 'middle';
                                            ctx.fillText(pct + '%', pos.x, pos.y);
                                        });
                                        ctx.restore();
                                    }
                                };

                                new Chart(canvas.getContext('2d'), {
                                    type: 'doughnut',
                                    data: {
                                        labels: donutLabels,
                                        datasets: [{
                                            data: donutValues,
                                            backgroundColor: donutColors,
                                            borderColor: '#ffffff',
                                            borderWidth: 2,
                                            hoverOffset: 4
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        cutout: '64%',
                                        plugins: {
                                            legend: {
                                                position: 'bottom',
                                                labels: {
                                                    usePointStyle: true,
                                                    pointStyle: 'circle',
                                                    boxWidth: 8,
                                                    padding: 14,
                                                    color: '#4b5563',
                                                    font: { size: 12 }
                                                }
                                            }
                                        }
                                    },
                                    plugins: [percentLabelPlugin]
                                });
                            }
                        ">
                        <canvas x-ref="hkiDonutChart"></canvas>
                    </div>
                @else
                    <div class="flex-grow flex items-center justify-center h-64 text-xs text-gray-400">
                        Belum ada data HKI tercatat.
                    </div>
                @endif
            </div>
        </div>

        <!-- CTA Ajukan HKI (Banner Ringkas) -->
        <div
            class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 mb-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 bg-emerald-100/80 text-emerald-700 rounded-2xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Ingin Mencatatkan Karya?</h3>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                        Tim LPPM litbangpemas mendampingi proses pendaftaran HKI, dari penyiapan dokumen hingga
                        sertifikat resmi terbit.
                    </p>
                </div>
            </div>
            <button type="button" @click="showHkiModal = true"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold transition-colors shadow-md shadow-emerald-900/10 cursor-pointer shrink-0 w-full md:w-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                Ajukan HKI
            </button>
        </div>

        <!-- Bar Keterangan & Sinkronisasi -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <p class="text-xs sm:text-sm text-gray-500">
                Pengajuan berstatus draft atau dalam proses <strong>tidak ditampilkan</strong> demi kerahasiaan karya.
            </p>
            <div class="flex-shrink-0">
                <!-- Tombol Sinkron SINTA (Dummy) -->
                <button onclick="alert('Fitur integrasi API sedang dalam pengembangan.')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-emerald-200 rounded-full text-xs font-semibold text-emerald-700 hover:bg-emerald-50 transition-colors shadow-sm">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                        </path>
                    </svg>
                    SINKRON SINTA
                </button>
            </div>
        </div>

        <!-- Filter & Search -->
        <div
            class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-8 flex flex-col md:flex-row gap-4 items-center">

            <!-- Info Kategori -->
            <div class="flex gap-2">
                <div
                    class="flex items-center gap-2 bg-yellow-50/60 border border-yellow-200/80 px-3 py-1.5 rounded-lg text-sm">
                    <span class="font-bold text-gray-700">Hak Cipta</span>
                    <span
                        class="bg-yellow-200/70 text-yellow-800 px-2 py-0.5 rounded text-xs font-bold">{{ $totalHakCipta }}</span>
                </div>
                <div
                    class="flex items-center gap-2 bg-emerald-50/60 border border-emerald-200/80 px-3 py-1.5 rounded-lg text-sm">
                    <span class="font-bold text-gray-700">Paten</span>
                    <span
                        class="bg-emerald-200/70 text-emerald-800 px-2 py-0.5 rounded text-xs font-bold">{{ $totalPaten }}</span>
                </div>
            </div>

            <div class="flex-grow"></div>

            <!-- Search Input -->
            <div class="w-full md:w-72 relative">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari judul karya..."
                    class="w-full pl-4 pr-10 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
            </div>

            <!-- Dropdown Filter Jenis HKI -->
            <select wire:model.live="filterJenis"
                class="w-full md:w-44 border border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500 py-2 pl-3 pr-8 text-sm text-gray-700">
                <option value="">Semua jenis HKI</option>
                @foreach ($jenisKiList as $jenis)
                    <option value="{{ $jenis }}">{{ $jenis }}</option>
                @endforeach
            </select>

            @if ($categories->count() > 0)
                <!-- Dropdown Filter Kategori -->
                <select wire:model.live="filterKategori"
                    class="w-full md:w-48 border border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500 py-2 pl-3 pr-8 text-sm text-gray-700">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
            @endif

            <!-- Tombol Cari -->
            <button
                class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors text-sm flex items-center gap-2 shadow-sm shadow-emerald-900/10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Cari
            </button>
        </div>

        <!-- Grid HKI -->
        @if ($hkis->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($hkis as $hki)
                    <div
                        class="bg-white rounded-2xl shadow-sm hover:shadow-xl hover:border-emerald-300 transition-all duration-300 border border-gray-200 p-6 flex flex-col group">

                        <!-- Header Card -->
                        <div class="flex items-start justify-between gap-2 mb-4">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span
                                    class="bg-emerald-50 text-emerald-800 text-[10px] font-bold px-2 py-1 rounded border border-emerald-100 uppercase tracking-wider">
                                    {{ $hki->jenis_ki }}
                                </span>
                                @if ($hki->kategori)
                                    <span
                                        class="bg-gray-100 text-gray-700 text-[10px] font-semibold px-2 py-1 rounded border border-gray-200">
                                        {{ $hki->kategori }}
                                    </span>
                                @endif
                            </div>
                            <span
                                class="bg-yellow-50 text-yellow-700 text-[10px] font-bold px-2 py-1 rounded border border-yellow-200 flex items-center gap-1 shrink-0">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $hki->status }}
                            </span>
                        </div>

                        <!-- Judul -->
                        <h3
                            class="text-lg font-bold text-gray-900 mb-4 line-clamp-2 leading-snug group-hover:text-emerald-800 transition-colors">
                            {{ $hki->judul }}
                        </h3>

                        <!-- Meta Info -->
                        <div class="text-sm text-gray-600 space-y-2 mb-6">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-600/70" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span>Tahun: <strong>{{ $hki->tahun_permohonan }}</strong></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-600/70" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Sertifikat: <strong>{{ $hki->nomor_sertifikat ?? 'Belum ada' }}</strong></span>
                            </div>
                        </div>

                        <!-- Footer Card -->
                        <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between gap-2">
                            <a href="{{ route('publikasi.hki.detail', $hki->id) }}" wire:navigate
                                class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 flex items-center gap-1 group/btn">
                                Lihat Detail
                                <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>

                            @if ($hki->gdrive_url && $hki->show_gdrive_public)
                                <a href="{{ $hki->gdrive_url }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-2.5 py-1 rounded-lg border border-blue-200 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                        </path>
                                    </svg>
                                    GDrive
                                </a>
                            @else
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                        </path>
                                    </svg>
                                    @if ($hki->abstrak)
                                        1 Berkas
                                    @else
                                        Belum ada berkas
                                    @endif
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $hkis->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-2xl border border-gray-200">
                <p class="text-gray-500">Tidak ada data HKI yang ditemukan.</p>
            </div>
        @endif

    </div>

    <!-- ========================================== -->
    <!-- MODAL AJUKAN HKI                           -->
    <!-- ========================================== -->
    <div x-show="showHkiModal" style="display: none;" class="fixed inset-0 z-[999] overflow-y-auto" role="dialog"
        aria-modal="true" @keydown.escape.window="showHkiModal = false">

        <div x-show="showHkiModal" x-transition:enter="transition-opacity ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="showHkiModal = false"
            class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="showHkiModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95" @click.stop
                class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">

                <div class="bg-white px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Pilih Jenis HKI</h3>
                    <button type="button" @click="showHkiModal = false"
                        class="text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="px-6 py-6 space-y-4">
                    <p class="text-sm text-gray-600 mb-4 text-center">Silakan pilih jenis Kekayaan Intelektual yang
                        ingin Anda ajukan. Anda akan diarahkan ke WhatsApp LPPM.</p>

                    <a href="https://wa.me/6285749271441?text={{ urlencode('Halo Tim LPPM litbangpemas, saya ingin mengajukan pendaftaran *Hak Cipta*. Mohon informasi lebih lanjut mengenai persyaratan dan alurnya. Terima kasih.') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="group flex items-center p-4 border border-gray-200 rounded-xl hover:border-emerald-500 hover:bg-emerald-50 transition-all cursor-pointer">
                        <div
                            class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 text-blue-600 group-hover:bg-blue-200 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4 flex-grow">
                            <h4 class="text-base font-bold text-gray-900 group-hover:text-emerald-700">Hak Cipta</h4>
                            <p class="text-xs text-gray-500 mt-1">Untuk buku, karya seni, program komputer, dll.</p>
                        </div>
                        <svg class="w-5 h-5 text-gray-300 group-hover:text-emerald-500" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </a>

                    <a href="https://wa.me/6285749271441?text={{ urlencode('Halo Tim LPPM litbangpemas, saya ingin mengajukan pendaftaran *Paten*. Mohon informasi lebih lanjut mengenai persyaratan dan alurnya. Terima kasih.') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="group flex items-center p-4 border border-gray-200 rounded-xl hover:border-emerald-500 hover:bg-emerald-50 transition-all cursor-pointer">
                        <div
                            class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0 text-amber-600 group-hover:bg-amber-200 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4 flex-grow">
                            <h4 class="text-base font-bold text-gray-900 group-hover:text-emerald-700">Paten</h4>
                            <p class="text-xs text-gray-500 mt-1">Untuk invensi teknologi, produk, atau proses baru.
                            </p>
                        </div>
                        <svg class="w-5 h-5 text-gray-300 group-hover:text-emerald-500" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </a>
                </div>

                <div class="bg-gray-50 px-6 py-4 flex justify-end">
                    <button type="button" @click="showHkiModal = false"
                        class="px-4 py-2 text-sm font-semibold text-gray-600 hover:text-gray-900 transition-colors cursor-pointer">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
