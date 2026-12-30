<style>
    .gr-imp-wrap {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        color: #0f172a;
    }

    .dark .gr-imp-wrap {
        color: #f1f5f9;
    }

    /* Stepper / Alur 3 Langkah */
    .gr-imp-steps {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.75rem;
    }

    @media (max-width: 768px) {
        .gr-imp-steps {
            grid-template-columns: 1fr;
        }
    }

    .gr-imp-step {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.9rem 1rem;
        border-radius: 0.875rem;
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
    }

    .dark .gr-imp-step {
        border-color: #334155;
        background-color: #1e293b;
    }

    .gr-imp-step-num {
        width: 2rem;
        height: 2rem;
        border-radius: 9999px;
        background-color: #d1fae5;
        color: #065f46;
        font-size: 0.8125rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .dark .gr-imp-step-num {
        background-color: rgba(16, 185, 129, 0.22);
        color: #6ee7b7;
    }

    .gr-imp-step-title {
        display: block;
        font-size: 0.8125rem;
        font-weight: 700;
        color: #0f172a;
    }

    .dark .gr-imp-step-title {
        color: #f8fafc;
    }

    .gr-imp-step-desc {
        display: block;
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.1rem;
    }

    .dark .gr-imp-step-desc {
        color: #94a3b8;
    }

    /* Main Grid */
    .gr-imp-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
        gap: 1.25rem;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .gr-imp-grid {
            grid-template-columns: 1fr;
        }
    }

    .gr-imp-card {
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .dark .gr-imp-card {
        border-color: #334155;
        background-color: #1e293b;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
    }

    .gr-imp-card-header {
        padding: 1.1rem 1.35rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .dark .gr-imp-card-header {
        border-bottom-color: #334155;
    }

    .gr-imp-card-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .dark .gr-imp-card-title {
        color: #f8fafc;
    }

    .gr-imp-card-title svg {
        width: 1.15rem;
        height: 1.15rem;
        color: #059669;
    }

    .dark .gr-imp-card-title svg {
        color: #34d399;
    }

    .gr-imp-card-body {
        padding: 1.35rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* Template Banner */
    .gr-imp-template-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding: 0.85rem 1rem;
        border-radius: 0.75rem;
        border: 1px solid #a7f3d0;
        background-color: #ecfdf5;
        color: #064e3b;
    }

    .dark .gr-imp-template-box {
        border-color: rgba(52, 211, 153, 0.3);
        background-color: rgba(16, 185, 129, 0.12);
        color: #d1fae5;
    }

    .gr-imp-template-info strong {
        display: block;
        font-size: 0.8125rem;
        font-weight: 700;
    }

    .gr-imp-template-info span {
        display: block;
        font-size: 0.75rem;
        opacity: 0.88;
        margin-top: 0.1rem;
    }

    .gr-imp-btn-template {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 0.9rem;
        border-radius: 0.625rem;
        background-color: #ffffff;
        border: 1px solid #6ee7b7;
        color: #047857;
        font-size: 0.75rem;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .gr-imp-btn-template:hover {
        background-color: #059669;
        border-color: #059669;
        color: #ffffff;
    }

    .dark .gr-imp-btn-template {
        background-color: #0f172a;
        border-color: rgba(52, 211, 153, 0.45);
        color: #6ee7b7;
    }

    .dark .gr-imp-btn-template:hover {
        background-color: #10b981;
        color: #022c22;
    }

    /* Actions */
    .gr-imp-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding-top: 0.25rem;
    }

    .gr-imp-btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.68rem 1.35rem;
        border-radius: 0.75rem;
        border: none;
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(5, 150, 105, 0.28);
        transition: transform 0.12s ease, opacity 0.15s ease, box-shadow 0.15s ease;
    }

    .gr-imp-btn-submit:hover {
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.36);
        transform: translateY(-1px);
    }

    .gr-imp-btn-submit:disabled {
        opacity: 0.65;
        cursor: not-allowed;
        transform: none;
    }

    .gr-imp-btn-link {
        font-size: 0.8125rem;
        font-weight: 600;
        color: #047857;
        text-decoration: none;
    }

    .gr-imp-btn-link:hover {
        text-decoration: underline;
    }

    .dark .gr-imp-btn-link {
        color: #34d399;
    }

    /* Mapping Table */
    .gr-imp-sublabel {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569;
        margin: 0 0 0.5rem;
    }

    .dark .gr-imp-sublabel {
        color: #cbd5e1;
    }

    .gr-imp-table-wrap {
        width: 100%;
        overflow-x: auto;
        border-radius: 0.75rem;
        border: 1px solid #e2e8f0;
    }

    .dark .gr-imp-table-wrap {
        border-color: #334155;
    }

    .gr-imp-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.78125rem;
        text-align: left;
    }

    .gr-imp-table th {
        padding: 0.6rem 0.75rem;
        background-color: #f8fafc;
        color: #334155;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0;
    }

    .dark .gr-imp-table th {
        background-color: #0f172a;
        color: #e2e8f0;
        border-bottom-color: #334155;
    }

    .gr-imp-table td {
        padding: 0.6rem 0.75rem;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        vertical-align: top;
    }

    .dark .gr-imp-table td {
        border-bottom-color: #293548;
        color: #cbd5e1;
    }

    .gr-imp-table tr:last-child td {
        border-bottom: none;
    }

    .gr-imp-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.15rem 0.55rem;
        border-radius: 9999px;
        font-size: 0.6875rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .gr-imp-pill.is-internal {
        background-color: #d1fae5;
        color: #065f46;
    }

    .dark .gr-imp-pill.is-internal {
        background-color: rgba(16, 185, 129, 0.22);
        color: #6ee7b7;
    }

    .gr-imp-pill.is-external {
        background-color: #e0f2fe;
        color: #075985;
    }

    .dark .gr-imp-pill.is-external {
        background-color: rgba(14, 165, 233, 0.22);
        color: #7dd3fc;
    }

    .gr-imp-pill.is-intl {
        background-color: #fef3c7;
        color: #92400e;
    }

    .dark .gr-imp-pill.is-intl {
        background-color: rgba(245, 158, 11, 0.22);
        color: #fcd34d;
    }

    .gr-imp-pill.is-danger {
        background-color: #ffe4e6;
        color: #9f1239;
    }

    .dark .gr-imp-pill.is-danger {
        background-color: rgba(244, 63, 94, 0.22);
        color: #fda4af;
    }

    /* Rules List */
    .gr-imp-rules {
        margin: 0;
        padding-left: 1.2rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        font-size: 0.8125rem;
        line-height: 1.55;
        color: #334155;
    }

    .dark .gr-imp-rules {
        color: #cbd5e1;
    }

    .gr-imp-note {
        padding: 0.8rem 0.95rem;
        border-radius: 0.75rem;
        border: 1px solid #fde68a;
        background-color: #fffbeb;
        color: #92400e;
        font-size: 0.78125rem;
        line-height: 1.5;
    }

    .dark .gr-imp-note {
        border-color: rgba(251, 191, 36, 0.3);
        background-color: rgba(245, 158, 11, 0.12);
        color: #fde68a;
    }
