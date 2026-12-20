<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\FooterLink;
use App\Models\MarqueeItem;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Stat;
use App\Models\Step;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdmin();
        $this->seedSettings();
        $this->seedServices();
        $this->seedProjects();
        $this->seedTestimonials();
        $this->seedSteps();
        $this->seedStats();
        $this->seedEnglishDemo();
        $this->seedFooterLinks();
        $this->seedMarqueeItems();
        $this->seedServiceMedia();
    }

    /**
     * Teks berjalan bawaan untuk pita slider.
     */
    private function seedMarqueeItems(): void
    {
        if (MarqueeItem::query()->exists()) {
            return;
        }

        $items = [
            'Creative Strategy',
            'Brand Identity',
            'Web Experience',
            'Mobile App',
            'AI Content',
            'Interactive Event',
            'Motion & 3D',
            'Digital Growth',
        ];

        foreach ($items as $index => $text) {
            MarqueeItem::create([
                'text' => $text,
                'text_en' => $text,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }

    private function seedAdmin(): void
    {
        Admin::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@monzaproject.id')],
            [
                'name' => 'Super Admin',
                'password' => env('ADMIN_PASSWORD', 'MonzaProject#2026'),
            ]
        );
    }

    private function seedSettings(): void
    {
        foreach (config('site.groups', []) as $group) {
            foreach ($group['fields'] as $key => $field) {
                Setting::firstOrCreate(
                    ['key' => $key],
                    ['value' => (string) ($field['default'] ?? '')]
                );
            }
        }
    }

    private function seedServices(): void
    {
        if (Service::query()->exists()) {
            return;
        }

        $services = [
            [
                'title' => 'Brand Identity & Strategy',
                'icon' => 'pen',
                'excerpt' => 'Identitas yang bukan cuma bagus dilihat, tapi jelas posisinya.',
                'description' => 'Kami bantu brand kamu menemukan suara, cerita, dan tampilan yang konsisten di semua titik sentuh — dari logo sampai template konten.',
                'features' => ['Riset & positioning brand', 'Logo dan sistem visual', 'Brand guideline siap pakai'],
                'sort_order' => 1,
            ],
            [
                'title' => 'Web Design & Development',
                'icon' => 'code',
                'excerpt' => 'Website cepat, responsif, dan dirancang untuk mengubah pengunjung jadi calon klien.',
                'description' => 'Landing page, company profile, sampai e-commerce. Kami rancang tampilan dan bangun dengan Laravel agar mudah dirawat dan cepat diakses.',
                'features' => ['UI/UX custom, bukan template', 'Laravel + optimasi kecepatan', 'Panel admin yang mudah dipakai'],
                'sort_order' => 2,
            ],
            [
                'title' => 'Mobile App Development',
                'icon' => 'smartphone',
                'excerpt' => 'Aplikasi Android dan iOS yang rapi, dari riset alur sampai rilis ke store.',
                'description' => 'Dari ide di kepala sampai aplikasi yang benar-benar dipakai. Kami fokus pada alur sederhana, tampilan bersih, dan performa yang stabil.',
                'features' => ['Riset alur & prototipe interaktif', 'Pengembangan lintas platform', 'Pendampingan rilis & pembaruan'],
                'sort_order' => 3,
            ],
            [
                'title' => 'Interactive Event & Light Show',
                'icon' => 'bolt',
                'excerpt' => 'Ubah ponsel penonton jadi bagian dari pertunjukan cahaya.',
                'description' => 'Instalasi cahaya interaktif, sinkronisasi konten panggung, dan pengalaman audiens yang membuat momen terasa hidup — tanpa aplikasi tambahan yang rumit.',
                'features' => ['Konsep & creative direction', 'Kontrol cahaya real-time', 'Integrasi konten panggung'],
                'sort_order' => 4,
            ],
            [
                'title' => 'AI Content & Motion',
                'icon' => 'play',
                'excerpt' => 'Visual dan video yang bikin orang berhenti scroll.',
                'description' => 'Kami gabungkan rasa manusia dengan tool AI untuk mempercepat produksi konten: video pendek, aset kampanye, hingga visual 3D yang konsisten dengan brand.',
                'features' => ['Video pendek & reels', 'Aset visual berbasis AI', 'Motion graphic & 3D'],
                'sort_order' => 5,
            ],
            [
                'title' => 'Digital Growth & Content',
                'icon' => 'megaphone',
                'excerpt' => 'Konten yang terarah, bukan sekadar posting tiap hari.',
                'description' => 'Susun rencana konten, kampanye peluncuran, dan pengukuran sederhana supaya setiap konten punya tujuan yang jelas.',
                'features' => ['Strategi & kalender konten', 'Kampanye peluncuran', 'Laporan performa sederhana'],
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service + ['is_active' => true]);
        }
    }

    private function seedProjects(): void
    {
        if (Project::query()->exists()) {
            return;
        }

        $projects = [
            [
                'title' => 'Nyalakan Senja',
                'category' => 'Event & Panggung',
                'client' => 'Panggung Kota',
                'year' => '2026',
                'description' => 'Festival musik menjelang senja di mana ribuan ponsel penonton berubah menjadi satu kanvas cahaya. Kami merancang koreografi warna, sinkronisasi dengan musik, dan alur partisipasi penonton.',
                'image' => 'images/demo/nyalakan-senja.jpg',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Ruang Resonansi',
                'category' => 'Event & Panggung',
                'client' => 'Studio Awan',
                'year' => '2025',
                'description' => 'Instalasi cahaya interaktif untuk peluncuran produk. Gerakan pengunjung mengubah warna dan intensitas cahaya di ruangan, menciptakan pengalaman yang personal untuk setiap orang.',
                'image' => 'images/demo/ruang-resonansi.jpg',
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'title' => 'Kopi Rangkas',
                'category' => 'Brand & Web',
                'client' => 'Kopi Rangkas',
                'year' => '2025',
                'description' => 'Rebranding dan toko online untuk brand kopi lokal: identitas baru yang hangat, sistem kemasan yang mudah dikenali, dan website yang siap menerima pesanan.',
                'image' => 'images/demo/kopi-rangkas.jpg',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Langkah',
                'category' => 'Aplikasi',
                'client' => 'Langkah Indonesia',
                'year' => '2026',
                'description' => 'Aplikasi mobile kebugaran dengan tantangan mingguan dan komunitas. Fokus kami: alur yang sederhana, grafik progres yang memotivasi, dan pengalaman yang ringan di ponsel.',
                'image' => 'images/demo/langkah.jpg',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'Studio Awan',
                'category' => 'Konten & AI',
                'client' => 'Studio Awan',
                'year' => '2025',
                'description' => 'Kampanye konten visual berbasis AI: deretan video pendek dan aset editoral yang berani, dengan tone warna yang konsisten di seluruh kanal.',
                'image' => 'images/demo/studio-awan.jpg',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'Rumah Cerita',
                'category' => 'Brand & Web',
                'client' => 'Rumah Cerita',
                'year' => '2024',
                'description' => 'Website portofolio untuk studio interior dan ruang kreatif. Katalog proyek yang mudah dijelajahi, halaman layanan, dan alur kontak yang langsung terhubung ke WhatsApp.',
                'image' => 'images/demo/rumah-cerita.jpg',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project + ['is_active' => true]);
        }
    }

    private function seedTestimonials(): void
    {
        if (Testimonial::query()->exists()) {
            return;
        }

        $testimonials = [
            [
                'name' => 'Raka Pratama',
                'role' => 'Founder, Kopi Rangkas',
                'quote' => 'Prosesnya jelas dan menyenangkan. Kami masuk cuma bawa cerita soal kopi, pulang-pulang dapat identitas baru dan website yang bikin pelanggan percaya.',
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'name' => 'Nadia Putri',
                'role' => 'Marketing Lead, Langkah Indonesia',
                'quote' => 'Tim Monza paham banget bedanya tampilan bagus dan produk yang benar-benar enak dipakai. Alur aplikasinya jadi jauh lebih sederhana.',
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'name' => 'Bima Aditya',
                'role' => 'Event Director, Panggung Kota',
                'quote' => 'Momen paling magis waktu seluruh penonton mengangkat ponsel dan lampu di panggung ikut berubah. Penonton kami masih membicarakannya sampai sekarang.',
                'rating' => 5,
                'sort_order' => 3,
            ],
            [
                'name' => 'Sinta Maharani',
                'role' => 'Owner, Rumah Cerita',
                'quote' => 'Komunikasinya santai tapi hasilnya serius. Website-nya cepat, rapi, dan kami bisa perbarui sendiri tanpa perlu paham teknis.',
                'rating' => 5,
                'sort_order' => 4,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial + ['is_active' => true]);
        }
    }

    private function seedSteps(): void
    {
        if (Step::query()->exists()) {
            return;
        }

        $steps = [
            ['title' => 'Ngobrol & Gali Ide', 'description' => 'Kita mulai dari tujuan, masalah, dan hal yang bikin brand kamu berbeda. Santai, bisa via WhatsApp atau video call.', 'sort_order' => 1],
            ['title' => 'Rancang Strategi', 'description' => 'Kami susun peta jalan: konsep, cakupan kerja, alur, dan estimasi waktu. Semua tertulis rapi sebelum mulai eksekusi.', 'sort_order' => 2],
            ['title' => 'Eksekusi & Produksi', 'description' => 'Desain, kode, konten, dan produksi berjalan dalam satu tim. Kamu dapat kabar progres berkala dan ruang revisi yang jelas.', 'sort_order' => 3],
            ['title' => 'Rilis & Evaluasi', 'description' => 'Setelah rilis, kami cek hasilnya bersama dan bantu poles hal kecil supaya semuanya berjalan mulus.', 'sort_order' => 4],
        ];

        foreach ($steps as $step) {
            Step::create($step + ['is_active' => true]);
        }
    }

    private function seedStats(): void
    {
        if (Stat::query()->exists()) {
            return;
        }

        // Angka contoh: ganti dengan data asli Monza Project dari panel admin.
        $stats = [
            ['value' => '48+', 'label' => 'Proyek selesai', 'sort_order' => 1],
            ['value' => '5+', 'label' => 'Tahun pengalaman', 'sort_order' => 2],
            ['value' => '30+', 'label' => 'Brand & tim terbantu', 'sort_order' => 3],
            ['value' => '98%', 'label' => 'Klien puas', 'sort_order' => 4],
        ];

        foreach ($stats as $stat) {
            Stat::create($stat + ['is_active' => true]);
        }
    }

    /**
     * Isi terjemahan bahasa Inggris untuk konten contoh yang sudah ada.
     */
    private function seedEnglishDemo(): void
    {
        $services = [
            'Brand Identity & Strategy' => [
                'title_en' => 'Brand Identity & Strategy',
                'excerpt_en' => 'An identity that not only looks good, but has a clear position.',
                'description_en' => 'We help your brand find its voice, story, and look that stays consistent across every touchpoint — from the logo to content templates.',
                'features_en' => ['Brand research & positioning', 'Logo and visual system', 'Ready-to-use brand guideline'],
            ],
            'Web Design & Development' => [
                'title_en' => 'Web Design & Development',
                'excerpt_en' => 'Fast, responsive websites designed to turn visitors into leads.',
                'description_en' => 'Landing pages, company profiles, up to e-commerce. We design the look and build with Laravel so it is easy to maintain and quick to load.',
                'features_en' => ['Custom UI/UX, not a template', 'Laravel + speed optimisation', 'An admin panel that is easy to use'],
            ],
            'Mobile App Development' => [
                'title_en' => 'Mobile App Development',
                'excerpt_en' => 'Clean Android and iOS apps, from flow research to store launch.',
                'description_en' => 'From the idea in your head to an app people actually use. We focus on simple flows, clean visuals, and stable performance.',
                'features_en' => ['Flow research & interactive prototype', 'Cross-platform development', 'Launch & update support'],
            ],
            'Interactive Event & Light Show' => [
                'title_en' => 'Interactive Event & Light Show',
                'excerpt_en' => 'Turn the audience\'s phones into part of the light show.',
                'description_en' => 'Interactive light installations, stage content sync, and audience experiences that make the moment feel alive — with no complicated extra app.',
                'features_en' => ['Concept & creative direction', 'Real-time light control', 'Stage content integration'],
            ],
            'AI Content & Motion' => [
                'title_en' => 'AI Content & Motion',
                'excerpt_en' => 'Visuals and videos that make people stop scrolling.',
                'description_en' => 'We combine human taste with AI tools to speed up content production: short videos, campaign assets, and 3D visuals that stay consistent with the brand.',
                'features_en' => ['Short videos & reels', 'AI-based visual assets', 'Motion graphics & 3D'],
            ],
            'Digital Growth & Content' => [
                'title_en' => 'Digital Growth & Content',
                'excerpt_en' => 'Content with direction, not just posting every day.',
                'description_en' => 'Plan content, launch campaigns, and simple measurement so every piece of content has a clear goal.',
                'features_en' => ['Content strategy & calendar', 'Launch campaigns', 'Simple performance reports'],
            ],
        ];

        foreach ($services as $title => $translation) {
            Service::query()->where('title', $title)->whereNull('title_en')->update($translation);
        }

        $projects = [
            'Nyalakan Senja' => [
                'category_en' => 'Event & Stage',
                'description_en' => 'A sunset music festival where thousands of audience phones become one canvas of light. We designed the colour choreography, music sync, and audience participation flow.',
            ],
            'Ruang Resonansi' => [
                'category_en' => 'Event & Stage',
                'description_en' => 'An interactive light installation for a product launch. Visitor movement changes the colour and intensity of the light in the room, creating a personal experience for each person.',
            ],
            'Kopi Rangkas' => [
                'category_en' => 'Brand & Web',
                'description_en' => 'Rebranding and an online store for a local coffee brand: a warm new identity, an easy-to-recognise packaging system, and a website ready to take orders.',
            ],
            'Langkah' => [
                'category_en' => 'App',
                'description_en' => 'A mobile fitness app with weekly challenges and a community. Our focus: a simple flow, motivating progress charts, and a light experience on the phone.',
            ],
            'Studio Awan' => [
                'category_en' => 'Content & AI',
                'description_en' => 'An AI-based visual content campaign: a series of bold short videos and editorial assets with a consistent colour tone across channels.',
            ],
            'Rumah Cerita' => [
                'category_en' => 'Brand & Web',
                'description_en' => 'A portfolio website for an interior and creative space studio. An easy-to-browse project catalogue, service pages, and a contact flow that connects straight to WhatsApp.',
            ],
        ];

        foreach ($projects as $title => $translation) {
            Project::query()->where('title', $title)->whereNull('title_en')->update($translation + ['title_en' => $title]);
        }

        $testimonials = [
            'Raka Pratama' => [
                'role_en' => 'Founder, Kopi Rangkas',
                'quote_en' => 'The process was clear and fun. We came in with only a story about coffee, and left with a new identity and a website that makes customers trust us.',
            ],
            'Nadia Putri' => [
                'role_en' => 'Marketing Lead, Langkah Indonesia',
                'quote_en' => 'The Monza team really understands the difference between a good-looking screen and a product that is truly pleasant to use. The app flow is now much simpler.',
            ],
            'Bima Aditya' => [
                'role_en' => 'Event Director, Panggung Kota',
                'quote_en' => 'The most magical moment was when the whole audience raised their phones and the stage lights changed with them. Our audience still talks about it.',
            ],
            'Sinta Maharani' => [
                'role_en' => 'Owner, Rumah Cerita',
                'quote_en' => 'Communication was casual but the result was serious. The website is fast, neat, and we can update it ourselves without needing to be technical.',
            ],
        ];

        foreach ($testimonials as $name => $translation) {
            Testimonial::query()->where('name', $name)->whereNull('quote_en')->update($translation);
        }

        $steps = [
            'Ngobrol & Gali Ide' => [
                'title_en' => 'Chat & Explore Ideas',
                'description_en' => 'We start with your goals, problems, and what makes your brand different. Relaxed, via WhatsApp or a video call.',
            ],
            'Rancang Strategi' => [
                'title_en' => 'Design the Strategy',
                'description_en' => 'We map out the roadmap: concept, scope, flow, and timeline. Everything is written clearly before execution starts.',
            ],
            'Eksekusi & Produksi' => [
                'title_en' => 'Execution & Production',
                'description_en' => 'Design, code, content, and production run in one team. You get regular progress updates and clear room for revisions.',
            ],
            'Rilis & Evaluasi' => [
                'title_en' => 'Launch & Evaluate',
                'description_en' => 'After launch, we review the results together and help polish the small things so everything runs smoothly.',
            ],
        ];

        foreach ($steps as $title => $translation) {
            Step::query()->where('title', $title)->whereNull('title_en')->update($translation);
        }

        $stats = [
            'Proyek selesai' => 'Projects completed',
            'Tahun pengalaman' => 'Years of experience',
            'Brand & tim terbantu' => 'Brands & teams helped',
            'Klien puas' => 'Happy clients',
        ];

        foreach ($stats as $label => $english) {
            Stat::query()->where('label', $label)->whereNull('label_en')->update(['label_en' => $english]);
        }
    }

    /**
     * Contoh foto untuk modal demo layanan (muncul saat kartu layanan diklik).
     */
    private function seedServiceMedia(): void
    {
        $demos = [
            'Brand Identity & Strategy' => ['images/demo/kopi-rangkas.jpg', 'images/demo/rumah-cerita.jpg'],
            'Web Design & Development' => ['images/demo/rumah-cerita.jpg', 'images/demo/kopi-rangkas.jpg'],
            'Mobile App Development' => ['images/demo/langkah.jpg', 'images/demo/studio-awan.jpg'],
            'Interactive Event & Light Show' => ['images/demo/nyalakan-senja.jpg', 'images/demo/ruang-resonansi.jpg'],
            'AI Content & Motion' => ['images/demo/studio-awan.jpg', 'images/demo/nyalakan-senja.jpg'],
            'Digital Growth & Content' => ['images/demo/kopi-rangkas.jpg', 'images/demo/studio-awan.jpg'],
        ];

        foreach ($demos as $title => $images) {
            $service = Service::query()->where('title', $title)->first();
            if (! $service || $service->media()->exists()) {
                continue;
            }

            foreach ($images as $index => $path) {
                \App\Models\ServiceMedia::create([
                    'service_id' => $service->id,
                    'type' => 'image',
                    'path' => $path,
                    'caption' => 'Contoh karya',
                    'caption_en' => 'Sample work',
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }

    /**
     * Menu "Terhubung" bawaan di footer. Admin bisa mengubah atau menambah lewat menu Footer.
     */
    private function seedFooterLinks(): void
    {
        if (FooterLink::query()->exists()) {
            return;
        }

        $links = [
            ['label' => 'WhatsApp', 'label_en' => 'WhatsApp', 'url' => 'https://wa.me/6281234567890', 'icon' => 'whatsapp', 'sort_order' => 1],
            ['label' => 'Instagram', 'label_en' => 'Instagram', 'url' => 'https://www.instagram.com/monzaproject.id', 'icon' => 'instagram', 'sort_order' => 2],
            ['label' => 'TikTok', 'label_en' => 'TikTok', 'url' => 'https://www.tiktok.com/@monzaproject.id', 'icon' => 'tiktok', 'sort_order' => 3],
            ['label' => 'Email', 'label_en' => 'Email', 'url' => 'mailto:hello@monzaproject.id', 'icon' => 'mail', 'sort_order' => 4],
        ];

        foreach ($links as $link) {
            FooterLink::create($link + ['is_active' => true]);
        }
    }
}
