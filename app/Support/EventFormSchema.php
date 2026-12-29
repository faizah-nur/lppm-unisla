<?php

namespace App\Support;

use App\Models\Event;
use Illuminate\Support\Str;

/**
 * Shared schema helper, presets, and normalization for dynamic Event registration forms.
 */
class EventFormSchema
{
    public static function fieldTypes(): array
    {
        return [
            'text' => 'Teks Singkat (1 Baris)',
            'textarea' => 'Paragraf / Teks Panjang',
            'number' => 'Angka',
            'date' => 'Tanggal',
            'select' => 'Pilihan Dropdown',
            'radio' => 'Pilihan Tunggal (Radio)',
            'checkbox' => 'Kotak Centang (Ya/Tidak)',
            'file' => 'Upload Berkas (PDF / DOCX / Gambar)',
        ];
    }

    public static function extensionOptions(): array
    {
        return [
            'pdf' => 'PDF (.pdf)',
            'doc' => 'Word (.doc)',
            'docx' => 'Word (.docx)',
            'xls' => 'Excel (.xls)',
            'xlsx' => 'Excel (.xlsx)',
            'jpg' => 'Gambar JPG (.jpg)',
            'png' => 'Gambar PNG (.png)',
            'zip' => 'Arsip ZIP (.zip)',
        ];
    }

    public static function defaultFormSettings(): array
    {
        return [
            'form_title' => 'Formulir Pendaftaran Peserta',
            'form_subtitle' => 'Silakan lengkapi data dengan benar untuk mengikuti kegiatan ini.',
            'form_notice' => '',
            'enable_lecturer_lookup' => false,
            'strict_lecturer_lookup' => false,
            'limit_one_registration' => true,
            'standard_section_title' => 'Identitas peserta',
            'standard_fields' => [
                'nip_nidn' => [
                    'enabled' => true,
                    'required' => false,
                    'label' => 'NIDN / NIP / ID (Opsional)',
                    'placeholder' => 'Masukkan NIDN atau ID resmi',
                    'helper_text' => 'Dosen tanpa NIDN dapat menggunakan ID internal atau NIP.',
                ],
                'full_name' => [
                    'enabled' => true,
                    'required' => true,
                    'label' => 'Nama lengkap dan gelar',
                    'placeholder' => 'Nama lengkap peserta',
                    'helper_text' => 'Pastikan ejaan nama benar untuk keperluan administrasi & sertifikat.',
                ],
                'faculty' => [
                    'enabled' => true,
                    'required' => false,
                    'label' => 'Fakultas / Unit',
                    'placeholder' => 'Nama fakultas atau unit asal',
                    'helper_text' => '',
                ],
                'study_program' => [
                    'enabled' => true,
                    'required' => false,
                    'label' => 'Program studi',
                    'placeholder' => 'Nama program studi',
                    'helper_text' => '',
                ],
                'email' => [
                    'enabled' => true,
                    'required' => true,
                    'label' => 'Email aktif',
                    'placeholder' => 'nama@unisla.ac.id atau email aktif',
                    'helper_text' => 'Sertifikat / konfirmasi kegiatan dikirimkan ke alamat email ini.',
                ],
                'whatsapp' => [
                    'enabled' => true,
                    'required' => false,
                    'label' => 'Nomor WhatsApp',
                    'placeholder' => '08xxxxxxxxxx',
                    'helper_text' => '',
                ],
            ],
            'require_consent' => true,
            'consent_text' => 'Saya menyatakan data yang disampaikan benar dan menyetujui penggunaan data hanya untuk administrasi kegiatan oleh panitia LITBANG PEMAS UNISLA.',
            'submit_button_text' => 'Kirim Pendaftaran →',
        ];
    }

