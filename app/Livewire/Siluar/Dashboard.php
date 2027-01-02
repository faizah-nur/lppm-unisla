<?php

namespace App\Livewire\Siluar;

use App\Models\SiluarCategory;
use App\Models\SiluarPeriod;
use App\Models\SiluarSubmission;
use App\Models\SiluarSubmissionFile;
use App\Services\SiluarWorkflowService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $activeTab = 'dashboard'; // dashboard | claims

    public ?int $selectedPeriodId = null;

    public string $search = '';

    public string $statusFilter = '';

    // Modals state
    public bool $showNotifications = false;

    public bool $showDetailModal = false;

    public ?int $detailSubmissionId = null;

    public bool $showChecks = false;

    public bool $showFormModal = false;

    public ?int $editingSubmissionId = null;

    public bool $showConfirmReceiptModal = false;

    public bool $showDeleteDraftModal = false;

    // Form fields
    public string $jenis_luaran = 'Jurnal Penelitian';

    public string $judul = '';

    public string $nama_jurnal = '';

    public ?int $category_id = null;

    public string $tanggal_terbit = '';

    public string $penulis = '';

    public string $biaya_aktual = '';

    public string $nominal_dimohon = '';

    public string $no_invoice = '';

    public string $doi = '';

    public string $url_publikasi = '';

    // File uploads (4 bukti wajib — disimpan di disk siluar_private)
    public $file_artikel_terbit = null;

    public $file_bukti_indeks = null;

    public $file_invoice = null;

    public $file_bukti_pembayaran = null;

    /** @var array<string, array{id: int, original_name: string}> */
    public array $existingFiles = [];

    public string $formError = '';

    public string $flashMessage = '';

    public string $flashType = 'success'; // success | error

    public function mount(): void
    {
        $period = SiluarPeriod::where('is_locked', false)->orderByDesc('start_date')->first()
            ?? SiluarPeriod::orderByDesc('start_date')->first();

        $this->selectedPeriodId = $period?->id;
        $this->category_id = SiluarCategory::where('is_active', true)->orderBy('sort_order')->value('id');
        $this->penulis = (string) (Auth::user()?->name ?? '');

        if (session('siluar_success')) {
            $this->notify((string) session('siluar_success'));
        }
    }

    public function updatedSelectedPeriodId(): void
    {
        $this->resetPage();
        $this->statusFilter = '';
        $this->search = '';
        $this->closeAllModals();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = in_array($tab, ['dashboard', 'claims'], true) ? $tab : 'dashboard';
        $this->resetPage();
    }

    public function quickFilter(string $status): void
    {
        $this->statusFilter = $status;
        $this->resetPage();
    }

    public function toggleNotifications(): void
    {
        $this->showNotifications = ! $this->showNotifications;
    }

    public function openCreateForm(): void
    {
        $period = $this->currentPeriod();
        if (! $period || $period->is_locked) {
            $this->notify('Periode yang dipilih sudah ditutup. Pilih periode yang masih terbuka.', 'error');

            return;
        }

        $this->resetFormState();
        $this->tanggal_terbit = $period->end_date->toDateString();
        $this->showDetailModal = false;
        $this->showNotifications = false;
        $this->showFormModal = true;
    }

    public function openEditForm(int $submissionId): void
    {
        $submission = $this->findOwnedSubmission($submissionId);
        if (! $submission || ! $submission->isEditableByDosen()) {
            $this->notify('Pengajuan ini tidak dapat diedit atau periode sudah ditutup.', 'error');

            return;
        }

        $this->resetFormState();
        $this->editingSubmissionId = $submission->id;
        $this->selectedPeriodId = $submission->period_id;
        $this->jenis_luaran = $submission->jenis_luaran ?: 'Jurnal Penelitian';
        $this->judul = (string) $submission->judul;
        $this->nama_jurnal = (string) ($submission->nama_jurnal ?? '');
        $this->category_id = $submission->category_id;
        $this->tanggal_terbit = $submission->tanggal_terbit?->toDateString() ?? '';
        $this->penulis = (string) ($submission->penulis ?: Auth::user()?->name);
        $this->biaya_aktual = (float) $submission->biaya_aktual > 0 ? (string) (int) $submission->biaya_aktual : '';
        $this->nominal_dimohon = (float) $submission->nominal_dimohon > 0 ? (string) (int) $submission->nominal_dimohon : '';
        $this->no_invoice = (string) ($submission->no_invoice ?? '');
        $this->doi = (string) ($submission->doi ?? '');
        $this->url_publikasi = (string) ($submission->url_publikasi ?? '');

        $this->existingFiles = $submission->files
            ->mapWithKeys(fn (SiluarSubmissionFile $file) => [
                $file->kind => [
                    'id' => $file->id,
                    'original_name' => $file->original_name,
                ],
            ])
            ->all();

        $this->showDetailModal = false;
        $this->showFormModal = true;
    }

    public function saveSubmission(bool $asDraft, SiluarWorkflowService $workflow): void
    {
        $this->formError = '';
        $this->resetValidation();

        $user = Auth::user();
        $period = $this->currentPeriod();

        if (! $period || $period->is_locked) {
            $this->formError = 'Periode tidak aktif atau seleksi sudah ditutup.';

            return;
        }

        $existing = null;
        if ($this->editingSubmissionId !== null) {
            $existing = $this->findOwnedSubmission($this->editingSubmissionId);
            if (! $existing || ! $existing->isEditableByDosen()) {
                $this->formError = 'Pengajuan tidak ditemukan atau tidak dapat diperbarui.';

                return;
            }
        }

        // Validasi file upload jika ada file baru yang dipilih
        $fileRules = [];
        foreach (array_keys(SiluarSubmission::REQUIRED_FILE_KINDS) as $kind) {
            $fileRules['file_'.$kind] = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'];
        }

        if ($asDraft) {
            $this->validate(array_merge([
                'judul' => ['required', 'string', 'max:400'],
                'category_id' => ['required', 'exists:siluar_categories,id'],
                'jenis_luaran' => ['required', Rule::in(SiluarSubmission::PUBLICATION_KINDS)],
                'biaya_aktual' => ['nullable', 'integer', 'min:0'],
                'nominal_dimohon' => ['nullable', 'integer', 'min:0'],
                'tanggal_terbit' => ['nullable', 'date'],
                'url_publikasi' => ['nullable', 'url', 'max:500'],
            ], $fileRules), [
                'judul.required' => 'Masukkan judul artikel terlebih dahulu untuk menyimpan draf.',
                'category_id.required' => 'Pilih kategori publikasi.',
                'url_publikasi.url' => 'Format tautan publikasi harus berupa URL lengkap (contoh: https://...).',
            ]);
        } else {
            $this->validate(array_merge([
                'jenis_luaran' => ['required', Rule::in(SiluarSubmission::PUBLICATION_KINDS)],
                'judul' => ['required', 'string', 'max:400'],
                'nama_jurnal' => ['required', 'string', 'max:255'],
                'category_id' => ['required', 'exists:siluar_categories,id'],
                'tanggal_terbit' => ['required', 'date'],
                'penulis' => ['required', 'string', 'max:500'],
                'biaya_aktual' => ['required', 'integer', 'min:1'],
                'nominal_dimohon' => ['required', 'integer', 'min:1'],
                'no_invoice' => ['nullable', 'string', 'max:120'],
                'doi' => ['nullable', 'string', 'max:255'],
                'url_publikasi' => ['nullable', 'url', 'max:500'],
            ], $fileRules), [
                'judul.required' => 'Judul artikel wajib diisi.',
                'nama_jurnal.required' => 'Nama jurnal atau prosiding wajib diisi.',
                'tanggal_terbit.required' => 'Tanggal terbit wajib diisi.',
                'penulis.required' => 'Daftar penulis wajib diisi.',
                'biaya_aktual.required' => 'Biaya aktual wajib diisi (angka bulat positif).',
                'biaya_aktual.min' => 'Biaya aktual harus lebih dari Rp 0.',
                'nominal_dimohon.required' => 'Nominal dimohon wajib diisi (angka bulat positif).',
                'nominal_dimohon.min' => 'Nominal dimohon harus lebih dari Rp 0.',
                'url_publikasi.url' => 'Format tautan publikasi harus berupa URL lengkap (contoh: https://...).',
            ]);

            // Tanggal terbit harus berada di dalam rentang periode
            if (
                $this->tanggal_terbit < $period->start_date->toDateString()
                || $this->tanggal_terbit > $period->end_date->toDateString()
            ) {
                $this->formError = 'Tanggal terbit berada di luar rentang periode ('
                    .$period->start_date->format('d/m/Y').' – '.$period->end_date->format('d/m/Y').').';

                return;
            }

            // Minimal Artikel terbit & Bukti pembayaran wajib tersedia saat mengirim
            $hasArticle = $this->file_artikel_terbit !== null || isset($this->existingFiles['artikel_terbit']);
            $hasPaymentProof = $this->file_bukti_pembayaran !== null || isset($this->existingFiles['bukti_pembayaran']);

            if (! $hasArticle || ! $hasPaymentProof) {
                $this->formError = 'Unggah minimal berkas "Artikel terbit" dan "Bukti pembayaran" untuk mengirim pengajuan.';

                return;
            }

            // Anti klaim ganda (DOI atau Judul + Nama Jurnal)
            if ($workflow->hasDuplicateClaim($this->judul, $this->nama_jurnal, $this->doi, $existing?->id)) {
                $this->formError = 'Judul dan jurnal atau DOI ini sudah pernah diajukan. Periksa kembali untuk menghindari klaim ganda.';

                return;
            }
        }

        $submission = DB::transaction(function () use ($user, $period, $existing, $asDraft, $workflow): SiluarSubmission {
            $payload = [
                'period_id' => $period->id,
                'user_id' => $user->id,
                'category_id' => (int) $this->category_id,
                'nama' => $user->name,
                'nidn' => (string) $user->nidn,
                'fakultas' => $user->faculty,
                'prodi' => $user->study_program,
                'jenis_luaran' => $this->jenis_luaran,
                'judul' => trim($this->judul),
                'nama_jurnal' => trim($this->nama_jurnal) ?: null,
                'tanggal_terbit' => $this->tanggal_terbit !== '' ? $this->tanggal_terbit : null,
                'penulis' => trim($this->penulis) ?: $user->name,
                'no_invoice' => trim($this->no_invoice) ?: null,
                'doi' => trim($this->doi) ?: null,
                'url_publikasi' => trim($this->url_publikasi) ?: null,
                'biaya_aktual' => (int) ($this->biaya_aktual !== '' ? $this->biaya_aktual : 0),
                'nominal_dimohon' => (int) ($this->nominal_dimohon !== '' ? $this->nominal_dimohon : 0),
            ];

            if ($existing) {
                $payload['status'] = $asDraft ? $existing->status : SiluarSubmission::STATUS_REVIEW;
                $payload['catatan'] = $asDraft ? $existing->catatan : null;
                if (! $asDraft) {
                    $payload['submitted_at'] = now();
                }
                $existing->update($payload);
                $submission = $existing;
            } else {
                $payload['ticket_code'] = SiluarSubmission::generateTicketCode($period);
                $payload['status'] = $asDraft ? SiluarSubmission::STATUS_DRAFT : SiluarSubmission::STATUS_REVIEW;
                $payload['nominal_disetujui'] = 0;
                $payload['submitted_at'] = $asDraft ? null : now();
                $submission = SiluarSubmission::create($payload);
            }

            $this->persistUploadedFiles($submission);

            $workflow->logActivity(
                $user,
                $asDraft ? 'save_draft' : 'submit_claim',
                ($asDraft ? 'Draf disimpan: ' : 'Pengajuan dikirim: ').$submission->ticket_code,
                $period,
                ['submission_id' => $submission->id],
            );

            return $submission;
        });

        $this->showFormModal = false;
        $this->resetFormState();
        $this->notify($asDraft ? 'Draf berhasil disimpan.' : 'Pengajuan berhasil dikirim untuk verifikasi 10 aspek.');
        $this->openDetail($submission->id);
    }

    protected function persistUploadedFiles(SiluarSubmission $submission): void
    {
        $disk = Storage::disk('siluar_private');
        $map = [
            'artikel_terbit' => $this->file_artikel_terbit,
            'bukti_indeks' => $this->file_bukti_indeks,
            'invoice' => $this->file_invoice,
            'bukti_pembayaran' => $this->file_bukti_pembayaran,
        ];

        foreach ($map as $kind => $uploadedFile) {
            if (! $uploadedFile) {
                continue;
            }

            $old = $submission->files()->where('kind', $kind)->first();
            $storedPath = $uploadedFile->store("submissions/{$submission->id}", 'siluar_private');

            if ($old && $old->file_path && $old->file_path !== $storedPath && $disk->exists($old->file_path)) {
                $disk->delete($old->file_path);
            }

            SiluarSubmissionFile::updateOrCreate(
                [
                    'submission_id' => $submission->id,
                    'kind' => $kind,
                ],
                [
                    'disk' => 'siluar_private',
                    'file_path' => $storedPath,
                    'original_name' => $uploadedFile->getClientOriginalName(),
                    'mime_type' => $uploadedFile->getMimeType() ?: 'application/octet-stream',
                    'file_size' => (int) ($uploadedFile->getSize() ?: 0),
                ],
            );
        }
    }

    public function openDetail(int $submissionId): void
    {
        $submission = $this->findOwnedSubmission($submissionId);
        if (! $submission) {
            $this->notify('Pengajuan tidak ditemukan.', 'error');

            return;
        }

        $this->detailSubmissionId = $submission->id;
        $this->showChecks = false;
        $this->showNotifications = false;
        $this->showFormModal = false;
        $this->showConfirmReceiptModal = false;
        $this->showDeleteDraftModal = false;
        $this->showDetailModal = true;
    }

    public function toggleChecks(): void
    {
        $this->showChecks = ! $this->showChecks;
    }

    public function promptConfirmReceipt(): void
    {
        $this->showConfirmReceiptModal = true;
    }

    public function confirmReceipt(SiluarWorkflowService $workflow): void
    {
        $submission = $this->detailSubmissionId ? $this->findOwnedSubmission($this->detailSubmissionId) : null;
        if (! $submission) {
            return;
        }

        try {
            $workflow->confirmReceipt($submission, Auth::user());
            $this->showConfirmReceiptModal = false;
            $this->notify('Konfirmasi penerimaan dana berhasil dicatat. Status pengajuan: Selesai.');
        } catch (\InvalidArgumentException $e) {
            $this->showConfirmReceiptModal = false;
            $this->notify($e->getMessage(), 'error');
        }
    }

    public function promptDeleteDraft(): void
    {
        $this->showDeleteDraftModal = true;
    }

    public function deleteDraft(): void
    {
        $submission = $this->detailSubmissionId ? $this->findOwnedSubmission($this->detailSubmissionId) : null;
        if (! $submission || $submission->status !== SiluarSubmission::STATUS_DRAFT) {
            $this->showDeleteDraftModal = false;
            $this->notify('Hanya pengajuan berstatus Draf yang dapat dihapus.', 'error');

            return;
        }

        $disk = Storage::disk('siluar_private');
        foreach ($submission->files as $file) {
            if ($file->file_path && $disk->exists($file->file_path)) {
                $disk->delete($file->file_path);
            }
        }

        $submission->delete();
        $this->closeAllModals();
        $this->notify('Draf pengajuan berhasil dihapus.');
    }

    public function closeAllModals(): void
    {
        $this->showDetailModal = false;
        $this->showFormModal = false;
        $this->showNotifications = false;
        $this->showConfirmReceiptModal = false;
        $this->showDeleteDraftModal = false;
        $this->showChecks = false;
    }

    public function dismissFlash(): void
    {
        $this->flashMessage = '';
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        $this->redirectRoute('siluar.login');
    }

    protected function notify(string $message, string $type = 'success'): void
    {
        $this->flashMessage = $message;
        $this->flashType = $type;
    }

    protected function resetFormState(): void
    {
        $this->reset([
            'editingSubmissionId',
            'judul',
            'nama_jurnal',
            'tanggal_terbit',
            'biaya_aktual',
            'nominal_dimohon',
            'no_invoice',
            'doi',
            'url_publikasi',
            'file_artikel_terbit',
            'file_bukti_indeks',
            'file_invoice',
            'file_bukti_pembayaran',
            'existingFiles',
            'formError',
        ]);
        $this->jenis_luaran = 'Jurnal Penelitian';
        $this->penulis = (string) (Auth::user()?->name ?? '');
        $this->category_id = SiluarCategory::where('is_active', true)->orderBy('sort_order')->value('id');
        $this->resetValidation();
    }

    protected function currentPeriod(): ?SiluarPeriod
    {
        if (! $this->selectedPeriodId) {
            return null;
        }

        return SiluarPeriod::find($this->selectedPeriodId);
    }

    protected function findOwnedSubmission(int $id): ?SiluarSubmission
    {
        return SiluarSubmission::with(['period', 'category', 'files', 'checks', 'payments'])
            ->where('user_id', Auth::id())
            ->find($id);
    }

    public function render()
    {
        $user = Auth::user();
        $periods = SiluarPeriod::orderByDesc('start_date')->get();
        $currentPeriod = $this->selectedPeriodId ? $periods->firstWhere('id', $this->selectedPeriodId) : null;
        $categories = SiluarCategory::where('is_active', true)->orderBy('sort_order')->get();

        $baseQuery = SiluarSubmission::with(['category', 'payments'])
            ->where('user_id', $user->id)
            ->when($currentPeriod, fn ($q) => $q->where('period_id', $currentPeriod->id));

        $allInPeriod = (clone $baseQuery)->get();
        $totalRequested = (float) $allInPeriod->sum('nominal_dimohon');
        $totalApproved = (float) $allInPeriod->sum('nominal_disetujui');
        $approvedPct = $totalRequested > 0 ? round(min(100, (100 * $totalApproved) / $totalRequested), 1) : 0;
        $actionCount = $allInPeriod->filter(fn (SiluarSubmission $r) => in_array($r->status, ['paid', 'fix', 'draft'], true))->count();
        $doneCount = $allInPeriod->where('status', 'done')->count();

        $notifications = $allInPeriod
            ->filter(fn (SiluarSubmission $r) => in_array($r->status, ['fix', 'paid'], true))
            ->values();

        $filteredQuery = (clone $baseQuery)
            ->when($this->statusFilter !== '', function ($q) {
                if ($this->statusFilter === 'act') {
                    $q->whereIn('status', ['paid', 'fix', 'draft']);
                } elseif ($this->statusFilter === 'yes') {
                    $q->where('nominal_disetujui', '>', 0);
                } else {
                    $q->where('status', $this->statusFilter);
                }
            })
            ->when(trim($this->search) !== '', function ($q) {
                $term = '%'.trim($this->search).'%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('judul', 'like', $term)
                        ->orWhere('nama_jurnal', 'like', $term)
                        ->orWhere('ticket_code', 'like', $term);
                });
            })
            ->orderByDesc('id');

        $perPage = $this->activeTab === 'dashboard' ? 5 : 8;
        $submissions = $filteredQuery->paginate($perPage);

        $detailSubmission = $this->showDetailModal && $this->detailSubmissionId
            ? $this->findOwnedSubmission($this->detailSubmissionId)
            : null;

        $selectedCategory = $this->category_id ? $categories->firstWhere('id', $this->category_id) : null;

        return view('livewire.siluar.dashboard', [
            'user' => $user,
            'periods' => $periods,
            'currentPeriod' => $currentPeriod,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'totalCount' => $allInPeriod->count(),
            'totalRequested' => $totalRequested,
            'totalApproved' => $totalApproved,
            'approvedPct' => $approvedPct,
            'actionCount' => $actionCount,
            'doneCount' => $doneCount,
            'notifications' => $notifications,
            'submissions' => $submissions,
            'detailSubmission' => $detailSubmission,
        ])->layout('layouts.app');
    }
}
