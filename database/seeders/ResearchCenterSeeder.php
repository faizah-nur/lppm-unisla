<?php

namespace Database\Seeders;

use App\Models\ResearchCenter;
use App\Models\ResearchCenterMember;
use Illuminate\Database\Seeder;

class ResearchCenterSeeder extends Seeder
{
    public function run(): void
    {
        $centers = [
            [
                'name' => 'Pusat Riset Islam Aswaja An-Nahdliyah',
                'acronym' => 'PRISMA UNISLA',
                'description' => 'Pusat riset yang berfokus pada kajian Islam Aswaja An-Nahdliyah, pemetaan kepakaran, dan penguatan peta jalan penelitian di bidang keislaman.',
                'icon' => 'heroicon-o-book-open',
                'order' => 1,
                'members' => [
                    ['name' => 'Dr. DWI APRILIANTO Lc., M.HI.', 'role' => 'Ketua'],
                    ['name' => 'Dr. KIKY CHANDRA SILVIA ANGGRAINI S.Sos., M.Pd.', 'role' => 'Sekretaris'],
                    ['name' => 'Dr. DIAN LUTHFIYATI S.S., M.Pd.', 'role' => 'Anggota'],
                    ['name' => 'Dr. FITA FARIDAH S.Pd., M.Pd.', 'role' => 'Anggota'],
                    ['name' => 'Dr. NICKY ESTU PUTU MUCHTAR S.Pd.I., M.Pd.', 'role' => 'Anggota'],
                    ['name' => 'Dr. RIVATUL RIDHO ELVIERAYANI S.Si., M.Pd.', 'role' => 'Anggota'],
                    ['name' => 'Dr. SILVIANA NUR FAIZAH S.Pd.I., M.Pd.I.', 'role' => 'Anggota'],
                    ['name' => 'Dr. UMMU KHAIRIYAH S.Pd., M.Pd.', 'role' => 'Anggota'],
                    ['name' => 'DIANA DWI JAYANTI S.Psi., M.Psi.', 'role' => 'Anggota'],
                    ['name' => 'KIKI SEPTARIA S.Pd., M.Pd', 'role' => 'Anggota'],
                    ['name' => 'M GHOFAR ROHMAN S.Kom., M.Pd', 'role' => 'Anggota'],
                    ['name' => 'M YANTO S.H., M.H.', 'role' => 'Anggota'],
                    ['name' => 'TAWADUDDIN NAWAFILATY S.Pd., M.Psi.', 'role' => 'Anggota'],
                ]
            ],
            [
                'name' => 'Pusat Riset Inovasi Agro-Maritim, Ketahanan Pangan, dan Sumber Daya Hayati Berkelanjutan',
                'acronym' => 'AGROMARIS',
                'description' => 'Pusat riset yang berfokus pada inovasi agro-maritim, ketahanan pangan, dan pengelolaan sumber daya hayati yang berkelanjutan.',
                'icon' => 'heroicon-o-globe-alt',
                'order' => 2,
                'members' => [
                    ['name' => 'Dr. Ir. DYANOVITA AL KURNIA S.Pt., M.Agr., IPM., ASEAN Eng.', 'role' => 'Ketua'],
                    ['name' => 'Dr. Ir. WAHYUNI S.Pt., M.Si., IPM., ASEAN Eng.', 'role' => 'Sekretaris'],
                    ['name' => 'Dr. MUHAMMAD FATHUL AMIN S.Pt., M.Pt.', 'role' => 'Anggota'],
                    ['name' => 'FUQUH RAHMAT SHALEH S.Pi., M.Si.', 'role' => 'Anggota'],
                    ['name' => 'ALFIAN ADI ATMA S.KH, M.Pt.', 'role' => 'Anggota'],
                    ['name' => 'ANIK FADLILAH S.Pt., M.Pt.', 'role' => 'Anggota'],
                    ['name' => 'EKO WAHYU SANTOSO S.T., M.T.', 'role' => 'Anggota'],
                    ['name' => 'IKA PURNAMASARI S.Pi., M.P.', 'role' => 'Anggota'],
                    ['name' => 'MUSTAIN S.Kom., M.Kom.', 'role' => 'Anggota'],
                    ['name' => 'WENNY LADHUNKA NUR ALIYYA S.Pt., M.Si.', 'role' => 'Anggota'],
                    ['name' => 'YORA UTAMI PUTRI PER S.Pi., M.P.', 'role' => 'Anggota'],
                    ['name' => 'EKA FAIS WAHYULI S.E., M.M.', 'role' => 'Anggota'],
                ]
            ],
            [
                'name' => 'Pusat Riset Rekayasa Teknologi, Kecerdasan Buatan, dan Transformasi Digital Berkelanjutan',
                'acronym' => 'TEKNOVASI',
                'description' => 'Pusat riset yang berfokus pada rekayasa teknologi, pengembangan kecerdasan buatan (AI), dan transformasi digital berkelanjutan.',
                'icon' => 'heroicon-o-cpu-chip',
                'order' => 3,
                'members' => [
                    ['name' => 'Dr. Ir. ZAINAL ABIDIN S.T., M.Eng.', 'role' => 'Ketua'],
                    ['name' => 'HAMMAM ROFIQI AGUSTAPRAJA S.T., M.T. PhD', 'role' => 'Sekretaris'],
                    ['name' => 'MUNIF S.Kom., M.Kom.', 'role' => 'Anggota'],
                    ['name' => 'Dr. Ir. KEMAL FAROUQ MAULADI S.Kom., M.Kom. PhD', 'role' => 'Anggota'],
                    ['name' => 'MIFTAHUS SHOLIHIN S.Kom., M.Cs., Ph.D.', 'role' => 'Anggota'],
                    ['name' => 'Dr. Ir. NUR NAFI\'IYAH S.Kom., M.Kom.', 'role' => 'Anggota'],
                    ['name' => 'SITI MUJILAHWATI S.Kom., M.Kom., Ph.D.', 'role' => 'Anggota'],
                    ['name' => 'Ir. AFFAN BACHRI S.T., M.T.', 'role' => 'Anggota'],
                    ['name' => 'Ir. DWI KARTIKASARI S.T., M.T.', 'role' => 'Anggota'],
                    ['name' => 'MOH ROSIDI ZAMRONI S.Kom., M.Kom.', 'role' => 'Anggota'],
                    ['name' => 'RETNO WARDHANI S.Kom., M.Kom.', 'role' => 'Anggota'],
                    ['name' => 'Ir. RIO RAHMA DHANA S.T., M.T. IPM., ASEAN. Eng', 'role' => 'Anggota'],
                ]
            ],
            [
                'name' => 'Pusat Riset Transformasi Sosial, Ekonomi Berkelanjutan, Hukum, dan Tata Kelola Berkeadilan',
                'acronym' => 'SOSIONUSA',
                'description' => 'Pusat riset yang berfokus pada transformasi sosial, pembangunan ekonomi berkelanjutan, kajian hukum, dan tata kelola pemerintahan yang berkeadilan.',
                'icon' => 'heroicon-o-scale',
                'order' => 4,
                'members' => [
                    ['name' => 'Dr. SABILAR ROSYAD, S.E., M.M.', 'role' => 'Ketua'],
                    ['name' => 'SANI RUSMINAH, S.E., M.Si.', 'role' => 'Sekretaris'],
                    ['name' => 'Dr. DHITA DHORA DAMAYANTI, S.E., M.M.', 'role' => 'Anggota'],
                    ['name' => 'Dr. FITRI NURJANAH S.E., M.A.', 'role' => 'Anggota'],
                    ['name' => 'Dr. MOH AH SUBHAN ZA S.H.I., M.E.I.', 'role' => 'Anggota'],
                    ['name' => 'Dr. MOHAMMAD SYAFIK S.E., M.Ak.', 'role' => 'Anggota'],
                    ['name' => 'Dr. MUHAMMAD CHUSNUL KHITAM S.A.P., M.A.P.', 'role' => 'Anggota'],
                    ['name' => 'AN\'IM FATTACH, S.HI., M.HI.', 'role' => 'Anggota'],
                    ['name' => 'LEVIA INGGRIT SAYEKTI S.E., M.M.', 'role' => 'Anggota'],
                    ['name' => 'M KHAIRUL ANAM S.H., S.P., M.P., MBA.', 'role' => 'Anggota'],
                    ['name' => 'Dr. YENNI VERA FIBRIYANTI S.E., M.Akt', 'role' => 'Anggota'],
                    ['name' => 'JA\'FAR SHODIQ S.HI., M.HI.', 'role' => 'Anggota'],
                ]
            ],
            [
                'name' => 'Pusat Riset Inovasi Kesehatan, Lingkungan, Kebencanaan, dan Ketahanan Iklim Berkelanjutan',
                'acronym' => 'RESILIA',
                'description' => 'Pusat riset yang berfokus pada inovasi kesehatan, kelestarian lingkungan, mitigasi kebencanaan, dan ketahanan terhadap perubahan iklim.',
                'icon' => 'heroicon-o-heart',
                'order' => 5,
                'members' => [
                    ['name' => 'Dr. MIMATUN NASIHAH S.Si., M.Pd.', 'role' => 'Ketua'],
                    ['name' => 'NUR LATHIFAH SYAKBANAH S.KM., M.PH.', 'role' => 'Sekretaris'],
                    ['name' => 'Dr. EKO SULISTIONO S.Pd., M.Pd.', 'role' => 'Anggota'],
                    ['name' => 'Dr. Ir. NUR AZIZAH AFFANDY S.T., M.T.', 'role' => 'Anggota'],
                    ['name' => 'ERNA HAYATI S.Si., M.Si.', 'role' => 'Anggota'],
                    ['name' => 'HUSNUL MUTHOHAROH S.ST., M.Kes.', 'role' => 'Anggota'],
                    ['name' => 'MARSHA SAVIRA AGATHA PUTRI S.ST., M.Sc.', 'role' => 'Anggota'],
                    ['name' => 'RAYINDA ASETI PRAFIANTI S.Pd., M.Pd.', 'role' => 'Anggota'],
                    ['name' => 'RIFKY AISYATUL FAROH S.Si., M.Mat.', 'role' => 'Anggota'],
                    ['name' => 'SISKA AYU WULANDARI S.Si., M.Si.', 'role' => 'Anggota'],
                    ['name' => 'SITI SHOLIKHA S.Keb., Bd., M.Kes.', 'role' => 'Anggota'],
                    ['name' => 'SRI SETYANINGSIH S.Si., M.Sc.', 'role' => 'Anggota'],
                    ['name' => 'GADING WILDA ANIRIANI, S.Si., M.Si', 'role' => 'Anggota'],
                    ['name' => 'DANANG BAGUS REKNADI S.Kom., M.Kom.', 'role' => 'Anggota'],
                ]
            ],
        ];

        foreach ($centers as $centerData) {
            $members = $centerData['members'];
            unset($centerData['members']);

            $center = ResearchCenter::create($centerData);

            foreach ($members as $index => $member) {
                $center->members()->create([
                    'name' => $member['name'],
                    'role' => $member['role'],
                    'order' => $index + 1,
                ]);
            }
        }
    }
}