    public static function presetBimaClinic(): array
    {
        return [
            'form_settings' => [
                'form_title' => 'Formulir Pendaftaran Peserta',
                'form_subtitle' => 'Isi data dengan benar. Identitas dosen UNISLA diambil dari database resmi, mengikuti mekanisme pendaftaran kelompok riset.',
                'form_notice' => 'Formulir ini untuk dosen UNISLA yang tercantum dalam MASTER_DOSEN. Satu dosen hanya dapat mendaftar satu kali untuk kegiatan ini. Proposal tersimpan secara privat dan hanya ditujukan untuk panitia.',
                'enable_lecturer_lookup' => true,
                'strict_lecturer_lookup' => true,
                'limit_one_registration' => true,
                'standard_section_title' => 'Identitas dosen',
                'standard_fields' => [
                    'nip_nidn' => [
                        'enabled' => true,
                        'required' => true,
                        'label' => 'NIDN / ID Dosen UNISLA',
                        'placeholder' => 'Masukkan NIDN atau ID resmi',
                        'helper_text' => 'Dosen tanpa NIDN menggunakan ID internal yang telah disetujui admin.',
                    ],
                    'full_name' => [
                        'enabled' => true,
                        'required' => true,
                        'label' => 'Nama lengkap dan gelar',
                        'placeholder' => 'Muncul setelah pemeriksaan',
                        'helper_text' => '',
                    ],
                    'faculty' => [
                        'enabled' => true,
                        'required' => false,
                        'label' => 'Fakultas',
                        'placeholder' => 'Terisi otomatis',
                        'helper_text' => '',
                    ],
                    'study_program' => [
                        'enabled' => true,
                        'required' => false,
                        'label' => 'Program studi',
                        'placeholder' => 'Terisi otomatis',
                        'helper_text' => '',
                    ],
                    'email' => [
                        'enabled' => true,
                        'required' => true,
                        'label' => 'Email aktif',
                        'placeholder' => 'nama@unisla.ac.id atau email aktif',
                        'helper_text' => '',
                    ],
                    'whatsapp' => [
                        'enabled' => true,
                        'required' => true,
                        'label' => 'Nomor WhatsApp',
                        'placeholder' => '08xxxxxxxxxx',
                        'helper_text' => '',
                    ],
                ],
                'require_consent' => true,
                'consent_text' => 'Saya menyatakan data yang disampaikan benar dan menyetujui penggunaan identitas serta dokumen proposal hanya untuk administrasi kegiatan dan proses klinik oleh panitia LITBANG PEMAS UNISLA.',
                'submit_button_text' => 'Daftar dan Unggah Proposal →',
            ],
            'form_sections' => [
                [
                    'section_title' => 'Informasi proposal hibah BIMA',
                    'section_description' => '',
                    'fields' => [
                        [
                            'key' => 'judul_proposal_penelitian',
                            'label' => 'Judul proposal penelitian',
                            'type' => 'textarea',
                            'width' => 'full',
                            'required' => true,
                            'placeholder' => 'Tuliskan judul proposal BIMA yang dibawa untuk sesi klinik',
                            'helper_text' => '',
                            'options_text' => '',
                            'dropzone_title' => '',
                            'allowed_extensions' => ['pdf', 'docx'],
                            'max_size_mb' => 15,
                        ],
                        [
                            'key' => 'skema_bima',
                            'label' => 'Skema BIMA yang dituju (jika diketahui)',
                            'type' => 'text',
                            'width' => 'half',
                            'required' => false,
                            'placeholder' => 'Diisi sesuai skema proposal',
                            'helper_text' => '',
                            'options_text' => '',
                            'dropzone_title' => '',
                            'allowed_extensions' => ['pdf', 'docx'],
                            'max_size_mb' => 15,
                        ],
                        [
                            'key' => 'peran_dalam_proposal',
                            'label' => 'Peran dalam proposal',
                            'type' => 'select',
                            'width' => 'half',
                            'required' => true,
                            'placeholder' => 'Pilih peran',
                            'helper_text' => '',
                            'options_text' => "Ketua Pengusul\nAnggota Peneliti",
                            'dropzone_title' => '',
                            'allowed_extensions' => ['pdf', 'docx'],
                            'max_size_mb' => 15,
                        ],
                        [
                            'key' => 'unggahan_proposal_bima',
                            'label' => 'Unggah proposal BIMA',
                            'type' => 'file',
                            'width' => 'full',
                            'required' => true,
                            'placeholder' => '',
                            'helper_text' => 'Format PDF atau DOCX, ukuran maksimal 15 MB. Berkas wajib agar panitia dapat menyiapkan sesi klinik proposal.',
                            'options_text' => '',
                            'dropzone_title' => 'Lampirkan dokumen proposal',
                            'allowed_extensions' => ['pdf', 'docx'],
                            'max_size_mb' => 15,
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function presetGeneralParticipant(): array
    {
        return [
            'form_settings' => [
                'form_title' => 'Formulir Pendaftaran Peserta',
                'form_subtitle' => 'Silakan lengkapi identitas Anda di bawah ini untuk mengikuti kegiatan.',
                'form_notice' => '',
                'enable_lecturer_lookup' => false,
                'strict_lecturer_lookup' => false,
                'limit_one_registration' => true,
                'standard_section_title' => 'Identitas peserta',
                'standard_fields' => [
                    'nip_nidn' => [
                        'enabled' => true,
                        'required' => false,
                        'label' => 'NIP / NIDN / NIM (Opsional)',
                        'placeholder' => 'Masukkan nomor identitas jika ada',
                        'helper_text' => '',
                    ],
                    'full_name' => [
                        'enabled' => true,
                        'required' => true,
                        'label' => 'Nama lengkap dan gelar',
                        'placeholder' => 'Masukkan nama lengkap Anda',
                        'helper_text' => '',
                    ],
                    'faculty' => [
                        'enabled' => true,
                        'required' => false,
                        'label' => 'Fakultas / Instansi',
                        'placeholder' => 'Contoh: Fakultas Teknik / Eksternal',
                        'helper_text' => '',
                    ],
                    'study_program' => [
                        'enabled' => true,
                        'required' => false,
                        'label' => 'Program studi / Unit',
                        'placeholder' => 'Contoh: Teknik Informatika',
                        'helper_text' => '',
                    ],
                    'email' => [
                        'enabled' => true,
                        'required' => true,
                        'label' => 'Email aktif',
                        'placeholder' => 'email@contoh.com',
                        'helper_text' => 'E-sertifikat akan dikirim ke email ini setelah kegiatan selesai.',
                    ],
                    'whatsapp' => [
                        'enabled' => true,
                        'required' => true,
                        'label' => 'Nomor WhatsApp',
                        'placeholder' => '08xxxxxxxxxx',
                        'helper_text' => '',
                    ],
                ],
                'require_consent' => true,
                'consent_text' => 'Saya menyatakan data yang diisi benar dan bersedia mengikuti seluruh rangkaian kegiatan sesuai ketentuan panitia.',
                'submit_button_text' => 'Daftar Kegiatan →',
            ],
            'form_sections' => [],
        ];
    }

    public static function resolveSettings(?Event $event): array
    {
        $defaults = static::defaultFormSettings();
        $saved = is_array($event?->form_settings) ? $event->form_settings : [];

        $merged = array_replace_recursive($defaults, $saved);

        // Normalize boolean values so unchecked toggles remain booleans cleanly.
        foreach (['enable_lecturer_lookup', 'strict_lecturer_lookup', 'limit_one_registration', 'require_consent'] as $boolKey) {
            $merged[$boolKey] = (bool) ($merged[$boolKey] ?? false);
        }

        foreach ($merged['standard_fields'] as $key => $field) {
            $merged['standard_fields'][$key]['enabled'] = (bool) ($field['enabled'] ?? false);
            $merged['standard_fields'][$key]['required'] = (bool) ($field['required'] ?? false);
        }

        // Nama lengkap dan email selalu aktif sebagai minimal identitas pendaftar & pengiriman sertifikat.
        $merged['standard_fields']['full_name']['enabled'] = true;
        $merged['standard_fields']['full_name']['required'] = true;
        $merged['standard_fields']['email']['enabled'] = true;
        $merged['standard_fields']['email']['required'] = true;

        return $merged;
    }

    public static function resolveSections(?Event $event): array
    {
        $sections = is_array($event?->form_sections) ? $event->form_sections : [];
        $normalized = [];
        $usedKeys = [];

        foreach ($sections as $sectionIndex => $section) {
            if (! is_array($section)) {
                continue;
            }

            $fields = [];
            foreach (($section['fields'] ?? []) as $fieldIndex => $field) {
                if (! is_array($field)) {
                    continue;
                }

                $label = trim((string) ($field['label'] ?? ''));
                if ($label === '') {
                    continue;
                }

                $rawKey = trim((string) ($field['key'] ?? ''));
                $baseKey = Str::slug($rawKey !== '' ? $rawKey : $label, '_');
                if ($baseKey === '') {
                    $baseKey = 'field_'.($sectionIndex + 1).'_'.($fieldIndex + 1);
                }

                $uniqueKey = $baseKey;
                $suffix = 2;
                while (in_array($uniqueKey, $usedKeys, true)) {
                    $uniqueKey = $baseKey.'_'.$suffix;
                    $suffix++;
                }
                $usedKeys[] = $uniqueKey;

                $type = (string) ($field['type'] ?? 'text');
                if (! array_key_exists($type, static::fieldTypes())) {
                    $type = 'text';
                }

                $extensions = $field['allowed_extensions'] ?? ['pdf', 'docx'];
                if (! is_array($extensions) || empty($extensions)) {
                    $extensions = ['pdf', 'docx'];
                }

                $fields[] = [
                    'key' => $uniqueKey,
                    'label' => $label,
                    'type' => $type,
                    'width' => ($field['width'] ?? 'full') === 'half' ? 'half' : 'full',
                    'required' => (bool) ($field['required'] ?? false),
                    'placeholder' => (string) ($field['placeholder'] ?? ''),
                    'helper_text' => (string) ($field['helper_text'] ?? ''),
                    'options_text' => (string) ($field['options_text'] ?? ''),
                    'options' => static::parseOptions($field['options_text'] ?? ''),
                    'dropzone_title' => trim((string) ($field['dropzone_title'] ?? '')) ?: 'Lampirkan dokumen',
                    'allowed_extensions' => array_values(array_map('strtolower', $extensions)),
                    'max_size_mb' => max(1, min(50, (int) ($field['max_size_mb'] ?? 15))),
                ];
            }

            $sectionTitle = trim((string) ($section['section_title'] ?? ''));
            if ($sectionTitle === '' && empty($fields)) {
                continue;
            }

            $normalized[] = [
                'section_title' => $sectionTitle !== '' ? $sectionTitle : 'Informasi tambahan',
                'section_description' => trim((string) ($section['section_description'] ?? '')),
                'fields' => $fields,
            ];
        }

        return $normalized;
    }

    public static function parseOptions(?string $optionsText): array
    {
        if (blank($optionsText)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', (string) $optionsText) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }
}
