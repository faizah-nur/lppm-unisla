@php
    $standard = $settings['standard_fields'] ?? [];
    $lookupEnabled = !empty($standard['nip_nidn']['enabled']) && !empty($settings['enable_lecturer_lookup']);
    $isFormDisabled = $isBeforeOpen || $isClosed;
@endphp

<div class="pt-28 pb-16 bg-slate-50 min-h-screen">
    <div class="max-w-3xl w-full mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Info Event Singkat --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('event.list') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-emerald-700 hover:text-emerald-900 transition-colors mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar Event
                </a>
                <p class="text-sm font-semibold text-emerald-700">{{ $event->title }}</p>
                @if ($event->event_date || $event->location)
                    <p class="text-xs text-slate-500 mt-0.5">
                        @if ($event->event_date)
                            {{ $event->event_date->translatedFormat('d F Y, H:i') }} WIB
                        @endif
                        @if ($event->event_date && $event->location)
                            •
                        @endif
                        {{ $event->location }}
                    </p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8">

            {{-- Header Formulir --}}
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold text-emerald-950 tracking-tight">
                    {{ $settings['form_title'] ?? 'Formulir Pendaftaran Peserta' }}
                </h1>
                @if (!empty($settings['form_subtitle']))
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        {{ $settings['form_subtitle'] }}
                    </p>
                @endif
            </div>

            {{-- Kotak Informasi / Catatan Penting --}}
            @if (!empty($settings['form_notice']))
                <div class="mb-7 rounded-xl bg-emerald-50/70 border border-emerald-200/80 px-4 py-3.5 text-sm text-emerald-950 leading-relaxed">
                    {!! nl2br(e($settings['form_notice'])) !!}
                </div>
            @endif

            {{-- Alert Sukses / Error --}}
            @if (session()->has('message'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 text-emerald-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="font-medium text-sm">{{ session('message') }}</span>
                </div>
            @endif

            @if (session()->has('error_message'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-xl text-sm font-medium">
                    {{ session('error_message') }}
                </div>
            @endif

            <form wire:submit="register" class="space-y-8">

                {{-- BAGIAN 1: IDENTITAS PESERTA --}}
                <div>
                    <div class="flex items-center gap-3 mb-5">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-emerald-900 text-white text-sm font-bold shrink-0">
                            1
                        </span>
                        <h2 class="text-lg font-bold text-emerald-950">
                            {{ $settings['standard_section_title'] ?? 'Identitas peserta' }}
                        </h2>
                    </div>

                    <div class="space-y-5">
                        {{-- Field NIDN / NIP (pemeriksaan SIAKAD otomatis saat mengetik jika diaktifkan) --}}
                        @if (!empty($standard['nip_nidn']['enabled']))
                            <div>
                                <label class="block text-sm font-semibold text-emerald-950 mb-1.5">
                                    {{ $standard['nip_nidn']['label'] ?? 'NIDN / ID Dosen UNISLA' }}
                                    @if (!empty($standard['nip_nidn']['required']))
                                        <span class="text-red-500">*</span>
                                    @endif
                                </label>

                                <div class="relative">
                                    @if ($lookupEnabled)
                                        <input
                                            type="text"
                                            wire:model.live.debounce.500ms="nip_nidn"
                                            @disabled($isFormDisabled)
                                            placeholder="{{ $standard['nip_nidn']['placeholder'] ?? 'Masukkan NIDN atau ID resmi' }}"
                                            class="w-full border border-slate-300 rounded-xl shadow-xs text-sm py-2.5 pl-3.5 pr-10 focus:border-emerald-600 focus:ring-emerald-600 disabled:bg-slate-100 disabled:text-slate-500"
                                        >
                                        <div
                                            wire:loading
                                            wire:target="nip_nidn"
                                            class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none"
                                        >
                                            <svg class="animate-spin h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                                            </svg>
                                        </div>
                                        @if ($isNidnValid === true)
                                            <div
                                                wire:loading.remove
                                                wire:target="nip_nidn"
                                                class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-emerald-600"
                                            >
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        @endif
                                    @else
                                        <input
                                            type="text"
                                            wire:model="nip_nidn"
                                            @disabled($isFormDisabled)
                                            placeholder="{{ $standard['nip_nidn']['placeholder'] ?? 'Masukkan NIDN atau ID resmi' }}"
                                            class="w-full border border-slate-300 rounded-xl shadow-xs text-sm py-2.5 px-3.5 focus:border-emerald-600 focus:ring-emerald-600 disabled:bg-slate-100 disabled:text-slate-500"
                                        >
                                    @endif
                                </div>

                                @if ($lookupEnabled)
                                    <p wire:loading wire:target="nip_nidn" class="text-xs text-emerald-700 font-medium mt-1.5">
                                        Memeriksa data dosen di SIAKAD...
                                    </p>
                                @endif

                                @if (!empty($standard['nip_nidn']['helper_text']))
                                    <p class="text-xs text-slate-500 mt-1.5">{{ $standard['nip_nidn']['helper_text'] }}</p>
                                @endif

                                @if ($nidnMessage !== '')
                                    <p wire:loading.remove wire:target="nip_nidn" class="text-xs mt-1.5 font-medium {{ $isNidnValid === true ? 'text-emerald-700' : 'text-red-600' }}">
                                        {{ $nidnMessage }}
                                    </p>
                                @endif

                                @error('nip_nidn')
                                    <span wire:loading.remove wire:target="nip_nidn" class="text-red-600 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        @endif

                        {{-- Grid 2 Kolom Identitas --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Nama Lengkap --}}
                            <div class="{{ !$lookupEnabled ? 'md:col-span-2' : '' }}">
                                <label class="block text-sm font-semibold text-emerald-950 mb-1.5">
                                    {{ $standard['full_name']['label'] ?? 'Nama lengkap dan gelar' }}
                                    <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    wire:model="full_name"
                                    @readonly($nameLockedByLookup)
                                    @disabled($isFormDisabled)
                                    placeholder="{{ $standard['full_name']['placeholder'] ?? 'Nama lengkap' }}"
                                    class="w-full border rounded-xl text-sm py-2.5 px-3.5 transition-colors {{ $nameLockedByLookup ? 'bg-slate-50 border-slate-200 text-slate-700 cursor-not-allowed' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-600' }} disabled:bg-slate-100"
                                >
                                @if (!empty($standard['full_name']['helper_text']))
                                    <p class="text-xs text-slate-500 mt-1">{{ $standard['full_name']['helper_text'] }}</p>
                                @endif
                                @error('full_name')
                                    <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- NIDN Tercatat (ditampilkan jika mode Periksa Dosen aktif) --}}
                            @if ($lookupEnabled)
                                <div>
                                    <label class="block text-sm font-semibold text-emerald-950 mb-1.5">NIDN tercatat</label>
                                    <input
                                        type="text"
                                        value="{{ $verified_nidn }}"
                                        readonly
                                        placeholder="Terisi dari database"
                                        class="w-full border border-slate-200 bg-slate-50 text-slate-700 rounded-xl text-sm py-2.5 px-3.5 cursor-not-allowed"
                                    >
                                </div>
                            @endif

                            {{-- Fakultas --}}
                            @if (!empty($standard['faculty']['enabled']))
                                <div>
                                    <label class="block text-sm font-semibold text-emerald-950 mb-1.5">
                                        {{ $standard['faculty']['label'] ?? 'Fakultas' }}
                                        @if (!empty($standard['faculty']['required']))
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    <input
                                        type="text"
                                        wire:model="faculty"
                                        @readonly($facultyLockedByLookup)
                                        @disabled($isFormDisabled)
                                        placeholder="{{ $standard['faculty']['placeholder'] ?? 'Nama fakultas / unit' }}"
                                        class="w-full border rounded-xl text-sm py-2.5 px-3.5 transition-colors {{ $facultyLockedByLookup ? 'bg-slate-50 border-slate-200 text-slate-700 cursor-not-allowed' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-600' }} disabled:bg-slate-100"
                                    >
                                    @if (!empty($standard['faculty']['helper_text']))
                                        <p class="text-xs text-slate-500 mt-1">{{ $standard['faculty']['helper_text'] }}</p>
                                    @endif
                                    @error('faculty')
                                        <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif

                            {{-- Program Studi --}}
                            @if (!empty($standard['study_program']['enabled']))
                                <div>
                                    <label class="block text-sm font-semibold text-emerald-950 mb-1.5">
                                        {{ $standard['study_program']['label'] ?? 'Program studi' }}
                                        @if (!empty($standard['study_program']['required']))
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    <input
                                        type="text"
                                        wire:model="study_program"
                                        @readonly($studyProgramLockedByLookup)
                                        @disabled($isFormDisabled)
                                        placeholder="{{ $standard['study_program']['placeholder'] ?? 'Nama program studi' }}"
                                        class="w-full border rounded-xl text-sm py-2.5 px-3.5 transition-colors {{ $studyProgramLockedByLookup ? 'bg-slate-50 border-slate-200 text-slate-700 cursor-not-allowed' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-600' }} disabled:bg-slate-100"
                                    >
                                    @if (!empty($standard['study_program']['helper_text']))
                                        <p class="text-xs text-slate-500 mt-1">{{ $standard['study_program']['helper_text'] }}</p>
                                    @endif
                                    @error('study_program')
                                        <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif

                            {{-- Email Aktif --}}
                            <div class="{{ empty($standard['whatsapp']['enabled']) ? 'md:col-span-2' : '' }}">
                                <label class="block text-sm font-semibold text-emerald-950 mb-1.5">
                                    {{ $standard['email']['label'] ?? 'Email aktif' }}
                                    <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="email"
                                    wire:model="email"
                                    @disabled($isFormDisabled)
                                    placeholder="{{ $standard['email']['placeholder'] ?? 'nama@unisla.ac.id atau email aktif' }}"
                                    class="w-full border border-slate-300 rounded-xl text-sm py-2.5 px-3.5 focus:border-emerald-600 focus:ring-emerald-600 disabled:bg-slate-100"
                                >
                                @if (!empty($standard['email']['helper_text']))
                                    <p class="text-xs text-slate-500 mt-1">{{ $standard['email']['helper_text'] }}</p>
                                @endif
                                @error('email')
                                    <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Nomor WhatsApp --}}
                            @if (!empty($standard['whatsapp']['enabled']))
                                <div>
                                    <label class="block text-sm font-semibold text-emerald-950 mb-1.5">
                                        {{ $standard['whatsapp']['label'] ?? 'Nomor WhatsApp' }}
                                        @if (!empty($standard['whatsapp']['required']))
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    <input
                                        type="text"
                                        wire:model="whatsapp"
                                        @disabled($isFormDisabled)
                                        placeholder="{{ $standard['whatsapp']['placeholder'] ?? '08xxxxxxxxxx' }}"
                                        class="w-full border border-slate-300 rounded-xl text-sm py-2.5 px-3.5 focus:border-emerald-600 focus:ring-emerald-600 disabled:bg-slate-100"
                                    >
                                    @if (!empty($standard['whatsapp']['helper_text']))
                                        <p class="text-xs text-slate-500 mt-1">{{ $standard['whatsapp']['helper_text'] }}</p>
                                    @endif
                                    @error('whatsapp')
                                        <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- BAGIAN 2+: BAGIAN DINAMIS KUSTOM PER EVENT --}}
                @foreach ($sections as $sectionIndex => $section)
                    <div class="pt-6 border-t border-slate-100">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-emerald-900 text-white text-sm font-bold shrink-0">
                                {{ $sectionIndex + 2 }}
                            </span>
                            <h2 class="text-lg font-bold text-emerald-950">
                                {{ $section['section_title'] }}
                            </h2>
                        </div>

                        @if (!empty($section['section_description']))
                            <p class="text-sm text-slate-600 mb-5 ml-11">{{ $section['section_description'] }}</p>
                        @else
                            <div class="mb-5"></div>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            @foreach ($section['fields'] as $field)
                                @php
                                    $key = $field['key'];
                                    $colSpan = $field['width'] === 'half' ? 'md:col-span-1' : 'md:col-span-2';
                                @endphp

                                <div class="{{ $colSpan }}" wire:key="custom-field-{{ $key }}">
                                    @if ($field['type'] !== 'checkbox')
                                        <label class="block text-sm font-semibold text-emerald-950 mb-1.5">
                                            {{ $field['label'] }}
                                            @if ($field['required'])
                                                <span class="text-red-500">*</span>
                                            @endif
                                        </label>
                                    @endif

                                    @if ($field['type'] === 'textarea')
                                        <textarea
                                            rows="3"
                                            wire:model="customValues.{{ $key }}"
                                            @disabled($isFormDisabled)
                                            placeholder="{{ $field['placeholder'] }}"
                                            class="w-full border border-slate-300 rounded-xl text-sm py-2.5 px-3.5 focus:border-emerald-600 focus:ring-emerald-600 disabled:bg-slate-100"
                                        ></textarea>

                                    @elseif ($field['type'] === 'select')
                                        <select
                                            wire:model="customValues.{{ $key }}"
                                            @disabled($isFormDisabled)
                                            class="w-full border border-slate-300 rounded-xl text-sm py-2.5 px-3.5 bg-white focus:border-emerald-600 focus:ring-emerald-600 disabled:bg-slate-100"
                                        >
                                            <option value="">{{ $field['placeholder'] ?: '-- Pilih salah satu --' }}</option>
                                            @foreach ($field['options'] as $option)
                                                <option value="{{ $option }}">{{ $option }}</option>
                                            @endforeach
                                        </select>

                                    @elseif ($field['type'] === 'radio')
                                        <div class="space-y-2 pt-1">
                                            @foreach ($field['options'] as $option)
                                                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                                                    <input
                                                        type="radio"
                                                        value="{{ $option }}"
                                                        wire:model="customValues.{{ $key }}"
                                                        @disabled($isFormDisabled)
                                                        class="text-emerald-700 focus:ring-emerald-600 border-slate-300"
                                                    >
                                                    <span>{{ $option }}</span>
                                                </label>
                                            @endforeach
                                        </div>

                                    @elseif ($field['type'] === 'checkbox')
                                        <label class="flex items-start gap-3 text-sm text-slate-700 cursor-pointer pt-1">
                                            <input
                                                type="checkbox"
                                                wire:model="customValues.{{ $key }}"
                                                @disabled($isFormDisabled)
                                                class="mt-0.5 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600"
                                            >
                                            <span class="font-medium text-emerald-950">
                                                {{ $field['label'] }}
                                                @if ($field['required'])
                                                    <span class="text-emerald-900 font-semibold">(Wajib)</span>
                                                @endif
                                            </span>
                                        </label>

                                    @elseif ($field['type'] === 'file')
                                        @php
                                            $uploadedTemp = $customFiles[$key] ?? null;
                                            $acceptAttr = collect($field['allowed_extensions'])->map(fn ($ext) => '.'.$ext)->implode(',');
                                        @endphp
                                        <div class="rounded-xl border border-dashed border-emerald-200 bg-emerald-50/20 p-5">
                                            <div class="flex items-center gap-2 text-sm font-bold text-emerald-950 mb-1.5">
                                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                </svg>
                                                <span>{{ $field['dropzone_title'] }}</span>
                                            </div>

                                            @if ($field['helper_text'] !== '')
                                                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                                                    {{ $field['helper_text'] }}
                                                </p>
                                            @else
                                                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                                                    Format {{ strtoupper(implode(', ', $field['allowed_extensions'])) }}, ukuran maksimal {{ $field['max_size_mb'] }} MB.
                                                </p>
                                            @endif

                                            <div class="bg-white border border-slate-200 rounded-lg px-3 py-2">
                                                <input
                                                    type="file"
                                                    wire:model="customFiles.{{ $key }}"
                                                    accept="{{ $acceptAttr }}"
                                                    @disabled($isFormDisabled)
                                                    class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-800 hover:file:bg-slate-100 cursor-pointer disabled:opacity-60"
                                                >
                                            </div>

                                            <div class="mt-2 text-xs">
                                                <div wire:loading wire:target="customFiles.{{ $key }}" class="text-emerald-700 font-medium">
                                                    Mengunggah berkas...
                                                </div>
                                                <div wire:loading.remove wire:target="customFiles.{{ $key }}">
                                                    @if ($uploadedTemp)
                                                        <span class="text-emerald-700 font-medium">
                                                            Berkas siap: {{ $uploadedTemp->getClientOriginalName() }}
                                                        </span>
                                                    @else
                                                        <span class="text-slate-400">Belum ada berkas dipilih.</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                    @else
                                        <input
                                            type="{{ in_array($field['type'], ['number', 'date'], true) ? $field['type'] : 'text' }}"
                                            wire:model="customValues.{{ $key }}"
                                            @disabled($isFormDisabled)
                                            placeholder="{{ $field['placeholder'] }}"
                                            class="w-full border border-slate-300 rounded-xl text-sm py-2.5 px-3.5 focus:border-emerald-600 focus:ring-emerald-600 disabled:bg-slate-100"
                                        >
                                    @endif

                                    @if ($field['helper_text'] !== '' && $field['type'] !== 'file')
                                        <p class="text-xs text-slate-500 mt-1">{{ $field['helper_text'] }}</p>
                                    @endif

                                    @php
                                        $errorKey = $field['type'] === 'file' ? 'customFiles.'.$key : 'customValues.'.$key;
                                    @endphp
                                    @error($errorKey)
                                        <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                {{-- Pernyataan Persetujuan --}}
                @if (!empty($settings['require_consent']) && !empty($settings['consent_text']))
                    <div class="pt-4 border-t border-slate-100">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input
                                type="checkbox"
                                wire:model="consent_agreed"
                                @disabled($isFormDisabled)
                                class="mt-0.5 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600"
                            >
                            <span class="text-sm text-slate-600 leading-relaxed">
                                {{ $settings['consent_text'] }}
                                <strong class="text-emerald-950 font-semibold">(Wajib)</strong>
                            </span>
                        </label>
                        @error('consent_agreed')
                            <span class="text-red-600 text-xs mt-1.5 block">{{ $message }}</span>
                        @enderror
                    </div>
                @endif

                {{-- Tombol Submit & Status Penutupan --}}
                <div class="pt-2">
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        @disabled($isFormDisabled)
                        class="w-full font-bold py-3.5 px-5 rounded-xl transition-colors flex justify-center items-center gap-2 text-base
                        {{ $isFormDisabled ? 'bg-emerald-700/60 text-white cursor-not-allowed' : 'bg-emerald-800 hover:bg-emerald-900 text-white shadow-sm' }}"
                    >
                        <span wire:loading.remove wire:target="register">
                            {{ $settings['submit_button_text'] ?? 'Kirim Pendaftaran →' }}
                        </span>
                        <span wire:loading wire:target="register">Memproses pendaftaran...</span>
                    </button>

                    @if ($isClosed)
                        <p class="text-sm text-red-700 font-medium mt-3">
                            Pendaftaran telah ditutup.
                        </p>
                    @elseif ($isBeforeOpen)
                        <p class="text-sm text-amber-700 font-medium mt-3">
                            Pendaftaran belum dibuka (mulai {{ $event->registration_start->translatedFormat('d F Y, H:i') }} WIB).
                        </p>
                    @endif
                </div>

            </form>
        </div>
    </div>
</div>
