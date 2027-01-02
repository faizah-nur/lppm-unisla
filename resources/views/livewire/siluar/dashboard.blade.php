<div class="min-h-screen bg-slate-50 pt-24 pb-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="rounded-2xl bg-gradient-to-r from-emerald-900 to-emerald-700 text-white p-6 sm:p-8 shadow-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-amber-300 mb-1">
                    Portal Dosen · SILUAR UNISLA
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold">Selamat datang, {{ $user->name }}</h1>
                <p class="mt-1 text-sm text-emerald-100">
                    NIDN {{ $user->nidn }}
                    @if ($user->study_program) · {{ $user->study_program }} @endif
                    @if ($user->email) · {{ $user->email }} @endif
                </p>
            </div>
            <button type="button" wire:click="logout"
                class="self-start sm:self-center inline-flex items-center gap-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 px-4 py-2 text-sm font-semibold text-white transition">
                Keluar
            </button>
        </div>

        @if (session('siluar_success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('siluar_success') }}
            </div>
        @endif

        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Pengajuan Saya</h2>
            <p class="text-sm text-slate-500 mb-4">
                Fondasi login, role, dan database SILUAR (Tahap 1 & 2) sudah aktif. Form pengajuan lengkap, upload 4 berkas privat, verifikasi 10 aspek, dan konfirmasi penerimaan akan diaktifkan pada Tahap 3.
            </p>

            @if ($submissions->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
                    Belum ada pengajuan publikasi atas akun Anda.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">Tiket</th>
                                <th class="px-4 py-3">Judul Publikasi</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3 text-right">Dimohon</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($submissions as $row)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $row->ticket_code }}</td>
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $row->judul }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $row->category?->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-800">
                                        Rp {{ number_format((float) $row->nominal_dimohon, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            {{ $row->statusLabel() }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
