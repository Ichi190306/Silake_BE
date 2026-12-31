<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@silakebe.go.id'],
            [
                'name' => 'Administrator Silake Be',
                'password' => Hash::make('password123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $settings = [
            ['key' => 'site_name', 'value' => 'Silake Be', 'group' => 'general', 'type' => 'text', 'label' => 'Nama Website'],
            ['key' => 'site_subtitle', 'value' => 'Sistem Informasi Layanan Keluarga Berencana', 'group' => 'general', 'type' => 'text', 'label' => 'Subtema Website'],
            ['key' => 'footer_slogan', 'value' => 'Keluarga Berencana, Untuk Tanjab Timur Merata', 'group' => 'general', 'type' => 'text', 'label' => 'Slogan Footer'],

            ['key' => 'hero_title', 'value' => 'Keluarga Sehat, Masa Depan Lebih Terencana.', 'group' => 'hero', 'type' => 'text', 'label' => 'Judul Utama Hero'],
            ['key' => 'hero_description', 'value' => 'Bersama Silake Be, wujudkan keluarga sehat, sejahtera dan berkualitas.', 'group' => 'hero', 'type' => 'textarea', 'label' => 'Deskripsi Singkat Hero'],
            ['key' => 'hero_badge_text', 'value' => 'Keluarga Sehat, Indonesia Kuat', 'group' => 'hero', 'type' => 'text', 'label' => 'Teks Lencana Hero'],
            ['key' => 'hero_image', 'value' => 'images/jembatan-muara-sabak.jpg', 'group' => 'hero', 'type' => 'image', 'label' => 'Gambar Background Hero'],

            ['key' => 'registration_banner_title', 'value' => 'Pendaftaran Layanan KB', 'group' => 'registration', 'type' => 'text', 'label' => 'Judul Banner Pendaftaran'],
            ['key' => 'registration_banner_description', 'value' => 'Mudah, cepat, dan praktis! Daftarkan diri Anda melalui Google Form dengan klik tombol di bawah ini.', 'group' => 'registration', 'type' => 'textarea', 'label' => 'Deskripsi Banner Pendaftaran'],
            ['key' => 'registration_banner_image', 'value' => null, 'group' => 'registration', 'type' => 'image', 'label' => 'Gambar Banner Pendaftaran'],
            ['key' => 'google_form_url', 'value' => 'https://docs.google.com/forms/', 'group' => 'registration', 'type' => 'url', 'label' => 'Link Google Form Pendaftaran'],

            ['key' => 'office_address', 'value' => 'Komplek Perkantoran Bukit Menderang Muara Sabak', 'group' => 'contact', 'type' => 'textarea', 'label' => 'Alamat Kantor'],
            ['key' => 'whatsapp_number', 'value' => '0812-3456-7890', 'group' => 'contact', 'type' => 'text', 'label' => 'Nomor WhatsApp'],
            ['key' => 'service_hours', 'value' => 'Senin – Jumat, 08.00 – 16.00 WIB', 'group' => 'contact', 'type' => 'text', 'label' => 'Jam Pelayanan'],
            ['key' => 'contact_email', 'value' => 'layanan@silakebe.tanjabtimkab.go.id', 'group' => 'contact', 'type' => 'email', 'label' => 'Email Kontak'],
            ['key' => 'map_embed_url', 'value' => 'https://www.google.com/maps?q=Komplek+Perkantoran+Bukit+Menderang+Muara+Sabak+Tanjung+Jabung+Timur&output=embed', 'group' => 'contact', 'type' => 'url', 'label' => 'URL Embed Peta Lokasi'],

            ['key' => 'social_instagram', 'value' => 'https://www.instagram.com', 'group' => 'social', 'type' => 'url', 'label' => 'URL Instagram'],
            ['key' => 'social_tiktok', 'value' => 'https://www.tiktok.com', 'group' => 'social', 'type' => 'url', 'label' => 'URL TikTok'],
            ['key' => 'social_facebook', 'value' => 'https://www.facebook.com', 'group' => 'social', 'type' => 'url', 'label' => 'URL Facebook'],
        ];

        foreach ($settings as $item) {
            Setting::query()->updateOrCreate(['key' => $item['key']], $item);
        }
        Setting::clearCache();

        $services = [
            [
                'name' => 'Konseling Keluarga Berencana',
                'slug' => 'konseling-keluarga-berencana',
                'category' => 'Konseling & Edukasi',
                'short_description' => 'Pendampingan dan informasi awal bagi pasangan usia subur untuk memilih layanan KB sesuai kebutuhan keluarga.',
                'description' => "Layanan konseling Keluarga Berencana bertujuan membantu calon peserta memahami pilihan metode kontrasepsi yang tersedia secara objektif dan nyaman.\n\nPetugas penyuluh dan tenaga kesehatan akan memberikan penjelasan menyeluruh sebelum masyarakat menentukan layanan yang diinginkan di fasilitas pelayanan terdekat.",
                'requirements' => 'Membawa kartu identitas yang berlaku dan melakukan pendaftaran melalui halaman Pendaftaran atau datang langsung pada jam pelayanan.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Pelayanan KB Implan',
                'slug' => 'pelayanan-kb-implan',
                'category' => 'Metode Jangka Panjang',
                'short_description' => 'Layanan kontrasepsi jangka panjang dengan pendampingan langsung oleh tenaga kesehatan berkompeten.',
                'description' => "Pelayanan KB Implan tersedia bagi masyarakat di wilayah Kabupaten Tanjung Jabung Timur melalui fasilitas pelayanan kesehatan yang ditunjuk.\n\nUntuk detail kesiapan dan informasi teknis pelayanan, peserta akan diarahkan mengikuti sesi pemeriksaan dan konseling awal bersama petugas kesehatan.",
                'requirements' => 'Mengisi formulir pendaftaran, membawa identitas diri (KTP/KK), serta mengikuti konseling awal oleh petugas.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Pelayanan KB IUD',
                'slug' => 'pelayanan-kb-iud',
                'category' => 'Metode Jangka Panjang',
                'short_description' => 'Layanan alat kontrasepsi dalam rahim dengan prosedur terstandar di fasilitas kesehatan resmi.',
                'description' => "Pelayanan KB IUD merupakan salah satu pilihan perencanaan keluarga jangka panjang yang difasilitasi melalui jaringan layanan KB daerah.\n\nCalon peserta dapat mendaftar secara daring terlebih dahulu untuk mendapatkan jadwal pelayanan di fasilitas kesehatan terdekat.",
                'requirements' => 'Membawa KTP atau Kartu Keluarga dan mengikuti tahapan konseling sebelum tindakan pelayanan.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Pelayanan KB Suntik',
                'slug' => 'pelayanan-kb-suntik',
                'category' => 'Layanan Berkala',
                'short_description' => 'Layanan KB berkala dengan jadwal kunjungan teratur sesuai arahan petugas kesehatan.',
                'description' => "Pelayanan KB Suntik disediakan bagi masyarakat yang memilih metode perencanaan keluarga berkala.\n\nPetugas akan membantu mencatat jadwal kunjungan ulang agar peserta tetap mendapatkan pendampingan secara teratur.",
                'requirements' => 'Membawa kartu identitas serta kartu peserta KB (apabila kunjungan lanjutan).',
                'sort_order' => 4,
            ],
            [
                'name' => 'Pelayanan KB Pil',
                'slug' => 'pelayanan-kb-pil',
                'category' => 'Layanan Berkala',
                'short_description' => 'Layanan penyediaan dan konsultasi penggunaan pil KB secara terarah bersama petugas.',
                'description' => "Layanan KB Pil disertai dengan edukasi penggunaan rutin agar peserta dapat merencanakan kehamilan dengan baik.\n\nMasyarakat dapat berkonsultasi langsung dengan petugas KB di kecamatan atau fasilitas pelayanan kesehatan terdekat.",
                'requirements' => 'Mengikuti konsultasi awal bersama petugas layanan KB.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Pelayanan KB Kondom',
                'slug' => 'pelayanan-kb-kondom',
                'category' => 'Layanan Non-Hormonal',
                'short_description' => 'Akses layanan kontrasepsi non-hormonal disertai informasi penggunaan yang tepat.',
                'description' => "Pelayanan KB Kondom merupakan bagian dari pemenuhan akses alat kontrasepsi yang mudah dijangkau oleh pasangan usia subur.\n\nInformasi lebih lanjut mengenai titik distribusi dapat diperoleh melalui kantor pelayanan atau kontak WhatsApp resmi Silake Be.",
                'requirements' => 'Mendaftar melalui layanan informasi atau menghubungi petugas penyuluh KB setempat.',
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['slug' => $service['slug']],
                array_merge($service, [
                    'is_active' => true,
                    'created_by' => $admin->id,
                ])
            );
        }

        $articles = [
            [
                'title' => 'Pelayanan KB Gratis Dalam Rangka Hari Keluarga Nasional',
                'slug' => 'pelayanan-kb-gratis-hari-keluarga-nasional',
                'excerpt' => 'Masyarakat Kabupaten Tanjung Jabung Timur antusias mengikuti kegiatan pelayanan KB gratis serentak dalam rangka memperingati Hari Keluarga Nasional.',
                'content' => "Dalam rangka memperingati Hari Keluarga Nasional, Pemerintah Kabupaten Tanjung Jabung Timur melalui program Silake Be menyelenggarakan kegiatan pelayanan Keluarga Berencana gratis bagi masyarakat.\n\nKegiatan ini melibatkan tenaga kesehatan dan penyuluh KB di berbagai kecamatan untuk memperluas jangkauan layanan serta memberikan edukasi mengenai pentingnya perencanaan keluarga.\n\nMasyarakat yang ingin mengikuti layanan serupa di periode berikutnya dapat memantau informasi terbaru melalui portal Silake Be atau mendaftar langsung melalui tautan Google Form pada menu Pendaftaran.",
                'published_at' => '2026-12-20 09:00:00',
            ],
            [
                'title' => 'Sosialisasi Program Bangga Kencana di Kecamatan',
                'slug' => 'sosialisasi-program-bangga-kencana-di-kecamatan',
                'excerpt' => 'Tim penyuluh melaksanakan sosialisasi Program Bangga Kencana guna meningkatkan pemahaman masyarakat tentang keluarga berkualitas.',
                'content' => "Sosialisasi Program Pembangunan Keluarga, Kependudukan, dan Keluarga Berencana (Bangga Kencana) kembali digelar di tingkat kecamatan dengan melibatkan tokoh masyarakat, kader, dan pasangan usia subur.\n\nMelalui forum diskusi interaktif, warga mendapatkan informasi mengenai akses layanan KB, peran keluarga dalam tumbuh kembang anak, serta pemanfaatan layanan pendaftaran daring Silake Be.\n\nDiharapkan sinergi antara kader lapangan dan masyarakat dapat mendorong pemerataan layanan keluarga berencana hingga ke pelosok Tanjung Jabung Timur.",
                'published_at' => '2026-12-15 10:30:00',
            ],
            [
                'title' => 'Ayo Ikut KB, Wujudkan Keluarga Berkualitas',
                'slug' => 'ayo-ikut-kb-wujudkan-keluarga-berkualitas',
                'excerpt' => 'Perencanaan keluarga yang matang menjadi langkah awal membangun keluarga sehat, sejahtera, dan berdaya saing di Tanjung Jabung Timur.',
                'content' => "Program Keluarga Berencana bukan sekadar mengatur jarak kelahiran, tetapi juga merupakan upaya strategis untuk meningkatkan kualitas hidup setiap anggota keluarga.\n\nDengan perencanaan yang baik, orang tua dapat lebih optimal dalam memenuhi kebutuhan gizi, pendidikan, dan kesehatan anak.\n\nSilake Be hadir sebagai pusat informasi digital yang memudahkan masyarakat Tanjung Jabung Timur mengakses jenis layanan KB, berita kegiatan, serta pendaftaran online yang cepat dan praktis.",
                'published_at' => '2026-12-10 08:15:00',
            ],
            [
                'title' => 'Peningkatan Akses Layanan KB di Wilayah Pesisir Tanjab Timur',
                'slug' => 'peningkatan-akses-layanan-kb-wilayah-pesisir',
                'excerpt' => 'Upaya jemput bola terus diperkuat agar warga di wilayah pesisir dan perairan tetap memperoleh pelayanan KB yang setara.',
                'content' => "Kondisi geografis Kabupaten Tanjung Jabung Timur yang memiliki wilayah pesisir dan sungai menjadi perhatian utama dalam pemerataan layanan Keluarga Berencana.\n\nMelalui koordinasi antara petugas lapangan dan fasilitas kesehatan kecamatan, pelayanan KB terpadu dijadwalkan secara berkala agar masyarakat tidak perlu menempuh jarak jauh.\n\nWarga juga dapat berkonsultasi terlebih dahulu melalui layanan WhatsApp resmi sebelum datang ke lokasi pelayanan.",
                'published_at' => '2026-12-05 14:00:00',
            ],
            [
                'title' => 'Pelatihan Konseling KB bagi Kader dan Penyuluh Lapangan',
                'slug' => 'pelatihan-konseling-kb-kader-penyuluh',
                'excerpt' => 'Penguatan kapasitas komunikasi dan pendampingan bagi kader KB guna memberikan informasi yang ramah dan akurat kepada warga.',
                'content' => "Sebanyak puluhan kader dan penyuluh lapangan mengikuti kegiatan penguatan kapasitas konseling KB di Muara Sabak.\n\nPelatihan ini menekankan pentingnya komunikasi yang empatik, penyampaian informasi yang jelas, serta pemanfaatan sistem informasi Silake Be untuk membantu pendaftaran peserta baru.\n\nDengan bekal tersebut, kader diharapkan mampu menjadi jembatan informasi yang terpercaya di tengah masyarakat.",
                'published_at' => '2026-11-28 11:00:00',
            ],
            [
                'title' => 'Jadwal Pelayanan KB Terpadu di Komplek Perkantoran Bukit Menderang',
                'slug' => 'jadwal-pelayanan-kb-terpadu-bukit-menderang',
                'excerpt' => 'Informasi jam operasional serta alur pendaftaran layanan konsultasi dan administrasi KB di kantor pusat pelayanan.',
                'content' => "Masyarakat yang membutuhkan informasi atau konsultasi tatap muka terkait layanan Keluarga Berencana dapat mengunjungi kantor pelayanan di Komplek Perkantoran Bukit Menderang Muara Sabak.\n\nPelayanan dibuka setiap hari kerja, Senin hingga Jumat pukul 08.00 sampai 16.00 WIB.\n\nUntuk mempercepat proses administrasi, masyarakat disarankan mengisi formulir pendaftaran online melalui menu Pendaftaran sebelum berkunjung.",
                'published_at' => '2026-11-20 08:30:00',
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                array_merge($article, [
                    'is_published' => true,
                    'user_id' => $admin->id,
                ])
            );
        }
    }
}
