@php
    $sumberLabels = \App\Models\Grant::kategoriSumberOptions();
    $sumberLabel = $sumberLabels[$kategoriSumber] ?? ucwords(str_replace('_', ' ', $kategoriSumber));
    $pageTitle = $kategoriKegiatan . ' ' . $sumberLabel . ' - litbangpemas';
@endphp

@section('title', $pageTitle)

<div class="bg-gray-50 min-h-screen">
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
                @if ($kategoriKegiatan === 'Pengabdian')
                    <svg class="w-8 h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                @else
                    <svg class="w-8 h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                        </path>
                    </svg>
                @endif
            </div>

            <!-- Judul Utama -->
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4 capitalize">
                {{ $kategoriKegiatan }} <span
                    class="bg-gradient-to-r from-yellow-300 to-emerald-300 bg-clip-text text-transparent">{{ $sumberLabel }}</span>
            </h1>

            <!-- Deskripsi -->
            <p class="text-emerald-100/80 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                Data, visualisasi tren pengajuan, rekapitulasi status, dan daftar usulan pendanaan
                {{ strtolower($kategoriKegiatan) }} litbangpemas UNISLA.
            </p>
        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- 1. BAGIAN GRAFIK -->
        <div
            wire:key="grant-charts-{{ $kategoriKegiatan }}-{{ $kategoriSumber }}"
            wire:ignore
            x-data="{
                trenChart: null,
                statusChart: null,
                retryTimer: null,
                trenLabels: @js($chartLabels),
                trenValues: @js($chartValues),
                donutLabels: @js($donutLabels),
                donutValues: @js($donutValues),
                init() {
                    this.$nextTick(() => this.renderCharts(0));
                },
                renderCharts(attempt) {
                    if (typeof Chart === 'undefined') {
                        if (attempt < 20) {
                            this.retryTimer = setTimeout(() => this.renderCharts(attempt + 1), 150);
                        }
                        return;
                    }

                    this.destroyCharts();

                    const trenEl = this.$refs.trenCanvas;
                    if (trenEl) {
                        this.trenChart = new Chart(trenEl.getContext('2d'), {
                            type: 'line',
                            data: {
                                labels: this.trenLabels,
                                datasets: [{
                                    label: 'Jumlah Usulan',
                                    data: this.trenValues,
                                    borderColor: '#10b981',
                                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                    borderWidth: 3,
                                    tension: 0.4,
                                    fill: true,
                                    pointBackgroundColor: '#10b981',
                                    pointRadius: 4,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: { stepSize: 1 }
                                    },
                                    x: {
                                        grid: { display: false }
                                    }
                                }
                            }
                        });
                    }

                    const statusEl = this.$refs.statusCanvas;
                    if (statusEl) {
                        const statusColorMap = {
                            'Submitted': '#f59e0b',
                            'Didanai': '#10b981',
                            'Selesai': '#3b82f6',
                            'Ditolak': '#ef4444',
                        };
                        const donutColors = this.donutLabels.map((label) => statusColorMap[label] || '#94a3b8');

                        this.statusChart = new Chart(statusEl.getContext('2d'), {
                            type: 'doughnut',
                            data: {
                                labels: this.donutLabels,
                                datasets: [{
                                    data: this.donutValues,
                                    backgroundColor: donutColors,
                                    borderWidth: 0,
                                    hoverOffset: 4
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                cutout: '70%',
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: {
                                            usePointStyle: true,
                                            boxWidth: 8
                                        }
                                    }
                                }
                            }
                        });
                    }
                },
                destroyCharts() {
                    if (this.trenChart) {
                        this.trenChart.destroy();
                        this.trenChart = null;
                    }
                    if (this.statusChart) {
                        this.statusChart.destroy();
                        this.statusChart = null;
                    }
                },
                destroy() {
                    if (this.retryTimer) {
                        clearTimeout(this.retryTimer);
                        this.retryTimer = null;
                    }
                    this.destroyCharts();
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8"
        >
            <!-- Tren Pengajuan (Line Chart) -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Tren Pengajuan (5 Tahun Terakhir)</h3>
                <p class="text-xs text-gray-500 mb-4">Berdasarkan tahun usulan kegiatan</p>
                <div class="relative h-64 w-full">
                    <canvas x-ref="trenCanvas"></canvas>
                </div>
            </div>

            <!-- Distribusi Status (Donut Chart) -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Distribusi Status</h3>
                <p class="text-xs text-gray-500 mb-4">Semua usulan {{ $kategoriKegiatan }}</p>
                <div class="relative flex-grow flex items-center justify-center h-64">
                    <canvas x-ref="statusCanvas"></canvas>
                </div>
            </div>
        </div>

        <!-- 2. BAGIAN FILTER & PENCARIAN -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-6 flex flex-col md:flex-row gap-4">
            <!-- Search -->
            <div class="flex-grow relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Cari judul, abstrak, ketua..."
                    class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
            </div>

            <!-- Filter Tahun -->
            <select wire:model.live="filterTahun"
                class="w-full md:w-40 border border-gray-300 rounded-xl shadow-sm focus:border-emerald-500 focus:ring-emerald-500 py-2.5 pl-3 pr-10 text-sm text-gray-700">
                <option value="">Semua Tahun</option>
                @foreach ($availableYears as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>

            <!-- Filter Status -->
            <select wire:model.live="filterStatus"
                class="w-full md:w-48 border border-gray-300 rounded-xl shadow-sm focus:border-emerald-500 focus:ring-emerald-500 py-2.5 pl-3 pr-10 text-sm text-gray-700">
                <option value="">Semua Status</option>
                @foreach (\App\Models\Grant::statusOptions() as $statusValue => $statusLabel)
                    <option value="{{ $statusValue }}">{{ $statusLabel }}</option>
                @endforeach
            </select>

            <!-- Tombol Cari (Opsional, karena Livewire sudah otomatis) -->
            <button
                class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-6 rounded-xl transition-colors text-sm shadow-sm">
                Cari
            </button>
        </div>

        <!-- 3. TABEL DATA -->
        <div
            data-pagination-section
            class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden scroll-mt-24"
            x-data="{
                /* Tooltip Hover untuk Judul (bubble hijau sesuai desain) */
                titleOpen: false,
                titleText: '',
                titleStyle: 'top: 0px; left: 0px;',
                titlePlacedBelow: false,
                titleArrowLeft: 20,

                /* Kotak Klik untuk Susunan Tim (HANYA klik, tidak hover) */
                teamOpen: false,
                teamData: null,
                teamTriggerEl: null,
                teamStyle: 'top: 0px; left: 0px;',

                showTitleTooltip(text, triggerEl) {
                    if (!text || !triggerEl) return;
                    this.titleText = text;
                    this.titleOpen = true;

                    this.$nextTick(() => {
                        const tip = this.$refs.titleTooltip;
                        if (!tip) return;

                        const rect = triggerEl.getBoundingClientRect();
                        const vw = window.innerWidth;
                        const vh = window.innerHeight;
                        const margin = 12;
                        const gap = 10;

                        const tipWidth = Math.min(tip.offsetWidth || 320, vw - margin * 2);
                        const tipHeight = tip.offsetHeight || 40;

                        let left = rect.left;
                        if (left + tipWidth > vw - margin) {
                            left = vw - margin - tipWidth;
                        }
                        if (left < margin) {
                            left = margin;
                        }

                        // Utamakan di atas teks seperti bubble tooltip; balik ke bawah jika ruang atas sempit
                        let top = rect.top - tipHeight - gap;
                        let placedBelow = false;
                        if (top < margin && rect.bottom + tipHeight + gap <= vh - margin) {
                            top = rect.bottom + gap;
                            placedBelow = true;
                        } else if (top < margin) {
                            top = margin;
                        }

                        const anchorX = Math.min(rect.left + 24, rect.right - 12);
                        const arrowLeft = Math.max(14, Math.min(tipWidth - 22, anchorX - left));

                        this.titlePlacedBelow = placedBelow;
                        this.titleArrowLeft = Math.round(arrowLeft);
                        this.titleStyle = `top: ${Math.round(top)}px; left: ${Math.round(left)}px; max-width: ${Math.min(520, Math.round(vw - margin * 2))}px;`;
                    });
                },

                hideTitleTooltip() {
                    this.titleOpen = false;
                },

                toggleTeamPopover(rawJson, triggerEl) {
                    this.hideTitleTooltip();

                    if (this.teamOpen && this.teamTriggerEl === triggerEl) {
                        this.closeTeamPopover();
                        return;
                    }

                    let payload = null;
                    try {
                        payload = typeof rawJson === 'string' ? JSON.parse(rawJson) : rawJson;
                    } catch (e) {
                        return;
                    }
                    if (!payload || !triggerEl) return;

                    this.teamData = payload;
                    this.teamTriggerEl = triggerEl;
                    this.teamOpen = true;

                    this.$nextTick(() => {
                        const card = this.$refs.teamPopover;
                        if (!card) return;

                        const rect = triggerEl.getBoundingClientRect();
                        const vw = window.innerWidth;
                        const vh = window.innerHeight;
                        const margin = 12;
                        const gap = 8;

                        const cardWidth = Math.min(card.offsetWidth || 340, vw - margin * 2);
                        const cardHeight = card.offsetHeight || 200;

                        let left = rect.left;
                        if (left + cardWidth > vw - margin) {
                            left = vw - margin - cardWidth;
                        }
                        if (left < margin) {
                            left = margin;
                        }

                        let top = rect.bottom + gap;
                        if (top + cardHeight > vh - margin && rect.top - cardHeight - gap >= margin) {
                            top = rect.top - cardHeight - gap;
                        } else if (top + cardHeight > vh - margin) {
                            top = Math.max(margin, vh - margin - cardHeight);
                        }

                        this.teamStyle = `top: ${Math.round(top)}px; left: ${Math.round(left)}px; max-width: ${Math.round(vw - margin * 2)}px;`;
                    });
                },

                closeTeamPopover() {
                    this.teamOpen = false;
                    this.teamTriggerEl = null;
                },

                closeAll() {
                    this.hideTitleTooltip();
                    this.closeTeamPopover();
                }
            }"
            x-on:scroll.window="closeAll()"
            x-on:resize.window="closeAll()"
            x-on:keydown.escape.window="closeAll()"
        >
            <div class="overflow-x-auto" x-on:scroll="closeAll()">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-200">
                            <th class="px-4 py-4 w-10 text-center">No</th>
                            <th class="px-4 py-4">Judul</th>
                            <th class="px-4 py-4">Jenis</th>
                            <th class="px-4 py-4">Pemberi Dana</th>
                            <th class="px-4 py-4">Anggota Tim</th>
                            <th class="px-4 py-4">Institusi</th>
                            <th class="px-4 py-4">Leader / NIDN</th>
                            <th class="px-4 py-4">Dana Disetujui</th>
                            <th class="px-4 py-4">Tahun</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($grants as $index => $grant)
                            @php
                                $sumberLabelRow = \App\Models\Grant::kategoriSumberLabel($grant->kategori_sumber);
                                $teamPayload = [
                                    'ketua' => (string) $grant->nama_ketua,
                                    'nidn_ketua' => $grant->nidn_ketua ?: '-',
                                    'members' => $grant->members->map(fn ($m) => [
                                        'nama' => (string) $m->nama,
                                        'nidn' => $m->nidn ?: '-',
                                        'sinta_id' => $m->sinta_id ?: '',
                                    ])->values()->all(),
                                    'mahasiswa' => $grant->nama_mahasiswa ?: '',
                                    'nim' => $grant->nim_mahasiswa ?: '',
                                    'prodi_mhs' => $grant->prodi_mahasiswa ?: '',
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-4 text-center text-gray-500">{{ $grants->firstItem() + $index }}</td>
                                <td class="px-4 py-4 font-semibold text-gray-800 max-w-xs">
                                    <span
                                        tabindex="0"
                                        data-title="{{ $grant->judul }}"
                                        x-on:mouseenter="showTitleTooltip($el.dataset.title, $el)"
                                        x-on:mouseleave="hideTitleTooltip()"
                                        x-on:focus="showTitleTooltip($el.dataset.title, $el)"
                                        x-on:blur="hideTitleTooltip()"
                                        class="block w-full truncate hover:text-emerald-700 underline decoration-dotted decoration-emerald-400/70 underline-offset-4 cursor-default focus:outline-none"
                                    >
                                        {{ $grant->judul }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 whitespace-nowrap">
                                        {{ $sumberLabelRow }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-gray-600">
                                    {{ $grant->nama_program_hibah ?? $grant->nama_skema }}
                                </td>
                                <td class="px-4 py-4 text-gray-600">
                                    @if ($grant->members->count() > 0 || filled($grant->nama_mahasiswa))
                                        <button
                                            type="button"
                                            data-payload="{{ json_encode($teamPayload, JSON_UNESCAPED_UNICODE) }}"
                                            x-on:click.stop="toggleTeamPopover($el.dataset.payload, $el)"
                                            title="Klik untuk melihat susunan tim"
                                            class="inline-flex items-center gap-1.5 rounded-full p-1 hover:bg-emerald-50 transition-colors cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-400"
                                            aria-label="Klik untuk melihat susunan tim"
                                        >
                                            <span class="flex -space-x-2 overflow-hidden">
                                                @foreach ($grant->members->take(3) as $member)
                                                    <span class="inline-flex h-6 w-6 rounded-full ring-2 ring-white bg-emerald-500 text-white items-center justify-center text-[10px] font-bold">
                                                        {{ mb_substr($member->nama, 0, 1) }}
                                                    </span>
                                                @endforeach
                                                @if ($grant->members->count() > 3)
                                                    <span
                                                        class="inline-flex h-6 w-6 rounded-full ring-2 ring-white bg-gray-300 text-gray-700 items-center justify-center text-[10px] font-bold">
                                                        +{{ $grant->members->count() - 3 }}
                                                    </span>
                                                @endif
                                            </span>
                                            <span class="text-[11px] font-semibold text-emerald-700">
                                                {{ $grant->members->count() }}
                                            </span>
                                        </button>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-gray-600">{{ $grant->nama_institusi_penerima_dana }}</td>
                                <td class="px-4 py-4">
                                    <div class="font-medium text-gray-800">{{ $grant->nama_ketua }}</div>
                                    <div class="text-xs text-gray-500">{{ $grant->nidn_ketua }}</div>
                                </td>
                                <td class="px-4 py-4 text-gray-600 font-medium whitespace-nowrap">
                                    Rp {{ number_format($grant->dana_disetujui, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 text-gray-600">
                                    {{ $grant->thn_usulan_kegiatan }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-12 text-center text-gray-500">
                                    Tidak ada data {{ $kategoriKegiatan }} untuk kategori {{ $sumberLabel }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- TOOLTIP HOVER JUDUL (Bubble Hijau) -->
            <div
                x-ref="titleTooltip"
                x-show="titleOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-120"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                :style="titleStyle"
                class="fixed z-[9999] pointer-events-none bg-emerald-500 text-white text-xs sm:text-[13px] font-medium leading-snug px-3.5 py-2 rounded-xl shadow-lg shadow-emerald-950/20"
                role="tooltip"
            >
                <span x-text="titleText" class="block"></span>
                <span
                    class="absolute w-2.5 h-2.5 bg-emerald-500 rotate-45"
                    :class="titlePlacedBelow ? '-top-1' : '-bottom-1'"
                    :style="`left: ${titleArrowLeft}px;`"
                ></span>
            </div>

            <!-- KOTAK SUSUNAN TIM (Muncul HANYA Saat Diklik) -->
            <div
                x-ref="teamPopover"
                x-show="teamOpen"
                x-cloak
                x-on:click.outside="closeTeamPopover()"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                :style="teamStyle"
                class="fixed z-[9999] w-80 sm:w-96 rounded-2xl bg-white border border-emerald-200 shadow-2xl shadow-emerald-950/15 p-4 text-left"
                role="dialog"
                aria-label="Susunan Tim"
            >
                <template x-if="teamData">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Susunan Tim</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold"
                                    x-text="(teamData.members?.length || 0) + ' Anggota'"></span>
                            </div>
                            <button
                                type="button"
                                x-on:click="closeTeamPopover()"
                                class="w-6 h-6 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
                                aria-label="Tutup susunan tim"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Ketua -->
                        <div class="rounded-xl bg-emerald-50/70 border border-emerald-100 px-3 py-2">
                            <span class="block text-[9px] font-bold uppercase tracking-wider text-emerald-700">Ketua</span>
                            <p class="text-xs font-bold text-slate-900 mt-0.5" x-text="teamData.ketua"></p>
                            <p class="text-[11px] text-slate-500" x-text="'NIDN: ' + (teamData.nidn_ketua || '-')"></p>
                        </div>

                        <!-- Daftar Anggota -->
                        <template x-if="teamData.members && teamData.members.length > 0">
                            <div class="max-h-52 overflow-y-auto space-y-2 pr-1">
                                <template x-for="(member, idx) in teamData.members" :key="idx">
                                    <div class="flex items-start gap-2.5 rounded-lg border border-slate-100 bg-slate-50/70 px-2.5 py-2">
                                        <span class="inline-flex h-6 w-6 rounded-full bg-emerald-600 text-white text-[10px] font-bold items-center justify-center shrink-0 mt-0.5"
                                            x-text="(member.nama || '?').charAt(0).toUpperCase()"></span>
                                        <div class="min-w-0">
                                            <p class="text-xs font-semibold text-slate-900 leading-snug" x-text="member.nama"></p>
                                            <p class="text-[10px] text-slate-500 mt-0.5">
                                                <span x-text="'NIDN: ' + (member.nidn || '-')"></span>
                                                <template x-if="member.sinta_id">
                                                    <span x-text="' · SINTA: ' + member.sinta_id"></span>
                                                </template>
                                            </p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- Mahasiswa Terlibat -->
                        <template x-if="teamData.mahasiswa">
                            <div class="pt-2 border-t border-slate-100">
                                <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">Mahasiswa Terlibat</span>
                                <p class="text-xs font-semibold text-slate-800 mt-0.5" x-text="teamData.mahasiswa"></p>
                                <p class="text-[10px] text-slate-500"
                                    x-text="[teamData.nim ? 'NIM: ' + teamData.nim : '', teamData.prodi_mhs].filter(Boolean).join(' · ')"></p>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Pagination -->
            <div class="px-4 py-4 border-t border-gray-100">
                {{ $grants->links() }}
            </div>
        </div>

    </div>
</div>
