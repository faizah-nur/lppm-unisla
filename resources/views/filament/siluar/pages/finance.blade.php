@php
    $rp = fn ($v) => 'Rp '.number_format((float) $v, 0, ',', '.');
@endphp

<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Pemilih Periode & Aksi Kas --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-4 shadow-xs">
            <div class="flex flex-wrap items-center gap-3">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-200">Periode:</label>
                <select wire:model.live="selectedPeriodId"
                    class="rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white text-sm font-medium">
                    @foreach ($periods as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} {{ $p->is_locked ? '(Ditutup)' : '(Terbuka)' }}</option>
                    @endforeach
                </select>
            </div>

            @if ($canManage && $period && ! $hasLpj)
                <x-filament::button wire:click="openCashModal" icon="heroicon-o-plus" color="primary">
                    Catat Kas Masuk
                </x-filament::button>
            @endif
        </div>

        @if ($period)
            {{-- Status Gate Pencairan --}}
            <div class="rounded-xl border px-4 py-3 text-sm {{ $readyToPay ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-amber-200 bg-amber-50 text-amber-900' }}">
                @if (! $period->is_locked)
                    <strong>Seleksi belum ditutup.</strong> Tutup seleksi pada menu <em>Periode &amp; Anggaran</em> dan arsipkan Surat RKAT &amp; Proposal untuk membuka pencairan.
                @elseif (! $readyToPay)
                    <strong>Dokumen wajib belum lengkap.</strong> Finalisasi <em>Surat Permohonan RKAT</em> dan <em>Proposal Kegiatan</em> terlebih dahulu untuk membuka pencairan.
                @else
                    <strong>Siap pencairan.</strong> Arsip Surat Permohonan RKAT dan Proposal Kegiatan sudah final.
                @endif
            </div>

            {{-- 4 KPI Buku Kas --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-4">
                    <div class="text-xs font-semibold text-slate-500 uppercase">Total Disetujui</div>
                    <div class="mt-1 text-xl font-extrabold text-slate-900 dark:text-white">{{ $rp($totals['approved']) }}</div>
                </div>
                <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-4">
                    <div class="text-xs font-semibold text-emerald-600 uppercase">Kas Masuk</div>
                    <div class="mt-1 text-xl font-extrabold text-emerald-700">{{ $rp($totals['cash']) }}</div>
                </div>
                <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-4">
                    <div class="text-xs font-semibold text-sky-600 uppercase">Dibayarkan</div>
                    <div class="mt-1 text-xl font-extrabold text-sky-700">{{ $rp($totals['spent']) }}</div>
                </div>
                <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-4">
                    <div class="text-xs font-semibold text-amber-600 uppercase">Saldo Kas</div>
                    <div class="mt-1 text-xl font-extrabold {{ $totals['balance'] >= 0 ? 'text-slate-900 dark:text-white' : 'text-rose-600' }}">{{ $rp($totals['balance']) }}</div>
                </div>
            </div>

            {{-- Tabel Penerima Pencairan --}}
            <x-filament::section heading="Pencairan per Penerima">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-slate-200 dark:border-slate-700 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="py-2.5 pr-4">Dosen</th>
                                <th class="py-2.5 pr-4">Kategori</th>
                                <th class="py-2.5 pr-4 text-right">Disetujui</th>
                                <th class="py-2.5 pr-4 text-right">Dibayar</th>
                                <th class="py-2.5 pr-4 text-right">Sisa</th>
                                <th class="py-2.5 pr-4">Status</th>
                                <th class="py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse ($recipients as $sub)
                                @php
                                    $paid = $sub->paidAmount();
                                    $left = $sub->remainingAmount();
                                @endphp
                                <tr>
                                    <td class="py-3 pr-4">
                                        <div class="font-semibold text-slate-900 dark:text-white">{{ $sub->nama }}</div>
                                        <div class="text-xs text-slate-500 font-mono">{{ $sub->ticket_code }}</div>
                                    </td>
                                    <td class="py-3 pr-4 text-xs">{{ $sub->category?->name }}</td>
                                    <td class="py-3 pr-4 text-right font-medium">{{ $rp($sub->nominal_disetujui) }}</td>
                                    <td class="py-3 pr-4 text-right text-emerald-700 font-semibold">{{ $rp($paid) }}</td>
                                    <td class="py-3 pr-4 text-right font-semibold">{{ $rp($left) }}</td>
                                    <td class="py-3 pr-4">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ $sub->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        @if ($canManage && $readyToPay && $left > 0 && in_array($sub->status, ['approved', 'part'], true))
                                            <x-filament::button size="xs" wire:click="openPaymentModal({{ $sub->id }})" color="info">
                                                Catat Bayar
                                            </x-filament::button>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-6 text-center text-sm text-slate-500">
                                        Belum ada pengajuan yang disetujui pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>

            {{-- Buku Kas (Ledger) --}}
            <x-filament::section heading="Riwayat Kas (Saldo Berjalan)">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-slate-200 dark:border-slate-700 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="py-2.5 pr-4">Tanggal</th>
                                <th class="py-2.5 pr-4">Referensi</th>
                                <th class="py-2.5 pr-4">Keterangan</th>
                                <th class="py-2.5 pr-4 text-right">Mutasi</th>
                                <th class="py-2.5 text-right">Saldo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse ($ledger as $entry)
                                <tr>
                                    <td class="py-2.5 pr-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($entry['date'])->format('d/m/Y') }}</td>
                                    <td class="py-2.5 pr-4 font-mono text-xs">{{ $entry['ref'] }}</td>
                                    <td class="py-2.5 pr-4">{{ $entry['label'] }}</td>
                                    <td class="py-2.5 pr-4 text-right font-semibold {{ $entry['type'] === 'in' ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $entry['type'] === 'in' ? '+' : '' }}{{ $rp($entry['amount']) }}
                                    </td>
                                    <td class="py-2.5 text-right font-bold">{{ $rp($entry['balance']) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-sm text-slate-500">Belum ada transaksi kas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @endif
    </div>

    {{-- Modal Kas Masuk --}}
    @if ($showCashModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-6 shadow-2xl space-y-4">
                <h3 class="text-lg font-bold">Catat Kas Masuk</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <label class="block font-semibold mb-1">Nominal (Rp)</label>
                        <input type="number" min="1" wire:model="cashAmount" class="w-full rounded-lg border-slate-300 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Sumber Dana</label>
                        <input type="text" wire:model="cashSource" class="w-full rounded-lg border-slate-300 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Tanggal</label>
                        <input type="date" wire:model="cashDate" class="w-full rounded-lg border-slate-300 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Nomor Referensi</label>
                        <input type="text" wire:model="cashRef" class="w-full rounded-lg border-slate-300 dark:bg-slate-800">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <x-filament::button color="gray" wire:click="$set('showCashModal', false)">Batal</x-filament::button>
                    <x-filament::button wire:click="saveCashEntry" color="primary">Simpan Kas Masuk</x-filament::button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Pembayaran --}}
    @if ($showPaymentModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-6 shadow-2xl space-y-4">
                <h3 class="text-lg font-bold">Catat Pembayaran Penerima</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <label class="block font-semibold mb-1">Nominal Pembayaran (Rp)</label>
                        <input type="number" min="1" wire:model="payAmount" class="w-full rounded-lg border-slate-300 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Tanggal</label>
                        <input type="date" wire:model="payDate" class="w-full rounded-lg border-slate-300 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Nomor Referensi</label>
                        <input type="text" wire:model="payRef" class="w-full rounded-lg border-slate-300 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Metode</label>
                        <select wire:model="payMethod" class="w-full rounded-lg border-slate-300 dark:bg-slate-800">
                            <option value="Transfer">Transfer</option>
                            <option value="Tunai">Tunai</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Catatan (opsional)</label>
                        <textarea wire:model="payNote" rows="2" class="w-full rounded-lg border-slate-300 dark:bg-slate-800"></textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <x-filament::button color="gray" wire:click="$set('showPaymentModal', false)">Batal</x-filament::button>
                    <x-filament::button wire:click="savePayment" color="info">Simpan Pembayaran</x-filament::button>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