</style>

<div class="gr-imp-wrap">
    <!-- Alur 3 Langkah -->
    <div class="gr-imp-steps">
        <div class="gr-imp-step">
            <span class="gr-imp-step-num">1</span>
            <div>
                <span class="gr-imp-step-title">Unduh Template</span>
                <span class="gr-imp-step-desc">Gunakan file contoh resmi Excel</span>
            </div>
        </div>
        <div class="gr-imp-step">
            <span class="gr-imp-step-num">2</span>
            <div>
                <span class="gr-imp-step-title">Isi Data &amp; Sumber Dana</span>
                <span class="gr-imp-step-desc">Ikuti tabel pemetaan kategori</span>
            </div>
        </div>
        <div class="gr-imp-step">
            <span class="gr-imp-step-num">3</span>
            <div>
                <span class="gr-imp-step-title">Upload &amp; Kelola</span>
                <span class="gr-imp-step-desc">Edit manual kapan saja di {{ $manageLabel }}</span>
            </div>
        </div>
    </div>

    <div class="gr-imp-grid">
        <!-- Kolom Kiri: Upload -->
        <div class="gr-imp-card">
            <div class="gr-imp-card-header">
                <h2 class="gr-imp-card-title">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    {{ $heading }}
                </h2>
            </div>

            <div class="gr-imp-card-body">
                <div class="gr-imp-template-box">
                    <div class="gr-imp-template-info">
                        <strong>Template Excel {{ $entityLabel }}</strong>
                        <span>Header kolom sudah disesuaikan dengan sistem</span>
                    </div>
                    <a href="{{ $templateUrl }}" download class="gr-imp-btn-template">
                        <svg style="width: 0.95rem; height: 0.95rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download Template
                    </a>
                </div>

                <form wire:submit="submit" style="display: flex; flex-direction: column; gap: 1rem;">
                    {{ $this->form }}

                    <div class="gr-imp-actions">
                        <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="gr-imp-btn-submit">
                            <svg wire:loading.remove wire:target="submit" style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span wire:loading.remove wire:target="submit">{{ $submitLabel }}</span>
                            <span wire:loading wire:target="submit">Memproses Import...</span>
                        </button>

                        <a href="{{ $manageUrl }}" class="gr-imp-btn-link">
                            Kelola Manual di {{ $manageLabel }} &rarr;
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Panduan & Pemetaan Kategori -->
        <div class="gr-imp-card">
            <div class="gr-imp-card-header">
                <h2 class="gr-imp-card-title">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Panduan &amp; Pemetaan Kategori
                </h2>
            </div>

            <div class="gr-imp-card-body">
                <div>
                    <p class="gr-imp-sublabel">Cara Sistem Memisahkan Kategori Sumber Dana</p>
                    <div class="gr-imp-table-wrap">
                        <table class="gr-imp-table">
                            <thead>
                                <tr>
                                    <th>Isi Kolom <code>kategori_sumber_dana</code> di Excel</th>
                                    <th>Masuk ke Menu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Institusi Internal</strong> (atau kosong)</td>
                                    <td><span class="gr-imp-pill is-internal">Hibah Internal</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Pemerintah</strong>, <strong>Perusahaan/Organisasi Swasta</strong>, DRTPM, BIMA</td>
                                    <td><span class="gr-imp-pill is-external">Eksternal Dalam Negeri</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Luar Negeri</strong> / Internasional</td>
                                    <td><span class="gr-imp-pill is-intl">Internasional</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <p class="gr-imp-sublabel">Nilai Kolom <code>status_usulan</code> yang Diperbolehkan</p>
                    <div class="gr-imp-table-wrap">
                        <table class="gr-imp-table">
                            <thead>
                                <tr>
                                    <th>Status Resmi</th>
                                    <th>Keterangan / Sinonim Otomatis</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="gr-imp-pill is-intl">Submitted</span></td>
                                    <td>Default jika kolom kosong / <code>diajukan</code> / <code>usulan</code></td>
                                </tr>
                                <tr>
                                    <td><span class="gr-imp-pill is-internal">Didanai</span></td>
                                    <td>Usulan disetujui / didanai (<code>didanai</code>, <code>approved</code>, <code>lolos</code>)</td>
                                </tr>
                                <tr>
                                    <td><span class="gr-imp-pill is-external">Selesai</span></td>
                                    <td>Kegiatan telah tuntas (<code>selesai</code>, <code>completed</code>, <code>done</code>)</td>
                                </tr>
                                <tr>
                                    <td><span class="gr-imp-pill is-danger">Ditolak</span></td>
                                    <td>Usulan tidak lolos (<code>ditolak</code>, <code>tidak lolos</code>, <code>rejected</code>)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <p class="gr-imp-sublabel">Ketentuan Pengisian</p>
                    <ul class="gr-imp-rules">
                        <li><strong>Judul</strong> dan <strong>Nama Ketua</strong> wajib diisi. Baris kosong otomatis dilewati.</li>
                        <li>Penulisan kategori sumber dana <strong>tidak memakai angka</strong> (contoh benar: <em>Institusi Internal</em>).</li>
                        <li>Tahun usulan &amp; tahun pelaksanaan sebaiknya diisi 4 digit (jika kosong otomatis memakai tahun berjalan).</li>
                        <li>Import Excel mendukung hingga <strong>5 anggota</strong> per baris. Jika ada anggota ke-6 dan seterusnya, tambahkan langsung lewat menu <strong>{{ $manageLabel }} &rarr; Edit</strong>.</li>
                        <li>Jika anggota tidak memiliki SINTA ID, kolom ID/NIDN/Nama anggota tersebut boleh dikosongkan.</li>
                    </ul>
                </div>

                <div class="gr-imp-note">
                    <strong>Salah kategori saat import?</strong> Anda tidak perlu upload ulang. Buka menu <strong>{{ $manageLabel }}</strong>, lalu gunakan tombol <strong>Edit</strong> atau centang beberapa baris &rarr; <strong>Pindahkan Kategori Sumber</strong>.
                </div>
            </div>
        </div>
    </div>
</div>
