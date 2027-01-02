<?php

namespace Database\Seeders;

use App\Models\SiluarCashEntry;
use App\Models\SiluarCategory;
use App\Models\SiluarDocument;
use App\Models\SiluarPayment;
use App\Models\SiluarPeriod;
use App\Models\SiluarSubmission;
use App\Models\SiluarSubmissionCheck;
use App\Models\SiluarSubmissionFile;
use App\Models\User;
use App\Services\SiluarWorkflowService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiluarSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun default pengelola SILUAR (segera ubah password di production!)
        $adminSiluar = User::firstOrCreate(
            ['email' => 'adminsiluar@unisla.ac.id'],
            [
                'name' => 'Pengelola SILUAR',
                'password' => Hash::make('adminSILUARUnisla'),
                'role' => User::ROLE_ADMIN_SILUAR,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        // 2. Master kategori & plafon sesuai demo HTML
        $caps = [
            'SINTA 1' => 2250000,
            'SINTA 2' => 1800000,
            'Scopus Q1' => 9000000,
            'Scopus Q2' => 9000000,
            'Scopus Q3' => 7200000,
            'Scopus Q4' => 7200000,
            'Prosiding Scopus' => 1800000,
            'SINTA 3' => 0,
            'SINTA 4' => 0,
            'SINTA 5' => 0,
            'SINTA 6' => 0,
            'Lainnya' => 0,
        ];

        $categoryMap = [];
        $order = 1;
        foreach ($caps as $name => $cap) {
            $categoryMap[$name] = SiluarCategory::firstOrCreate(
                ['name' => $name],
                [
                    'default_cap' => $cap,
                    'is_active' => true,
                    'sort_order' => $order++,
                ],
            );
        }

        // Jangan seed ulang data simulasi jika periode sudah ada
        if (SiluarPeriod::exists()) {
            return;
        }

        // 3. Data 3 periode demo
        $periodDefs = [
            ['November – Desember 2026', '2026-11-01', '2026-12-31', 60000000, false, 'RKAT-6/SIM/2026'],
            ['September – Oktober 2026', '2026-09-01', '2026-10-31', 20000000, true, 'RKAT-5/SIM/2026'],
            ['Juli – Agustus 2026', '2026-07-01', '2026-08-31', 20000000, true, 'RKAT-4/SIM/2026'],
        ];

        $periods = [];
        foreach ($periodDefs as [$name, $from, $to, $budget, $locked, $code]) {
            $periods[] = SiluarPeriod::create([
                'name' => $name,
                'start_date' => $from,
                'end_date' => $to,
                'budget_limit' => $budget,
                'rkat_code' => $code,
                'head_name' => 'Ketua Litbang Pemas (simulasi)',
                'coordinator_name' => 'Ketua Panitia (simulasi)',
                'is_locked' => $locked,
                'locked_at' => $locked ? now() : null,
            ]);
        }

        // 4. Data 12 dosen simulasi
        $people = [
            ['Nadia Putri Rahma', 'S1 - Peternakan', 'Fakultas Perikanan dan Peternakan'],
            ['Ahmad Fauzi', 'S1 - Teknik Informatika', 'Fakultas Sains dan Teknologi'],
            ['Siti Nur Aini', 'S1 - Manajemen', 'Fakultas Ekonomi dan Bisnis'],
            ['Rizky Pratama', 'S1 - Agrobisnis Perikanan', 'Fakultas Perikanan dan Peternakan'],
            ['Laila Kartika', 'S1 - Akuntansi', 'Fakultas Ekonomi dan Bisnis'],
            ['Dimas Setiawan', 'S1 - Teknik Sipil', 'Fakultas Sains dan Teknologi'],
            ['Rina Maharani', 'S1 - Manajemen Sumber Daya Perairan', 'Fakultas Perikanan dan Peternakan'],
            ['Bagus Wicaksono', 'S1 - Ilmu Hukum', 'Fakultas Hukum'],
            ['Anisa Safitri', 'S1 - Pendidikan Bahasa Inggris', 'Fakultas Keguruan dan Ilmu Pendidikan'],
            ['Fajar Hidayat', 'S1 - Teknik Elektro', 'Fakultas Sains dan Teknologi'],
            ['Intan Permata', 'S1 - Manajemen', 'Fakultas Ekonomi dan Bisnis'],
            ['Yusuf Maulana', 'S1 - Peternakan', 'Fakultas Perikanan dan Peternakan'],
        ];

        $users = [];
        foreach ($people as $i => [$name, $prodi, $fakultas]) {
            $nidn = '99000000'.str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
            $users[] = User::firstOrCreate(
                ['nidn' => $nidn],
                [
                    'name' => $name,
                    'email' => "dosen{$nidn}.sim@unisla.test",
                    'email_verified_at' => now(),
                    'password' => Hash::make($nidn),
                    'role' => User::ROLE_DOSEN,
                    'faculty' => $fakultas,
                    'study_program' => $prodi,
                    'is_active' => true,
                    'identity_checked' => true,
                    'must_setup_account' => false,
                ],
            );
        }

        // 5. Data publikasi & status per periode persis seperti demo HTML
        $publications = [
            ['Seleksi genetik ayam KUB berdasarkan bobot badan dan laju pertumbuhan', 'Jurnal Sains Peternakan', 'SINTA 2', 1800000],
            ['Pengenalan penyakit daun padi menggunakan citra digital', 'Jurnal Komputasi Terapan', 'Scopus Q3', 7200000],
            ['Literasi keuangan dan ketahanan usaha mikro di kawasan pesisir', 'Jurnal Ekonomi dan Bisnis', 'SINTA 1', 2250000],
            ['Efisiensi rantai pasok hasil tangkapan nelayan di Lamongan', 'Jurnal Agribisnis Pesisir', 'SINTA 2', 1650000],
            ['Transparansi laporan keuangan koperasi berbasis digital', 'Jurnal Studi Akuntansi', 'Scopus Q2', 9000000],
            ['Pemanfaatan abu sekam padi pada beton ramah lingkungan', 'Jurnal Teknik Terapan', 'SINTA 2', 1500000],
            ['Keanekaragaman plankton pada perairan sawah tambak', 'Jurnal Ekologi Perairan', 'Scopus Q4', 6300000],
            ['Perlindungan konsumen pada transaksi perdagangan elektronik', 'Jurnal Hukum dan Masyarakat', 'SINTA 1', 2150000],
            ['Pembelajaran kolaboratif dalam penulisan akademik bahasa Inggris', 'Jurnal Pendidikan Bahasa', 'Prosiding Scopus', 1800000],
            ['Pemantauan keluaran pembangkit listrik tenaga surya skala kecil', 'Jurnal Sistem Energi', 'SINTA 2', 1800000],
            ['Dampak pemasaran digital terhadap pendapatan UMKM', 'Jurnal Bisnis Terapan', 'Scopus Q3', 6400000],
            ['Pemanfaatan larva BSF dalam formulasi pakan unggas lokal', 'Jurnal Nutrisi Ternak', 'SINTA 2', 1800000],
        ];

        $periodTitles = [
            1 => [
                'Evaluasi mutu telur puyuh pada berbagai komposisi pakan',
                'Penerapan sensor suhu pada kandang unggas terbuka',
                'Strategi pengembangan usaha pesisir berbasis koperasi',
                'Pendapatan rumah tangga nelayan dan pola musiman',
            ],
            2 => [
                'Keragaman fenotipe kambing lokal di Jawa Timur',
                'Analisis penggunaan sistem informasi perguruan tinggi',
                'Kinerja pemasaran koperasi perikanan',
            ],
        ];

        $conditions = [
            ['review', 'verified', 'approved', 'review', 'approved', 'rejected', 'approved', 'approved', 'verified', 'approved', 'approved', 'approved'],
            ['paid', 'part', 'approved', 'done'],
            ['done', 'done', 'done'],
        ];

        $dayOffsets = [1, 3, 4, 5, 6, 11, 15, 17, 24, 31, 36, 49];
        $workflow = app(SiluarWorkflowService::class);
        $ticketCounter = 1;
        $receiptSubmission = null;

        foreach ($periods as $t => $period) {
            $totalApproved = 0;

            foreach ($conditions[$t] as $i => $status) {
                $dosen = $users[$i];
                [$defaultTitle, $journal, $catName, $requestAmount] = $publications[$i];
                $title = $periodTitles[$t][$i] ?? $defaultTitle;
                $date = $period->end_date->copy()->subDays($dayOffsets[$i]);

                $approvedAmount = in_array($status, ['done', 'approved', 'paid', 'part'], true) ? $requestAmount : 0;
                $paidAmount = in_array($status, ['done', 'paid'], true)
                    ? $approvedAmount
                    : ($status === 'part' ? 2500000 : 0);

                $rejectNote = 'Indeks pada tanggal terbit tidak memenuhi ketentuan.';
                $ticketCode = 'SLR-'.$period->end_date->format('Y').'-'.str_pad((string) $ticketCounter++, 4, '0', STR_PAD_LEFT);

                $submission = SiluarSubmission::create([
                    'ticket_code' => $ticketCode,
                    'period_id' => $period->id,
                    'user_id' => $dosen->id,
                    'category_id' => $categoryMap[$catName]->id,
                    'nama' => $dosen->name,
                    'nidn' => $dosen->nidn,
                    'fakultas' => $dosen->faculty,
                    'prodi' => $dosen->study_program,
                    'jenis_luaran' => str_contains($catName, 'Prosiding') ? 'Prosiding' : 'Jurnal Penelitian',
                    'judul' => $title,
                    'nama_jurnal' => $journal,
                    'tanggal_terbit' => $date->toDateString(),
                    'penulis' => $dosen->name.' dan tim',
                    'no_invoice' => 'INV-SIM-'.$ticketCounter,
                    'biaya_aktual' => $requestAmount + 200000,
                    'nominal_dimohon' => $requestAmount,
                    'nominal_disetujui' => $approvedAmount,
                    'status' => $status,
                    'catatan' => $status === 'rejected' ? $rejectNote : null,
                    'submitted_at' => $date,
                    'approved_at' => $approvedAmount > 0 ? $date->copy()->addDays(2) : null,
                    'confirmed_at' => $status === 'done' ? $period->end_date : null,
                ]);

                // Metadata lampiran simulasi
                foreach (SiluarSubmission::REQUIRED_FILE_KINDS as $kind => $label) {
                    SiluarSubmissionFile::create([
                        'submission_id' => $submission->id,
                        'kind' => $kind,
                        'disk' => 'siluar_private',
                        'file_path' => "demo/{$submission->ticket_code}/{$kind}.pdf",
                        'original_name' => "{$label} - {$submission->ticket_code}.pdf",
                        'mime_type' => 'application/pdf',
                        'file_size' => 0,
                    ]);
                }

                // 10 aspek verifikasi (kecuali yang masih berstatus review)
                if ($status !== 'review') {
                    foreach (SiluarSubmission::VERIFICATION_ASPECTS as $aspectNum => $aspectLabel) {
                        $isRejectedAspect = $status === 'rejected' && $aspectNum === 5;
                        SiluarSubmissionCheck::create([
                            'submission_id' => $submission->id,
                            'checked_by' => $adminSiluar->id,
                            'aspect_number' => $aspectNum,
                            'aspect_label' => $aspectLabel,
                            'result' => $isRejectedAspect ? SiluarSubmissionCheck::RESULT_REJECT : SiluarSubmissionCheck::RESULT_PASS,
                            'note' => $isRejectedAspect ? $rejectNote : null,
                        ]);
                    }
                }

                if ($paidAmount > 0) {
                    SiluarPayment::create([
                        'submission_id' => $submission->id,
                        'amount' => $paidAmount,
                        'payment_date' => $period->end_date->toDateString(),
                        'reference_no' => 'TRX-SIM-'.$submission->id,
                        'method' => SiluarPayment::METHOD_TRANSFER,
                        'created_by' => $adminSiluar->id,
                    ]);
                }

                if ($t === 2 && $i === 0) {
                    $receiptSubmission = $submission;
                }

                $totalApproved += $approvedAmount;
            }

            if ($t > 0) {
                SiluarCashEntry::create([
                    'period_id' => $period->id,
                    'amount' => $totalApproved,
                    'source' => 'Universitas Islam Lamongan',
                    'entry_date' => $period->end_date->toDateString(),
                    'reference_no' => 'KAS-SIM-'.$t,
                    'created_by' => $adminSiluar->id,
                ]);

                $docKinds = $t === 2 ? ['letter', 'proposal', 'lpj', 'receipt'] : ['letter', 'proposal'];
                foreach ($docKinds as $kind) {
                    $targetSubmission = $kind === 'receipt' ? $receiptSubmission : null;
                    SiluarDocument::create([
                        'period_id' => $period->id,
                        'submission_id' => $targetSubmission?->id,
                        'kind' => $kind,
                        'version' => 1,
                        'status' => SiluarDocument::STATUS_DONE,
                        'snapshot_json' => $workflow->buildDocumentSnapshot($period, $kind, $targetSubmission),
                        'reviewed_by' => $adminSiluar->id,
                        'archived_at' => now(),
                        'created_by' => $adminSiluar->id,
                    ]);
                }
            }
        }

        $workflow->logActivity($adminSiluar, 'seed_demo', 'Data simulasi SILUAR berhasil diinisialisasi.', $periods[0]);
    }
}
