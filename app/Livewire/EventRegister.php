<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\SintaResearcher;
use App\Services\SiakadService;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class EventRegister extends Component
{
    use WithFileUploads;

    public Event $event;

    public array $settings = [];

    public array $sections = [];

    public string $nip_nidn = '';

    public string $verified_nidn = '';

    public string $full_name = '';

    public string $faculty = '';

    public string $study_program = '';

    public string $email = '';

    public string $whatsapp = '';

    public mixed $isNidnValid = null;

    public string $nidnMessage = '';

    public bool $nameLockedByLookup = false;

    public bool $facultyLockedByLookup = false;

    public bool $studyProgramLockedByLookup = false;

    public array $customValues = [];

    public array $customFiles = [];

    public bool $consent_agreed = false;

    public bool $isBeforeOpen = false;

    public bool $isClosed = false;

    public function mount($eventId): void
    {
        $this->event = Event::findOrFail($eventId);
        $this->settings = $this->event->resolvedFormSettings();
        $this->sections = $this->event->resolvedFormSections();

        $this->refreshRegistrationWindow();
        $this->initializeCustomDefaults();
    }

    protected function refreshRegistrationWindow(): void
    {
        $now = now();
        $this->isBeforeOpen = $this->event->registration_start !== null && $now->lt($this->event->registration_start);
        $this->isClosed = $this->event->registration_end !== null && $now->gt($this->event->registration_end);
    }

    protected function initializeCustomDefaults(): void
    {
        foreach ($this->sections as $section) {
            foreach ($section['fields'] as $field) {
                $key = $field['key'];
                if ($field['type'] === 'file') {
                    continue;
                }
                if (! array_key_exists($key, $this->customValues)) {
                    $this->customValues[$key] = $field['type'] === 'checkbox' ? false : '';
                }
            }
        }
    }

    public function updatedNipNidn(): void
    {
        $standard = $this->settings['standard_fields'] ?? [];
        $lookupEnabled = ! empty($standard['nip_nidn']['enabled']) && ! empty($this->settings['enable_lecturer_lookup']);

        if (! $lookupEnabled) {
            return;
        }

        $this->resetErrorBag('nip_nidn');
        $this->isNidnValid = null;
        $this->nidnMessage = '';
        $this->verified_nidn = '';

        if ($this->nameLockedByLookup) {
            $this->full_name = '';
        }
        if ($this->facultyLockedByLookup) {
            $this->faculty = '';
        }
        if ($this->studyProgramLockedByLookup) {
            $this->study_program = '';
        }

        $this->nameLockedByLookup = false;
        $this->facultyLockedByLookup = false;
        $this->studyProgramLockedByLookup = false;

        if (trim($this->nip_nidn) !== '') {
            $this->checkNidn(app(SiakadService::class));
        }
    }

    public function checkNidn(SiakadService $siakad): void
    {
        $this->resetErrorBag('nip_nidn');

        $nidn = trim($this->nip_nidn);
        if ($nidn === '') {
            $this->isNidnValid = false;
            $this->nidnMessage = 'Masukkan NIDN atau ID resmi terlebih dahulu.';
            $this->addError('nip_nidn', $this->nidnMessage);

            return;
        }

        if (! empty($this->settings['limit_one_registration'])) {
            $isRegistered = EventRegistration::where('event_id', $this->event->id)
                ->where('nip_nidn', $nidn)
                ->exists();

            if ($isRegistered) {
                $this->isNidnValid = false;
                $this->nidnMessage = 'NIDN / ID ini sudah terdaftar sebagai peserta di event ini.';
                $this->addError('nip_nidn', $this->nidnMessage);

                return;
            }
        }

        $result = $siakad->validateDosen($nidn);

        if ($result['status'] === true) {
            $this->isNidnValid = true;
            $this->verified_nidn = trim((string) ($result['nidn'] ?? $nidn));
            $this->nidnMessage = 'Data dosen ditemukan: '.($result['nama'] ?? $nidn);

            if (filled($result['nama'] ?? null)) {
                $this->full_name = $result['nama'];
                $this->nameLockedByLookup = true;
            }

            if (filled($result['fakultas'] ?? null)) {
                $this->faculty = $result['fakultas'];
                $this->facultyLockedByLookup = true;
            } else {
                $this->facultyLockedByLookup = false;
            }

            $prodi = trim((string) ($result['prodi'] ?? ''));
            if ($prodi === '' && filled($this->full_name)) {
                $prodi = $this->findProdiFromSinta($this->full_name);
            }

            if ($prodi !== '') {
                $this->study_program = $prodi;
                $this->studyProgramLockedByLookup = true;
            } else {
                $this->studyProgramLockedByLookup = false;
            }

            return;
        }

        $strict = ! empty($this->settings['strict_lecturer_lookup']);
        $this->verified_nidn = '';
        $this->nameLockedByLookup = false;
        $this->facultyLockedByLookup = false;
        $this->studyProgramLockedByLookup = false;

        if ($result['status'] === 'error') {
            $this->isNidnValid = 'error';
            $this->nidnMessage = $strict
                ? $result['message']
                : $result['message'].' Anda tetap dapat mengisi identitas secara manual.';
            if ($strict) {
                $this->addError('nip_nidn', $result['message']);
            }
        } else {
            $this->isNidnValid = false;
            $this->nidnMessage = $strict
                ? $result['message']
                : 'NIDN tidak ditemukan di SIAKAD. Silakan lengkapi identitas Anda secara manual.';
            if ($strict) {
                $this->addError('nip_nidn', $result['message']);
            }
        }
    }

    protected function findProdiFromSinta(string $lecturerName): string
    {
        $clean = trim(preg_replace('/\b(Dr\.|Prof\.|Ir\.|H\.|Hj\.)\b/i', '', explode(',', $lecturerName)[0] ?? $lecturerName));
        if (mb_strlen($clean) < 4) {
            return '';
        }

        $match = SintaResearcher::where('name', 'like', '%'.$clean.'%')->first();

        return trim((string) ($match?->study_program ?? ''));
    }

    public function register(SiakadService $siakad): void
    {
        $this->refreshRegistrationWindow();

        if ($this->isBeforeOpen) {
            session()->flash('error_message', 'Pendaftaran untuk event ini belum dibuka.');

            return;
        }

        if ($this->isClosed) {
            session()->flash('error_message', 'Pendaftaran untuk event ini telah ditutup.');

            return;
        }

        [$rules, $attributes] = $this->buildValidationRules();
        $this->validate($rules, [], $attributes);

        $standard = $this->settings['standard_fields'] ?? [];
        $nidnEnabled = ! empty($standard['nip_nidn']['enabled']);
        $lookupEnabled = $nidnEnabled && ! empty($this->settings['enable_lecturer_lookup']);
        $strictLookup = $lookupEnabled && ! empty($this->settings['strict_lecturer_lookup']);

        $cleanNidn = trim($this->nip_nidn);
        $cleanEmail = trim($this->email);

        if (! empty($this->settings['limit_one_registration'])) {
            if ($nidnEnabled && $cleanNidn !== '') {
                $nidnExists = EventRegistration::where('event_id', $this->event->id)
                    ->where('nip_nidn', $cleanNidn)
                    ->exists();
                if ($nidnExists) {
                    $this->addError('nip_nidn', 'NIDN / ID ini sudah terdaftar sebagai peserta di event ini.');

                    return;
                }
            }

            $emailExists = EventRegistration::where('event_id', $this->event->id)
                ->where('email', $cleanEmail)
                ->exists();
            if ($emailExists) {
                $this->addError('email', 'Email ini sudah terdaftar sebagai peserta di event ini.');

                return;
            }
        }

        if ($strictLookup && $this->isNidnValid !== true) {
            $this->checkNidn($siakad);
            if ($this->isNidnValid !== true) {
                return;
            }
        }

        $customAnswers = $this->persistCustomAnswers();

        EventRegistration::create([
            'event_id' => $this->event->id,
            'full_name' => trim($this->full_name),
            'nip_nidn' => $nidnEnabled && $cleanNidn !== '' ? $cleanNidn : null,
            'faculty' => ! empty($standard['faculty']['enabled']) ? (trim($this->faculty) ?: null) : null,
            'study_program' => ! empty($standard['study_program']['enabled']) ? (trim($this->study_program) ?: null) : null,
            'email' => $cleanEmail,
            'whatsapp' => ! empty($standard['whatsapp']['enabled']) ? (trim($this->whatsapp) ?: null) : null,
            'custom_answers' => ! empty($customAnswers) ? $customAnswers : null,
        ]);

        session()->flash('event_success', 'Pendaftaran berhasil untuk event "'.$this->event->title.'"! Data Anda telah tersimpan.');
        $this->resetFormState();

        $this->redirect(url('/#event'));
    }

    protected function buildValidationRules(): array
    {
        $standard = $this->settings['standard_fields'] ?? [];
        $rules = [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ];
        $attributes = [
            'full_name' => $standard['full_name']['label'] ?? 'Nama lengkap',
            'email' => $standard['email']['label'] ?? 'Email aktif',
        ];

        $optionalStandard = [
            'nip_nidn' => 100,
            'faculty' => 255,
            'study_program' => 255,
            'whatsapp' => 50,
        ];

        foreach ($optionalStandard as $key => $maxLen) {
            if (empty($standard[$key]['enabled'])) {
                continue;
            }
            $isRequired = ! empty($standard[$key]['required']);
            $rules[$key] = [$isRequired ? 'required' : 'nullable', 'string', 'max:'.$maxLen];
            $attributes[$key] = $standard[$key]['label'] ?? Str::headline($key);
        }

        if (! empty($this->settings['require_consent'])) {
            $rules['consent_agreed'] = ['accepted'];
            $attributes['consent_agreed'] = 'Pernyataan persetujuan';
        }

        foreach ($this->sections as $section) {
            foreach ($section['fields'] as $field) {
                $key = $field['key'];
                $required = ! empty($field['required']);

                if ($field['type'] === 'file') {
                    $path = 'customFiles.'.$key;
                    $extensions = implode(',', $field['allowed_extensions'] ?? ['pdf', 'docx']);
                    $maxKb = ((int) ($field['max_size_mb'] ?? 15)) * 1024;
                    $rules[$path] = [$required ? 'required' : 'nullable', 'file', 'mimes:'.$extensions, 'max:'.$maxKb];
                    $attributes[$path] = $field['label'];
                    continue;
                }

                $path = 'customValues.'.$key;
                $attributes[$path] = $field['label'];
                $rules[$path] = match ($field['type']) {
                    'number' => [$required ? 'required' : 'nullable', 'numeric'],
                    'date' => [$required ? 'required' : 'nullable', 'date'],
                    'select', 'radio' => [$required ? 'required' : 'nullable', Rule::in($field['options'] ?? [])],
                    'checkbox' => [$required ? 'accepted' : 'boolean'],
                    'textarea' => [$required ? 'required' : 'nullable', 'string', 'max:5000'],
                    default => [$required ? 'required' : 'nullable', 'string', 'max:1000'],
                };
            }
        }

        return [$rules, $attributes];
    }

    protected function persistCustomAnswers(): array
    {
        $answers = [];
        $storageDir = 'event-submissions/'.$this->event->id;

        foreach ($this->sections as $section) {
            foreach ($section['fields'] as $field) {
                $key = $field['key'];
                $entry = [
                    'section' => $section['section_title'],
                    'label' => $field['label'],
                    'type' => $field['type'],
                    'value' => null,
                ];

                if ($field['type'] === 'file') {
                    $uploadedFile = $this->customFiles[$key] ?? null;
                    if ($uploadedFile) {
                        $storedPath = $uploadedFile->store($storageDir, 'public');
                        $entry['value'] = $storedPath;
                        $entry['original_name'] = $uploadedFile->getClientOriginalName();
                    }
                } elseif ($field['type'] === 'checkbox') {
                    $entry['value'] = ! empty($this->customValues[$key]) ? 'Ya' : 'Tidak';
                } else {
                    $val = $this->customValues[$key] ?? null;
                    $entry['value'] = is_string($val) ? trim($val) : $val;
                }

                $answers[$key] = $entry;
            }
        }

        return $answers;
    }

    protected function resetFormState(): void
    {
        $this->reset([
            'nip_nidn',
            'verified_nidn',
            'full_name',
            'faculty',
            'study_program',
            'email',
            'whatsapp',
            'isNidnValid',
            'nidnMessage',
            'nameLockedByLookup',
            'facultyLockedByLookup',
            'studyProgramLockedByLookup',
            'customValues',
            'customFiles',
            'consent_agreed',
        ]);
        $this->initializeCustomDefaults();
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.event-register')->layout('layouts.app');
    }
}
