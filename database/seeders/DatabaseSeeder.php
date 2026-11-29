<?php

namespace Database\Seeders;

use App\Models\B2bInquiry;
use App\Models\CourseEvent;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderLog;
use App\Models\Service;
use App\Models\SkylabyuProfile;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Demo Users for Each Role
        $admin = User::updateOrCreate(
            ['email' => 'admin@talentopia.id'],
            [
                'name' => 'Raka Pratama (Admin)',
                'password' => $password,
                'role' => 'admin',
                'whatsapp' => '6281275001001',
                'is_verified' => true,
                'wallet_balance' => 0,
                'alias_name' => 'HQ Admin Skylabyu',
                'email_verified_at' => now(),
            ]
        );

        $qc = User::updateOrCreate(
            ['email' => 'qc@talentopia.id'],
            [
                'name' => 'Nadia Kusuma (QC)',
                'password' => $password,
                'role' => 'qc',
                'whatsapp' => '6281275001002',
                'is_verified' => true,
                'wallet_balance' => 150000,
                'alias_name' => 'QC Lead #01',
                'email_verified_at' => now(),
            ]
        );

        $worker = User::updateOrCreate(
            ['email' => 'worker@talentopia.id'],
            [
                'name' => 'Dimas Saputra',
                'password' => $password,
                'role' => 'worker',
                'whatsapp' => '6281275001003',
                'is_verified' => true,
                'wallet_balance' => 450000,
                'alias_name' => 'DevCraft #04',
                'email_verified_at' => now(),
            ]
        );

        $booster = User::updateOrCreate(
            ['email' => 'booster@talentopia.id'],
            [
                'name' => 'Fajar Hidayat',
                'password' => $password,
                'role' => 'booster',
                'whatsapp' => '6281275001004',
                'is_verified' => true,
                'wallet_balance' => 320000,
                'alias_name' => 'Phantom Carry #09',
                'email_verified_at' => now(),
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@talentopia.id'],
            [
                'name' => 'Aulia Rahmawati',
                'password' => $password,
                'role' => 'customer',
                'whatsapp' => '6281275001005',
                'is_verified' => true,
                'wallet_balance' => 0,
                'alias_name' => null,
                'email_verified_at' => now(),
            ]
        );

        // 2. Services Catalog (Agency & Arena)
        $servicesData = [
            // Talentopia Agency
            [
                'pillar' => 'agency',
                'category' => 'Joki Tugas',
                'name' => 'Joki Makalah & Karya Ilmiah',
                'slug' => 'joki-makalah',
                'description' => 'Penyusunan makalah akademik terstruktur lengkap dengan sitasi APA/IEEE, cek plagiarisme rendah, dan revisi terjamin.',
                'base_price' => 15000,
                'unit_type' => 'Per Halaman',
                'is_slot_open' => true,
                'is_active' => true,
            ],
            [
                'pillar' => 'agency',
                'category' => 'Joki Tugas',
                'name' => 'PPT Presentasi Profesional',
                'slug' => 'ppt-presentasi',
                'description' => 'Desain slide presentasi modern, infografis rapi, dan visual storytelling siap pakai untuk seminar, sidang, atau pitch deck.',
                'base_price' => 10000,
                'unit_type' => 'Per Slide',
                'is_slot_open' => true,
                'is_active' => true,
            ],
            [
                'pillar' => 'agency',
                'category' => 'Joki Tugas',
                'name' => 'Tugas Coding & Debugging',
                'slug' => 'tugas-coding',
                'description' => 'Pengerjaan tugas pemrograman PHP/Laravel, Python, JavaScript, C++, atau struktur data lengkap dengan penjelasan alur kode.',
                'base_price' => 75000,
                'unit_type' => 'Per Tugas',
                'is_slot_open' => true,
                'is_active' => true,
            ],
            [
                'pillar' => 'agency',
                'category' => 'Web & Desain',
                'name' => 'Pembuatan Website Custom',
                'slug' => 'pembuatan-website',
                'description' => 'Pengembangan website responsif (Company Profile, UMKM, Sistem Informasi, atau Landing Page) dengan stack Laravel & Tailwind CSS.',
                'base_price' => 850000,
                'unit_type' => 'Per Proyek',
                'is_slot_open' => true,
                'is_active' => true,
            ],
            [
                'pillar' => 'agency',
                'category' => 'Web & Desain',
                'name' => 'Desain UI/UX Aplikasi & Web',
                'slug' => 'desain-ui-ux',
                'description' => 'Perancangan wireframe, design system, dan high-fidelity prototype interaktif di Figma untuk aplikasi mobile maupun web.',
                'base_price' => 65000,
                'unit_type' => 'Per Screen',
                'is_slot_open' => true,
                'is_active' => true,
            ],

            // Talentopia Arena
            [
                'pillar' => 'arena',
                'category' => 'MOBA',
                'name' => 'Mobile Legends Rank Boost',
                'slug' => 'mobile-legends',
                'description' => 'Layanan push rank Epic hingga Mythical Immortal aman, winrate terjaga, tanpa cheat, dan bisa request hero favorit.',
                'base_price' => 12000,
                'unit_type' => 'Per Bintang',
                'is_slot_open' => true,
                'is_active' => true,
            ],
            [
                'pillar' => 'arena',
                'category' => 'MOBA',
                'name' => 'Honor of Kings Rank Boost',
                'slug' => 'honor-of-kings',
                'description' => 'Jasa push rank Honor of Kings oleh ex-top global & semi-pro player Skylabyu dengan progres transparan.',
                'base_price' => 14000,
                'unit_type' => 'Per Bintang',
                'is_slot_open' => true,
                'is_active' => true,
            ],
            [
                'pillar' => 'arena',
                'category' => 'PC Game',
                'name' => 'Valorant Competitive Boost',
                'slug' => 'valorant',
                'description' => 'Push rank Iron sampai Immortal dimainkan manual oleh booster terverifikasi dengan opsi offline mode & VPN lokal.',
                'base_price' => 85000,
                'unit_type' => 'Per Tier',
                'is_slot_open' => true,
                'is_active' => true,
            ],
            [
                'pillar' => 'arena',
                'category' => 'PC Game',
                'name' => 'Dota 2 MMR Calibration & Boost',
                'slug' => 'dota-2',
                'description' => 'Jasa naik MMR dan kalibrasi akun Dota 2 dengan jaminan role queue dan replay analisis singkat.',
                'base_price' => 95000,
                'unit_type' => 'Per 100 MMR',
                'is_slot_open' => true,
                'is_active' => true,
            ],
            [
                'pillar' => 'arena',
                'category' => 'RPG & Open World',
                'name' => 'Genshin Impact Exploration & Spiral Abyss',
                'slug' => 'genshin-impact',
                'description' => 'Jasa rawat akun harian, 100% eksplorasi map, farming Primogems, dan clear Spiral Abyss 36 stars.',
                'base_price' => 50000,
                'unit_type' => 'Per Paket',
                'is_slot_open' => false,
                'is_active' => true,
            ],
        ];

        $services = [];
        foreach ($servicesData as $service) {
            $services[$service['slug']] = Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }

        // 3. Skylabyu Profiles (3 Mentors, 4 Portfolios, 2 Events)
        $profiles = [
            // 3 Mentors
            [
                'section_type' => 'mentor',
                'title' => 'Muhammad Rizky Al-Farisi',
                'subtitle' => 'Senior Backend Engineer & Alumni Skylabyu 2021',
                'description' => 'Berpengalaman membangun arsitektur microservices dan platform SaaS skala nasional. Aktif membimbing talenta muda Riau di bidang Laravel & Cloud Engineering.',
                'image' => 'images/skylabyu/mentor-rizky.jpg',
                'event_date' => null,
                'external_link' => 'https://linkedin.com/in/rizky-alfarisi-skylabyu',
                'is_featured' => true,
            ],
            [
                'section_type' => 'mentor',
                'title' => 'Siti Nurhaliza Tanjung',
                'subtitle' => 'Lead Product Designer & Alumni Skylabyu 2022',
                'description' => 'Spesialis UI/UX Research dan Design System untuk produk fintech & edutech. Telah melatih lebih dari 300 siswa SMK dan mahasiswa di Sumatera.',
                'image' => 'images/skylabyu/mentor-siti.jpg',
                'event_date' => null,
                'external_link' => 'https://dribbble.com/sitinurhaliza-skylabyu',
                'is_featured' => true,
            ],
            [
                'section_type' => 'mentor',
                'title' => 'Bagas Prakoso Wijaya',
                'subtitle' => 'Esports Coach & Arena Captain Skylabyu',
                'description' => 'Mantan analis tim esports divisi MOBA & FPS tingkat nasional. Mengawasi standar fair-play dan kualitas booster di Talentopia Arena.',
                'image' => 'images/skylabyu/mentor-bagas.jpg',
                'event_date' => null,
                'external_link' => 'https://instagram.com/bagas.skylabyu',
                'is_featured' => true,
            ],

            // 4 Portfolios
            [
                'section_type' => 'portfolio',
                'title' => 'Sistem Informasi PPDB & Akademik SMK Negeri Riau',
                'subtitle' => 'Web & Desain • Laravel Fullstack',
                'description' => 'Platform penerimaan siswa baru terintegrasi verifikasi berkas digital dan dashboard rekapitulasi real-time untuk sekolah kejuruan di Pekanbaru.',
                'image' => 'images/skylabyu/portfolio-ppdb.jpg',
                'event_date' => null,
                'external_link' => 'https://github.com/skylabyu/ppdb-smk-riau',
                'is_featured' => true,
            ],
            [
                'section_type' => 'portfolio',
                'title' => 'Lancangkuning Mart — E-Commerce UMKM Riau',
                'subtitle' => 'Web & Desain • UI/UX & Marketplace',
                'description' => 'Aplikasi katalog dan pemesanan produk kriya serta kuliner khas Melayu Riau lengkap dengan integrasi ongkir lokal.',
                'image' => 'images/skylabyu/portfolio-umkm.jpg',
                'event_date' => null,
                'external_link' => 'https://github.com/skylabyu/lancangkuning-mart',
                'is_featured' => true,
            ],
            [
                'section_type' => 'portfolio',
                'title' => 'SiakadMini & E-Raport Merdeka',
                'subtitle' => 'Agency Project • Edutech Platform',
                'description' => 'Aplikasi web penilaian berbasis Kurikulum Merdeka dengan ekspor PDF otomatis dan manajemen kompetensi siswa.',
                'image' => 'images/skylabyu/portfolio-eraport.jpg',
                'event_date' => null,
                'external_link' => 'https://github.com/skylabyu/eraport-merdeka',
                'is_featured' => false,
            ],
            [
                'section_type' => 'portfolio',
                'title' => 'Skylabyu Tournament Bracket Engine',
                'subtitle' => 'Arena Project • Real-time Esports Bracket',
                'description' => 'Sistem manajemen turnamen komunitas untuk Mobile Legends dan Valorant lengkap dengan check-in tim dan live scoreboard.',
                'image' => 'images/skylabyu/portfolio-bracket.jpg',
                'event_date' => null,
                'external_link' => 'https://github.com/skylabyu/arena-bracket',
                'is_featured' => false,
            ],

            // 2 Community Events
            [
                'section_type' => 'event',
                'title' => 'Skylabyu DevFest & Gathering Pekanbaru 2026',
                'subtitle' => 'Community Meetup • Pekanbaru',
                'description' => 'Temu karya developer muda, alumni Skylabyu, dan showcase proyek digital kreatif se-Provinsi Riau.',
                'image' => 'images/skylabyu/event-devfest.jpg',
                'event_date' => now()->addDays(21)->setTime(9, 0),
                'external_link' => 'https://skylabyu.id/events/devfest-pekanbaru-2026',
                'is_featured' => true,
            ],
            [
                'section_type' => 'event',
                'title' => 'Skylabyu Arena Community Cup Season 4',
                'subtitle' => 'Esports Community Tournament • Hybrid Riau',
                'description' => 'Turnamen komunitas tahunan cabang Mobile Legends dan Valorant berhadiah total Rp10.000.000 sekaligus seleksi talent booster resmi.',
                'image' => 'images/skylabyu/event-arenacup.jpg',
                'event_date' => now()->addDays(35)->setTime(13, 0),
                'external_link' => 'https://skylabyu.id/events/arena-cup-s4',
                'is_featured' => true,
            ],
        ];

        foreach ($profiles as $profile) {
            SkylabyuProfile::updateOrCreate(
                [
                    'section_type' => $profile['section_type'],
                    'title' => $profile['title'],
                ],
                $profile
            );
        }

        // 4. Talentopia Academy Courses & Events (3 Riau-focused items)
        $coursesData = [
            [
                'title' => 'Bootcamp Fullstack Laravel & Tailwind CSS: Siap Kerja & UKK',
                'slug' => 'bootcamp-fullstack-laravel-riau-2026',
                'type' => 'bootcamp',
                'description' => 'Program intensif 4 minggu tatap muka di Pekanbaru khusus pelajar SMK, mahasiswa, dan fresh graduate Riau untuk membangun aplikasi web nyata siap portofolio.',
                'price' => 350000,
                'schedule' => now()->addDays(14)->setTime(9, 0),
                'mentor_name' => 'Muhammad Rizky Al-Farisi',
                'quota' => 30,
                'location_type' => 'offline_riau',
                'is_open' => true,
            ],
            [
                'title' => 'Webinar UI/UX Portfolio & Freelance Roadmap untuk Pelajar Riau',
                'slug' => 'webinar-uiux-freelance-roadmap-2026',
                'type' => 'webinar',
                'description' => 'Sesi interaktif gratis membahas cara membangun portofolio desain dari nol, standar industri agency, dan cara mendapatkan klien pertama.',
                'price' => 0,
                'schedule' => now()->addDays(7)->setTime(19, 30),
                'mentor_name' => 'Siti Nurhaliza Tanjung',
                'quota' => 200,
                'location_type' => 'online',
                'is_open' => true,
            ],
            [
                'title' => 'Riau Digital Youth Hackathon 2026: Solusi Cerdas Daerah',
                'slug' => 'riau-digital-youth-hackathon-2026',
                'type' => 'hackathon',
                'description' => 'Kompetisi 24 jam membangun prototipe solusi digital untuk sektor UMKM, pendidikan, dan pariwisata di Provinsi Riau bersama mentor industri.',
                'price' => 50000,
                'schedule' => now()->addDays(28)->setTime(8, 0),
                'mentor_name' => 'Muhammad Rizky Al-Farisi & Tim Skylabyu',
                'quota' => 60,
                'location_type' => 'offline_riau',
                'is_open' => true,
            ],
        ];

        $courses = [];
        foreach ($coursesData as $course) {
            $courses[$course['slug']] = CourseEvent::updateOrCreate(
                ['slug' => $course['slug']],
                $course
            );
        }

        // Sample Enrollment
        Enrollment::updateOrCreate(
            [
                'user_id' => $customer->id,
                'course_event_id' => $courses['bootcamp-fullstack-laravel-riau-2026']->id,
            ],
            [
                'payment_status' => 'paid',
                'certificate_url' => null,
            ]
        );

        // 5. Sample B2B School Inquiry (Riau)
        B2bInquiry::updateOrCreate(
            [
                'school_name' => 'SMK Negeri 2 Pekanbaru',
                'program_type' => 'workshop_ukk',
            ],
            [
                'city_riau' => 'Pekanbaru',
                'pic_name' => 'Bpk. Hendra Gunawan, S.Kom',
                'pic_whatsapp' => '6281276008899',
                'message' => 'Kami bermaksud mengundang tim praktisi Skylabyu & Talentopia untuk workshop persiapan Uji Kompetensi Keahlian (UKK) jurusan RPL/PPLG.',
                'status' => 'contacted',
            ]
        );

        // 6. Sample Orders, Details & Tracking Logs
        // Order 1: Talentopia Agency (Registered Customer)
        $agencyOrder = Order::updateOrCreate(
            ['invoice_code' => 'TLP-AGY-2026001'],
            [
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'customer_whatsapp' => $customer->whatsapp,
                'worker_id' => $worker->id,
                'service_id' => $services['pembuatan-website']->id,
                'pillar' => 'agency',
                'quantity' => 1,
                'urgency_level' => 'express',
                'total_price' => 1100000,
                'worker_payout' => 825000,
                'platform_fee' => 220000,
                'community_fee' => 55000,
                'deadline' => now()->addDays(5),
                'status' => 'in_progress',
                'payment_status' => 'paid_escrow',
            ]
        );

        OrderDetail::updateOrCreate(
            ['order_id' => $agencyOrder->id],
            [
                'brief_text' => 'Pembuatan website company profile klinik kecantikan di Pekanbaru menggunakan Laravel & Tailwind CSS, lengkap dengan halaman layanan, galeri before-after, dan tombol booking WhatsApp.',
                'attachment_path' => 'orders/briefs/tlp-agy-2026001-brief.pdf',
                'encrypted_game_creds' => null,
                'addons_json' => [
                    'express_delivery' => true,
                    'free_domain_setup' => true,
                    'seo_basic' => true,
                ],
                'result_file_path' => null,
                'revision_notes' => null,
            ]
        );

        if ($agencyOrder->logs()->count() === 0) {
            OrderLog::create([
                'order_id' => $agencyOrder->id,
                'updated_by' => $admin->id,
                'status_label' => 'Pembayaran Escrow Terverifikasi',
                'notes' => 'Dana sebesar Rp1.100.000 telah diamankan di rekening escrow Talentopia. Order diteruskan ke talent board.',
                'proof_image_path' => null,
            ]);
            OrderLog::create([
                'order_id' => $agencyOrder->id,
                'updated_by' => $worker->id,
                'status_label' => 'Order Diambil oleh Talent (DevCraft #04)',
                'notes' => 'Brief dan asset referensi telah dipelajari. Memulai slicing UI dan struktur database.',
                'proof_image_path' => null,
            ]);
            OrderLog::create([
                'order_id' => $agencyOrder->id,
                'updated_by' => $worker->id,
                'status_label' => 'Progres Pengerjaan 65%',
                'notes' => 'Halaman utama, katalog layanan, dan form booking WhatsApp sudah selesai. Lanjut ke integrasi admin panel.',
                'proof_image_path' => 'orders/proofs/tlp-agy-2026001-preview.png',
            ]);
        }

        // Order 2: Talentopia Arena (Quick Guest Checkout without login)
        $arenaOrder = Order::updateOrCreate(
            ['invoice_code' => 'TLP-ARN-2026001'],
            [
                'customer_id' => null,
                'customer_name' => 'Kevin Pratama',
                'customer_whatsapp' => '6285265009911',
                'worker_id' => $booster->id,
                'service_id' => $services['mobile-legends']->id,
                'pillar' => 'arena',
                'quantity' => 10,
                'urgency_level' => 'kilat',
                'total_price' => 160000,
                'worker_payout' => 120000,
                'platform_fee' => 32000,
                'community_fee' => 8000,
                'deadline' => now()->addHours(18),
                'status' => 'qc_review',
                'payment_status' => 'paid_escrow',
            ]
        );

        OrderDetail::updateOrCreate(
            ['order_id' => $arenaOrder->id],
            [
                'brief_text' => 'Push dari Mythic *15 ke Mythic Honor *25. Mohon jangan ubah emblem set utama.',
                'attachment_path' => null,
                'encrypted_game_creds' => [
                    'login_method' => 'Moonton',
                    'email_or_username' => 'kevin.mlbb.demo@example.com',
                    'password' => 'SecretDemoPass#2026',
                    'game_id_server' => '128492019 (2641)',
                ],
                'addons_json' => [
                    'request_hero' => ['Fanny', 'Ling', 'Hayabusa'],
                    'appear_offline' => true,
                    'express_kilat' => true,
                ],
                'result_file_path' => 'orders/results/tlp-arn-2026001-final-rank.png',
                'revision_notes' => null,
            ]
        );

        if ($arenaOrder->logs()->count() === 0) {
            OrderLog::create([
                'order_id' => $arenaOrder->id,
                'updated_by' => $admin->id,
                'status_label' => 'Order Arena Terkonfirmasi',
                'notes' => 'Guest checkout berhasil diverifikasi. Kredensial akun diamankan dengan enkripsi AES-256.',
                'proof_image_path' => null,
            ]);
            OrderLog::create([
                'order_id' => $arenaOrder->id,
                'updated_by' => $booster->id,
                'status_label' => 'Sedang Push Rank (5/10 Bintang)',
                'notes' => 'Win streak 5 match menggunakan Ling & Hayabusa. Posisi sementara Mythic *20.',
                'proof_image_path' => 'orders/proofs/tlp-arn-2026001-ws5.png',
            ]);
            OrderLog::create([
                'order_id' => $arenaOrder->id,
                'updated_by' => $booster->id,
                'status_label' => 'Target Tercapai — Menunggu Verifikasi QC',
                'notes' => 'Target Mythic *25 tercapai dalam 11 jam. Akun sudah logout bersih dan siap dicek oleh tim QC.',
                'proof_image_path' => 'orders/proofs/tlp-arn-2026001-done.png',
            ]);
        }

        // 7. Sample Withdrawal Request
        Withdrawal::updateOrCreate(
            [
                'user_id' => $worker->id,
                'account_number' => '1080019283746',
                'amount' => 250000,
            ],
            [
                'bank_name' => 'Bank Mandiri',
                'account_holder' => 'Dimas Saputra',
                'status' => 'pending',
                'proof_transfer' => null,
            ]
        );
    }
}
