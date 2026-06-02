<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            UserSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Teknologi',     'slug' => 'teknologi',     'icon' => '💻', 'color' => 'blue',   'sort_order' => 1],
            ['name' => 'Bisnis',        'slug' => 'bisnis',        'icon' => '📊', 'color' => 'yellow', 'sort_order' => 2],
            ['name' => 'Olahraga',      'slug' => 'olahraga',      'icon' => '⚽', 'color' => 'red',    'sort_order' => 3],
            ['name' => 'Hiburan',       'slug' => 'hiburan',       'icon' => '🎬', 'color' => 'purple', 'sort_order' => 4],
            ['name' => 'Sains',         'slug' => 'sains',         'icon' => '🔬', 'color' => 'green',  'sort_order' => 5],
            ['name' => 'Internasional', 'slug' => 'internasional', 'icon' => '🌏', 'color' => 'blue',   'sort_order' => 6],
            ['name' => 'Politik',       'slug' => 'politik',       'icon' => '🏛️', 'color' => 'yellow', 'sort_order' => 7],
            ['name' => 'Gaya Hidup',    'slug' => 'gaya-hidup',    'icon' => '✨', 'color' => 'purple', 'sort_order' => 8],
            ['name' => 'Kesehatan',     'slug' => 'kesehatan',     'icon' => '🏥', 'color' => 'green',  'sort_order' => 9],
            ['name' => 'Pendidikan',    'slug' => 'pendidikan',    'icon' => '📚', 'color' => 'blue',   'sort_order' => 10],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], array_merge($cat, ['is_active' => true]));
        }
    }
}

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::firstOrCreate(
            ['email' => 'superadmin@beritaai.id'],
            [
                'id'                => Str::uuid(),
                'name'              => 'Super Admin BeritaAI',
                'password'          => Hash::make('password'),
                'role'              => 'super_admin',
                'email_verified_at' => now(),
            ]
        );

        // Admin
        User::firstOrCreate(
            ['email' => 'admin@beritaai.id'],
            [
                'id'                => Str::uuid(),
                'name'              => 'Admin Moderator',
                'password'          => Hash::make('password'),
                'role'              => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Demo Journalist
        User::firstOrCreate(
            ['email' => 'jurnalis@beritaai.id'],
            [
                'id'                => Str::uuid(),
                'name'              => 'Rina Kusuma (Jurnalis)',
                'password'          => Hash::make('password'),
                'role'              => 'journalist',
                'bio'               => 'Jurnalis senior spesialisasi teknologi dan ekonomi digital.',
                'email_verified_at' => now(),
            ]
        );
    }
}

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');
        $journalist = User::where('role', 'journalist')->first();

        $sampleArticles = [
            [
                'title'       => 'OpenAI Rilis GPT-5: Model AI Paling Canggih yang Mampu Menulis Kode seperti Senior Engineer',
                'excerpt'     => 'OpenAI secara resmi mengumumkan GPT-5, model bahasa besar terbaru mereka yang mengklaim kemampuan penalaran kode setara dengan senior software engineer.',
                'content'     => '<p>OpenAI kembali mengejutkan dunia teknologi dengan meluncurkan GPT-5, model kecerdasan buatan terbaru yang diklaim sebagai yang paling canggih hingga saat ini. Model ini tidak hanya mampu menghasilkan teks berkualitas tinggi, tetapi juga menunjukkan kemampuan penalaran dan pemrograman yang setara dengan seorang senior software engineer berpengalaman.</p><h2>Kemampuan Baru yang Mengesankan</h2><p>Dalam serangkaian benchmark yang dilakukan oleh OpenAI, GPT-5 berhasil mengungguli semua model sebelumnya dalam berbagai tugas, termasuk pemecahan masalah matematika tingkat lanjut, penulisan dan debugging kode, serta analisis dokumen kompleks.</p><p>Salah satu fitur paling menonjol adalah kemampuan GPT-5 untuk memahami konteks yang sangat panjang hingga 2 juta token, memungkinkan model ini untuk menganalisis keseluruhan basis kode besar sekaligus.</p><blockquote>GPT-5 bukan hanya evolusi dari pendahulunya — ini adalah lompatan kualitatif yang akan mengubah cara kita berinteraksi dengan AI. — Sam Altman, CEO OpenAI</blockquote>',
                'category'    => 'teknologi',
                'is_ai'       => true,
                'is_breaking' => true,
                'is_featured' => true,
                'views_count' => 12400,
                'tags'        => ['OpenAI', 'GPT-5', 'AI', 'Pemrograman', 'Teknologi'],
            ],
            [
                'title'       => 'Rupiah Menguat ke Level Rp 15.200/USD di Tengah Optimisme Pasar Global',
                'excerpt'     => 'Nilai tukar rupiah terhadap dolar AS menguat signifikan ke level Rp 15.200 didorong oleh sentimen positif pasar global.',
                'content'     => '<p>Nilai tukar rupiah terhadap dolar Amerika Serikat (USD) mencatat penguatan signifikan pada perdagangan hari ini, mencapai level Rp 15.200 per USD. Penguatan ini merupakan yang terkuat dalam tiga bulan terakhir.</p><h2>Faktor Pendorong Penguatan</h2><p>Beberapa faktor utama mendorong penguatan rupiah, termasuk meredanya kekhawatiran inflasi global, pernyataan dovish dari Federal Reserve AS mengenai kemungkinan penurunan suku bunga, serta membaiknya data ekonomi domestik Indonesia.</p>',
                'category'    => 'bisnis',
                'is_ai'       => true,
                'views_count' => 5700,
                'tags'        => ['Rupiah', 'Ekonomi', 'Dolar', 'Pasar', 'Keuangan'],
            ],
            [
                'title'       => 'NASA Konfirmasi Bukti Air Cair di Bawah Permukaan Europa, Bulan Terbesar Jupiter',
                'excerpt'     => 'Misi Clipper NASA berhasil mendeteksi sinyal yang mengkonfirmasi keberadaan lautan air cair di bawah lapisan es Europa.',
                'content'     => '<p>Dalam pengumuman yang menggemparkan komunitas ilmiah internasional, NASA mengkonfirmasi bahwa misi Europa Clipper telah menemukan bukti definitif keberadaan lautan air cair di bawah lapisan es permukaan Europa, bulan terbesar Jupiter.</p><p>Penemuan ini dianggap sebagai salah satu temuan paling signifikan dalam sejarah eksplorasi luar angkasa karena membuka kemungkinan nyata adanya kehidupan di luar Bumi.</p>',
                'category'    => 'sains',
                'is_ai'       => false,
                'author'      => $journalist,
                'is_featured' => true,
                'views_count' => 18000,
                'tags'        => ['NASA', 'Europa', 'Jupiter', 'Luar Angkasa', 'Sains'],
            ],
        ];

        foreach ($sampleArticles as $data) {
            $categorySlug = $data['category'];
            $category = $categories->get($categorySlug);
            if (! $category) continue;

            $tags = $data['tags'] ?? [];
            unset($data['category'], $data['tags'], $data['author']);

            $article = Article::create(array_merge($data, [
                'category_id'  => $category->id,
                'author_id'    => $data['is_ai'] ? null : ($journalist?->id),
                'status'       => 'published',
                'published_at' => now()->subHours(rand(1, 48)),
                'ai_model'     => $data['is_ai'] ? 'gpt-4o' : null,
            ]));

            // Attach tags
            foreach ($tags as $tagName) {
                $tag = Tag::firstOrCreate(
                    ['slug' => Str::slug($tagName)],
                    ['name' => $tagName, 'usage_count' => 0]
                );
                $tag->increment('usage_count');
                $article->tags()->syncWithoutDetaching([$tag->id]);
            }
        }

        $this->command->info('✅ ' . count($sampleArticles) . ' sample articles seeded successfully.');
    }
}
