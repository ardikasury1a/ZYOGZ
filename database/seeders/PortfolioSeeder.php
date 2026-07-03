<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Education;
use App\Models\Certification;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate tables to prevent duplicates when re-seeding
        Profile::truncate();
        Experience::truncate();
        Skill::truncate();
        Education::truncate();
        Certification::truncate();

        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        // Profile
        Profile::create([
            'name' => 'Ardika Surya Permadani',
            'title' => 'Tax Administration & Finance',
            'avatar' => 'avatars/01KWGY4472DNQ905QT26WVD3K0.jpeg',
            'email' => 'ardikasuryapermadani@gmail.com',
            'phone' => '+6285973777270',
            'linkedin_url' => 'https://linkedin.com/in/ardikasurya',
            'biography' => 'Lulusan DIII Administrasi Perpajakan dari Universitas Diponegoro (IPK: 3.63/4.00) dengan keahlian kuat di bidang administrasi keuangan, analisis data, dan pengendalian internal. Memiliki pengalaman kerja di bidang akuntansi, yang membentuk pola kerja detail, sistematis, dan adaptif. Terbukti mampu memimpin koordinasi tim serta berkomunikasi secara efektif untuk mendukung peningkatan kualitas proses dan kepatuhan operasional di lingkungan kerja yang dinamis.',
        ]);

        // Experiences
        Experience::create([
            'job_title' => 'Staff Accounting',
            'company' => 'Wadja Karya Dunia',
            'start_year' => 'Nov 2025',
            'end_year' => 'Sekarang',
            'description' => "• Mengelola dan mencatat transaksi keuangan harian serta arus kas secara akurat, meliputi penjualan, pembelian, penerimaan, dan pengeluaran kas.\n• Mengkoordinasikan dan memberikan pelatihan (onboarding) bagi tenaga kerja baru dalam mengoperasikan sistem internal perusahaan sebagai Super Admin MBG.\n• Memantau tagihan pelanggan (Account Receivable), memastikan ketepatan waktu pembayaran, serta melakukan tindak lanjut (follow-up) yang efektif terhadap tunggakan guna menjaga stabilitas arus kas.",
            'sort_order' => 1,
        ]);

        Experience::create([
            'job_title' => 'Intern Keuangan & Umum',
            'company' => 'PT Jasa Raharja',
            'start_year' => 'Desember 2024',
            'end_year' => 'Maret 2025',
            'description' => "• Mendukung pengelolaan administrasi operasional perusahaan, termasuk administrasi kepegawaian, pengadaan barang/jasa (procurement), serta realisasi anggaran.\n• Mengkoordinasikan dan memproses klaim asuransi korban kecelakaan lalu lintas guna memastikan pelayanan berjalan cepat dan tepat.\n• Melakukan verifikasi, validasi, dan input dokumen klaim ke dalam sistem database perusahaan untuk menjaga akurasi serta akuntabilitas data.",
            'sort_order' => 2,
        ]);

        Experience::create([
            'job_title' => 'Intern Bidang Perekonomian & SDA',
            'company' => 'BAPPEDA Kab. Pati',
            'start_year' => 'Jun 2024',
            'end_year' => 'September 2024',
            'description' => "• Melakukan pengarsipan, koreksi, dan validasi data pelayanan BAPPEDA untuk memastikan kelengkapan, keteraturan, dan integrasi data administratif.\n• Bertindak sebagai Master of Ceremony (MC) pada forum kedinasan terkait pengembangan nilai ekonomi sektor pertanian dan optimalisasi wisata alam.\n• Membantu monitoring dan evaluasi perkembangan pembangunan daerah melalui pemetaan potensi Usaha Mikro, Kecil, dan Menengah (UMKM).",
            'sort_order' => 3,
        ]);

        // Skills
        $skills = [
            ['name' => 'Accurate', 'category' => 'Financial & Tax Software', 'sort_order' => 1],
            ['name' => 'MYOB', 'category' => 'Financial & Tax Software', 'sort_order' => 2],
            ['name' => 'Coretax System', 'category' => 'Financial & Tax Software', 'sort_order' => 3],
            ['name' => 'Microsoft Excel (Advanced)', 'category' => 'Productivity Tools', 'sort_order' => 4],
            ['name' => 'Microsoft Word', 'category' => 'Productivity Tools', 'sort_order' => 5],
            ['name' => 'Microsoft PowerPoint', 'category' => 'Productivity Tools', 'sort_order' => 6],
            ['name' => 'Financial Reporting', 'category' => 'Core Competencies', 'sort_order' => 7],
            ['name' => 'Cash Flow Management', 'category' => 'Core Competencies', 'sort_order' => 8],
            ['name' => 'Internal Control', 'category' => 'Core Competencies', 'sort_order' => 9],
            ['name' => 'Quality Assurance', 'category' => 'Core Competencies', 'sort_order' => 10],
            ['name' => 'Team Coordination', 'category' => 'Core Competencies', 'sort_order' => 11],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }

        // Education
        Education::create([
            'degree' => 'DIII Administrasi Perpajakan',
            'institution' => 'Universitas Diponegoro',
            'year' => 'IPK : 3.63 / 4.00',
            'description' => 'Mata Kuliah Relevan: Manajemen Bisnis, Manajemen Akuntansi, Pengendalian Internal, Perpajakan, Accounting',
            'sort_order' => 1,
        ]);

        // Certifications
        Certification::create([
            'name' => 'Brevet A & B CTT',
            'issuer' => 'Piranha Smart Center',
            'year' => 'Pelatihan sertifikasi profesional yang mendalami prinsip perpajakan Indonesia, akuntansi perpajakan, perhitungan pajak (PPh & PPN), serta strategi perencanaan pajak (tax planning).',
            'sort_order' => 1,
        ]);
    }
}
