@php
    $statusBadgeClasses = [
        'draft' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'review' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'verified' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'fix' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'rejected' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'part' => 'bg-orange-50 text-orange-700 ring-orange-200',
        'paid' => 'bg-cyan-50 text-cyan-800 ring-cyan-200',
        'done' => 'bg-emerald-100 text-emerald-800 ring-emerald-300',
    ];
    $rp = fn ($v) => 'Rp '.number_format((float) $v, 0, ',', '.');
@endphp

<div class="min-h-screen bg-slate-50/80 pt-20 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- HEADER & CONTROLS --}}
        <div class="rounded-2xl bg-white border border-slate-200/80 shadow-sm p-5 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="h-12 w-12 rounded-2xl bg-emerald-900 text-amber-300 font-extrabold text-base flex items-center justify-center shrink-0 shadow-sm">
                        {{ strtoupper(collect(explode(' ', preg_replace('/^(Dr\.|Prof\.|Ir\.)\s*/i', '', explode(',', $user->name)[0])))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('')) ?: 'DS' }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-emerald-800 ring-1 ring-inset ring-emerald-200">
                                Portal Dosen SILUAR
                            </span>
                            @if ($currentPeriod)
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $currentPeriod->is_locked ? 'bg-slate-100 text-slate-600 ring-slate-200' : 'bg-amber-50 text-amber-800 ring-amber-200' }}">
                                    {{ $currentPeriod->is_locked ? 'Seleksi ditutup' : 'Seleksi terbuka' }}
                                </span>
                            @endif
                        </div>
                        <h1 class="mt-1.5 text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                            {{ $activeTab === 'dashboard' ? 'Pengajuan Saya' : 'Daftar Pengajuan Luaran' }}
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                            <span class="font-semibold text-slate-700">{{ $user->name }}</span>
                            · NIDN {{ $user->nidn }}
                            @if ($user->study_program) · {{ $user->study_program }} @endif
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    {{-- Pemilih Periode --}}
                    <div class="relative">
                        <select wire:model.live="selectedPeriodId" aria-label="Pilih Periode"
                            class="rounded-xl border border-slate-300 bg-white pl-3 pr-9 py-2 text-sm font-medium text-slate-700 shadow-2xs focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                            @foreach ($periods as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Notifikasi --}}
                    <div class="relative">
                        <button type="button" wire:click="toggleNotifications" aria-label="Notifikasi"
                            class="relative inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 hover:text-emerald-800 transition">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @if ($notifications->isNotEmpty())
                                <span class="absolute -top-1 -right-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-400 px-1 text-[10px] font-bold text-emerald-950 ring-2 ring-white">
                                    {{ $notifications->count() }}
                                </span>
                            @endif
                        </button>

                        @if ($showNotifications)
                            <div class="absolute right-0 mt-2 w-80 max-w-[90vw] rounded-2xl bg-white shadow-xl border border-slate-200 z-40 overflow-hidden">
                                <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 bg-slate-50">
                                    <span class="text-sm font-bold text-slate-900">Tindak Lanjut Anda</span>
                                    <button type="button" wire:click="toggleNotifications" class="text-slate-400 hover:text-slate-700 text-xs font-semibold">Tutup</button>
                                </div>
                                <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                    @forelse ($notifications as $notif)
                                        <button type="button" wire:click="openDetail({{ $notif->id }})"
                                            class="w-full text-left px-4 py-3 hover:bg-emerald-50/50 transition">
                                            <div class="text-xs font-bold text-slate-900 line-clamp-2">{{ $notif->judul }}</div>
                                            <div class="mt-1 text-[11px] font-semibold {{ $notif->status === 'paid' ? 'text-cyan-700' : 'text-amber-700' }}">
                                                {{ $notif->status === 'paid' ? 'Konfirmasi dana diterima' : 'Periksa catatan revisi' }}
                                                · {{ $notif->ticket_code }}
                                            </div>
                                        </button>
                                    @empty
                                        <p class="px-4 py-6 text-center text-xs text-slate-500">Tidak ada tindak lanjut baru.</p>
                                    @endforelse
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($currentPeriod && ! $currentPeriod->is_locked)
                        <button type="button" wire:click="openCreateForm"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2 text-sm shadow-sm transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Ajukan Luaran</span>
                        </button>
                    @endif

                    <button type="button" wire:click="logout"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white hover:bg-rose-50 hover:border-rose-200 hover:text-rose-700 text-slate-700 font-semibold px-3.5 py-2 text-sm transition">
                        Keluar
                    </button>
                </div>
            </div>

            {{-- TAB NAVIGASI --}}
            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-2">
                <button type="button" wire:click="switchTab('dashboard')"
                    class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition {{ $activeTab === 'dashboard' ? 'bg-emerald-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Dashboard</span>
                </button>
                <button type="button" wire:click="switchTab('claims')"
                    class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition {{ $activeTab === 'claims' ? 'bg-emerald-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Pengajuan Luaran</span>
                    <span class="rounded-full px-2 py-0.5 text-[11px] {{ $activeTab === 'claims' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $totalCount }}
                    </span>
                </button>
            </div>
        </div>

        {{-- TOAST / FLASH MESSAGE --}}
        @if ($flashMessage !== '')
            <div class="flex items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm shadow-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">
                <span>{{ $flashMessage }}</span>
                <button type="button" wire:click="dismissFlash" class="font-bold opacity-60 hover:opacity-100">&times;</button>
            </div>
        @endif

        {{-- KPI CARDS (Dashboard Tab) --}}
        @if ($activeTab === 'dashboard')
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-emerald-700 p-5 text-white shadow-md">
                    <div class="text-xs font-semibold uppercase tracking-wider text-emerald-200">Dana Disetujui</div>
                    <div class="mt-2 text-2xl font-extrabold tracking-tight">{{ $rp($totalApproved) }}</div>
                    <div class="mt-4 h-2 w-full rounded-full bg-white/20 overflow-hidden">
                        <div class="h-full rounded-full bg-amber-400 transition-all" style="width: {{ min(100, $approvedPct) }}%"></div>
                    </div>
                    <div class="mt-2 flex items-center justify-between text-xs text-emerald-100">
                        <span>Dimohon {{ $rp($totalRequested) }}</span>
                        <span class="font-bold text-amber-300">{{ number_format($approvedPct, 1, ',', '.') }}%</span>
                    </div>
                </div>

                <button type="button" wire:click="quickFilter('')"
                    class="text-left rounded-2xl bg-white border border-slate-200/80 p-5 shadow-sm hover:border-sky-300 hover:shadow transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengajuan</span>
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalCount }}</div>
                    <div class="mt-1 text-xs text-slate-500">Seluruh status periode ini</div>
                </button>

                <button type="button" wire:click="quickFilter('act')"
                    class="text-left rounded-2xl bg-white border border-slate-200/80 p-5 shadow-sm hover:border-amber-300 hover:shadow transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Tindakan Saya</span>
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $actionCount }}</div>
                    <div class="mt-1 text-xs text-slate-500">Draf, revisi, atau konfirmasi dana</div>
                </button>

                <button type="button" wire:click="quickFilter('done')"
                    class="text-left rounded-2xl bg-white border border-slate-200/80 p-5 shadow-sm hover:border-emerald-300 hover:shadow transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Selesai</span>
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $doneCount }}</div>
                    <div class="mt-1 text-xs text-slate-500">Dana sudah dikonfirmasi</div>
                </button>
            </div>
        @endif

        {{-- TABEL PENGAJUAN --}}
        <section class="rounded-2xl bg-white border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h2 class="text-base sm:text-lg font-bold text-slate-900">
                    {{ $activeTab === 'dashboard' ? 'Riwayat Pengajuan' : 'Daftar Pengajuan' }}
                </h2>
                <div class="flex flex-col sm:flex-row gap-2.5">
                    <input type="search" wire:model.live.debounce.300ms="search"
                        placeholder="Cari judul, jurnal, atau tiket..."
                        class="w-full sm:w-64 rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                    <select wire:model.live="statusFilter" aria-label="Filter status"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                        <option value="">Semua status</option>
                        <option value="act">Tindakan saya</option>
                        <option value="yes">Sudah disetujui</option>
                        @foreach (\App\Models\SiluarSubmission::STATUS_OPTIONS as $code => $label)
                            <option value="{{ $code }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Judul Publikasi</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3 text-right">Nominal Usulan</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($submissions as $row)
                            <tr wire:key="sub-{{ $row->id }}" wire:click="openDetail({{ $row->id }})"
                                class="hover:bg-emerald-50/40 cursor-pointer transition">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-800">{{ ($row->submitted_at ?? $row->created_at)?->format('d/m/Y') }}</div>
                                    <div class="font-mono text-[11px] text-slate-400">{{ $row->ticket_code }}</div>
                                </td>
                                <td class="px-5 py-4 max-w-md">
                                    <div class="font-semibold text-slate-900 line-clamp-2">{{ $row->judul }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $row->nama_jurnal ?: '-' }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-semibold {{ str_contains($row->category?->name ?? '', 'Scopus') ? 'bg-indigo-50 text-indigo-700' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $row->category?->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <div class="font-bold text-slate-900">{{ $rp($row->nominal_dimohon) }}</div>
                                    @if ((float) $row->nominal_disetujui > 0)
                                        <div class="text-[11px] font-semibold text-emerald-700">Disetujui {{ $rp($row->nominal_disetujui) }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $statusBadgeClasses[$row->status] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                        {{ $row->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <button type="button" wire:click.stop="openDetail({{ $row->id }})"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:border-emerald-500 hover:text-emerald-700 transition">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <div class="text-sm font-semibold text-slate-600">Tidak ada pengajuan pada filter/periode ini.</div>
                                    @if ($currentPeriod && ! $currentPeriod->is_locked)
                                        <button type="button" wire:click="openCreateForm"
                                            class="mt-3 inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2 text-xs transition">
                                            + Buat Pengajuan Pertama
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($submissions->hasPages())
                <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                    {{ $submissions->links() }}
                </div>
            @endif
        </section>
    </div>

    {{-- ================= MODAL DETAIL PENGAJUAN ================= --}}
    @if ($showDetailModal && $detailSubmission)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div class="w-full max-w-3xl max-h-[90vh] bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Detail Pengajuan</h3>
                        <p class="text-xs text-slate-500 font-mono">{{ $detailSubmission->ticket_code }} · {{ $detailSubmission->period?->name }}</p>
                    </div>
                    <button type="button" wire:click="closeAllModals" class="h-8 w-8 rounded-lg hover:bg-slate-200 text-slate-500 font-bold text-lg">&times;</button>
                </div>

                <div class="p-6 overflow-y-auto space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold ring-1 ring-inset {{ $statusBadgeClasses[$detailSubmission->status] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                            {{ $detailSubmission->statusLabel() }}
                        </span>
                        <span class="text-xs text-slate-500">
                            Diajukan: {{ ($detailSubmission->submitted_at ?? $detailSubmission->created_at)?->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    <div>
                        <h4 class="text-lg font-bold text-slate-900 leading-snug">{{ $detailSubmission->judul }}</h4>
                        <p class="text-sm text-slate-600 mt-1">
                            {{ $detailSubmission->nama_jurnal ?: '-' }} · <span class="font-semibold">{{ $detailSubmission->category?->name }}</span>
                        </p>
                    </div>

                    @if ($detailSubmission->catatan)
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                            <div class="font-bold text-xs uppercase tracking-wider text-amber-700 mb-1">Catatan Pemeriksa</div>
                            {{ $detailSubmission->catatan }}
                        </div>
                    @endif

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-3">
                            <div class="text-[11px] text-slate-500">Biaya Aktual</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $rp($detailSubmission->biaya_aktual) }}</div>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-3">
                            <div class="text-[11px] text-slate-500">Dimohon</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $rp($detailSubmission->nominal_dimohon) }}</div>
                        </div>
                        <div class="rounded-xl bg-emerald-50 border border-emerald-100 p-3">
                            <div class="text-[11px] text-emerald-700">Disetujui</div>
                            <div class="font-bold text-emerald-900 mt-0.5">{{ $rp($detailSubmission->nominal_disetujui) }}</div>
                        </div>
                        <div class="rounded-xl bg-sky-50 border border-sky-100 p-3">
                            <div class="text-[11px] text-sky-700">Dibayarkan</div>
                            <div class="font-bold text-sky-900 mt-0.5">{{ $rp($detailSubmission->paidAmount()) }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm border border-slate-100 rounded-xl p-4">
                        <div><span class="text-slate-500 text-xs block">Jenis Luaran</span><strong>{{ $detailSubmission->jenis_luaran }}</strong></div>
                        <div><span class="text-slate-500 text-xs block">Tanggal Terbit</span><strong>{{ $detailSubmission->tanggal_terbit?->format('d/m/Y') ?? '-' }}</strong></div>
                        <div><span class="text-slate-500 text-xs block">Penulis</span><strong>{{ $detailSubmission->penulis ?: '-' }}</strong></div>
                        <div><span class="text-slate-500 text-xs block">Nomor Invoice</span><strong>{{ $detailSubmission->no_invoice ?: '-' }}</strong></div>
                        <div><span class="text-slate-500 text-xs block">DOI</span><strong>{{ $detailSubmission->doi ?: '-' }}</strong></div>
                        <div>
                            <span class="text-slate-500 text-xs block">Tautan Publikasi</span>
                            @if ($detailSubmission->url_publikasi)
                                <a href="{{ $detailSubmission->url_publikasi }}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 font-semibold hover:underline break-all">
                                    {{ $detailSubmission->url_publikasi }}
                                </a>
                            @else
                                <strong>-</strong>
                            @endif
                        </div>
                    </div>

                    {{-- Lampiran Privat --}}
                    <div>
                        <h5 class="text-sm font-bold text-slate-900 mb-2">Lampiran Bukti (Privat)</h5>
                        @if ($detailSubmission->files->isNotEmpty())
                            <div class="flex flex-wrap gap-2">
                                @foreach ($detailSubmission->files as $file)
                                    <a href="{{ route('siluar.file.download', $file) }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-300 px-3 py-2 text-xs font-semibold text-slate-700 transition">
                                        <svg class="h-3.5 w-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                        </svg>
                                        <span>{{ $file->kindLabel() }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-slate-500">Belum ada berkas yang diunggah.</p>
                        @endif
                    </div>

                    {{-- Hasil Verifikasi 10 Aspek --}}
                    @if ($detailSubmission->checks->isNotEmpty())
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <button type="button" wire:click="toggleChecks"
                                class="w-full px-4 py-3 bg-slate-50 flex items-center justify-between text-sm font-bold text-slate-800 hover:bg-slate-100 transition">
                                <span>Hasil Verifikasi 10 Aspek ({{ $detailSubmission->checks->where('result', 'Lolos')->count() }}/10 Lolos)</span>
                                <span class="text-xs text-emerald-700">{{ $showChecks ? 'Sembunyikan' : 'Tampilkan' }}</span>
                            </button>
                            @if ($showChecks)
                                <div class="divide-y divide-slate-100 text-xs">
                                    @foreach ($detailSubmission->checks as $check)
                                        <div class="px-4 py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                            <div>
                                                <span class="font-semibold text-slate-800">{{ $check->aspect_number }}. {{ $check->aspect_label }}</span>
                                                @if ($check->note)
                                                    <div class="text-slate-500 mt-0.5">{{ $check->note }}</div>
                                                @endif
                                            </div>
                                            <span class="self-start sm:self-center inline-flex rounded-full px-2.5 py-0.5 font-semibold {{ $check->result === 'Lolos' ? 'bg-emerald-100 text-emerald-800' : ($check->result === 'Perbaikan' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                                {{ $check->result }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Riwayat Pembayaran --}}
                    @if ($detailSubmission->payments->isNotEmpty())
                        <div>
                            <h5 class="text-sm font-bold text-slate-900 mb-2">Riwayat Pembayaran</h5>
                            <div class="space-y-2">
                                @foreach ($detailSubmission->payments as $pay)
                                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-xs">
                                        <div>
                                            <span class="font-mono font-bold text-slate-800">{{ $pay->reference_no }}</span>
                                            · {{ $pay->method }} · {{ $pay->payment_date?->format('d/m/Y') }}
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <strong class="text-emerald-800">{{ $rp($pay->amount) }}</strong>
                                            @if ($pay->proof_path)
                                                <a href="{{ route('siluar.payment.proof', $pay) }}" target="_blank" rel="noopener noreferrer"
                                                    class="text-sky-700 font-semibold hover:underline">Bukti</a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($detailSubmission->confirmed_at)
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
                            Dana telah dikonfirmasi diterima oleh dosen pada {{ $detailSubmission->confirmed_at->format('d/m/Y H:i') }}.
                        </div>
                    @endif
                </div>

                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        @if ($detailSubmission->status === 'draft')
                            <button type="button" wire:click="promptDeleteDraft"
                                class="rounded-xl border border-rose-200 bg-white hover:bg-rose-50 text-rose-700 font-semibold px-3.5 py-2 text-xs transition">
                                Hapus Draf
                            </button>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" wire:click="closeAllModals"
                            class="rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-semibold px-4 py-2 text-sm transition">
                            Tutup
                        </button>
                        @if ($detailSubmission->isEditableByDosen())
                            <button type="button" wire:click="openEditForm({{ $detailSubmission->id }})"
                                class="rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2 text-sm transition">
                                Edit dan Kirim
                            </button>
                        @endif
                        @if ($detailSubmission->status === 'paid')
                            <button type="button" wire:click="promptConfirmReceipt"
                                class="rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 font-bold px-4 py-2 text-sm transition">
                                Konfirmasi Penerimaan Dana
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ================= MODAL KONFIRMASI PENERIMAAN ================= --}}
    @if ($showConfirmReceiptModal && $detailSubmission)
        <div class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-900/70">
            <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 space-y-4">
                <h3 class="text-lg font-extrabold text-slate-900">Konfirmasi Penerimaan Dana?</h3>
                <p class="text-sm text-slate-600">
                    Anda mengonfirmasi telah menerima dana sejumlah <strong>{{ $rp($detailSubmission->paidAmount()) }}</strong> untuk pengajuan <strong>{{ $detailSubmission->ticket_code }}</strong>. Status pengajuan akan berubah menjadi <strong>Selesai</strong>.
                </p>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showConfirmReceiptModal', false)"
                        class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="button" wire:click="confirmReceipt"
                        class="rounded-xl bg-emerald-700 hover:bg-emerald-800 px-4 py-2 text-sm font-semibold text-white">
                        Ya, Konfirmasi
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ================= MODAL HAPUS DRAF ================= --}}
    @if ($showDeleteDraftModal && $detailSubmission)
        <div class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-900/70">
            <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 space-y-4">
                <h3 class="text-lg font-extrabold text-slate-900">Hapus Draf Pengajuan?</h3>
                <p class="text-sm text-slate-600">
                    Draf <strong>{{ $detailSubmission->ticket_code }}</strong> beserta berkas lampirannya akan dihapus permanen.
                </p>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showDeleteDraftModal', false)"
                        class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="button" wire:click="deleteDraft"
                        class="rounded-xl bg-rose-600 hover:bg-rose-700 px-4 py-2 text-sm font-semibold text-white">
                        Hapus Draf
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ================= MODAL FORM AJUKAN / EDIT ================= --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div class="w-full max-w-3xl max-h-[92vh] bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">
                            {{ $editingSubmissionId ? 'Perbarui Pengajuan' : 'Ajukan Luaran Publikasi' }}
                        </h3>
                        @if ($currentPeriod)
                            <p class="text-xs text-slate-500">
                                {{ $currentPeriod->name }} · Rentang terbit {{ $currentPeriod->start_date->format('d/m/Y') }} – {{ $currentPeriod->end_date->format('d/m/Y') }}
                            </p>
                        @endif
                    </div>
                    <button type="button" wire:click="closeAllModals" class="h-8 w-8 rounded-lg hover:bg-slate-200 text-slate-500 font-bold text-lg">&times;</button>
                </div>

                <div class="p-6 overflow-y-auto space-y-5">
                    @if ($formError !== '')
                        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 font-medium">
                            {{ $formError }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Dosen Pengusul</label>
                            <input type="text" readonly value="{{ $user->name }} · {{ $user->nidn }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2 text-sm text-slate-700">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Luaran *</label>
                            <select wire:model="jenis_luaran"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                                @foreach (\App\Models\SiluarSubmission::PUBLICATION_KINDS as $kind)
                                    <option value="{{ $kind }}">{{ $kind }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 mb-1">Judul Artikel *</label>
                            <textarea wire:model="judul" rows="2" maxlength="400" placeholder="Masukkan judul lengkap artikel atau prosiding..."
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none"></textarea>
                            @error('judul') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Jurnal / Prosiding *</label>
                            <input type="text" wire:model="nama_jurnal" placeholder="Contoh: Jurnal Sains Peternakan"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                            @error('nama_jurnal') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Kategori Indeks *</label>
                            <select wire:model.live="category_id"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">
                                        {{ $cat->name }}{{ $cat->hasCap() ? ' (Maks. '.$rp($cat->default_cap).')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($selectedCategory && $selectedCategory->hasCap())
                                <p class="mt-1 text-[11px] text-emerald-700 font-medium">
                                    Plafon kategori: {{ $rp($selectedCategory->default_cap) }}
                                </p>
                            @endif
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Terbit *</label>
                            <input type="date" wire:model="tanggal_terbit"
                                @if ($currentPeriod) min="{{ $currentPeriod->start_date->toDateString() }}" max="{{ $currentPeriod->end_date->toDateString() }}" @endif
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                            @error('tanggal_terbit') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Daftar Penulis *</label>
                            <input type="text" wire:model="penulis" placeholder="Nama lengkap seluruh penulis"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                            @error('penulis') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Biaya Aktual (Rp) *</label>
                            <input type="number" min="0" step="1" wire:model="biaya_aktual" placeholder="Contoh: 2100000"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                            @error('biaya_aktual') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nominal Dimohon (Rp) *</label>
                            <input type="number" min="0" step="1" wire:model="nominal_dimohon" placeholder="Contoh: 1800000"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                            @error('nominal_dimohon') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nomor Invoice (opsional)</label>
                            <input type="text" wire:model="no_invoice" placeholder="INV-..."
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">DOI (opsional)</label>
                            <input type="text" wire:model="doi" placeholder="10.xxxx/..."
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 mb-1">Tautan Publikasi (opsional)</label>
                            <input type="url" wire:model="url_publikasi" placeholder="https://..."
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none">
                            @error('url_publikasi') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Upload 4 Berkas Privat --}}
                    <div class="border-t border-slate-200 pt-4">
                        <h4 class="text-sm font-bold text-slate-900">Berkas Bukti (Disimpan Privat · PDF/JPG/PNG · Maks. 10 MB)</h4>
                        <p class="text-xs text-slate-500 mt-0.5 mb-3">
                            Saat mengirim pengajuan minimal wajib melampirkan <strong>Artikel terbit</strong> dan <strong>Bukti pembayaran</strong>. Untuk lolos verifikasi 10 aspek, keempat berkas wajib lengkap.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach (\App\Models\SiluarSubmission::REQUIRED_FILE_KINDS as $kind => $label)
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        {{ $label }}
                                        @if (in_array($kind, ['artikel_terbit', 'bukti_pembayaran'], true))
                                            <span class="text-rose-600">*</span>
                                        @endif
                                    </label>
                                    @if (isset($existingFiles[$kind]))
                                        <div class="mb-1.5 flex items-center justify-between text-[11px] bg-white rounded-lg border border-emerald-200 px-2 py-1">
                                            <a href="{{ route('siluar.file.download', $existingFiles[$kind]['id']) }}" target="_blank" class="text-emerald-700 font-semibold truncate hover:underline">
                                                {{ $existingFiles[$kind]['original_name'] }}
                                            </a>
                                            <span class="text-emerald-600 ml-2 shrink-0">Tersimpan</span>
                                        </div>
                                    @endif
                                    <input type="file" wire:model="file_{{ $kind }}" accept=".pdf,.jpg,.jpeg,.png"
                                        class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-700 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-emerald-800">
                                    <div wire:loading wire:target="file_{{ $kind }}" class="mt-1 text-[11px] text-emerald-700">Mengunggah...</div>
                                    @error('file_'.$kind) <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex flex-wrap items-center justify-between gap-2">
                    <button type="button" wire:click="saveSubmission(true)" wire:loading.attr="disabled"
                        class="rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 font-semibold px-4 py-2 text-sm transition">
                        Simpan Draf
                    </button>
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="closeAllModals"
                            class="rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 font-semibold px-4 py-2 text-sm transition">
                            Batal
                        </button>
                        <button type="button" wire:click="saveSubmission(false)" wire:loading.attr="disabled"
                            class="rounded-xl bg-emerald-700 hover:bg-emerald-800 disabled:opacity-60 text-white font-semibold px-5 py-2 text-sm shadow-sm transition">
                            Kirim Pengajuan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
