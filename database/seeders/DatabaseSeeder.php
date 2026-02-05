<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('post_tag')->delete();
        Post::query()->delete();
        Category::query()->delete();
        Tag::query()->delete();
        User::query()->where('role', 'author')->delete();

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@portalberita.test'],
            [
                'name' => 'Admin Sebelas',
                'username' => 'admin',
                'password' => 'password',
                'role' => 'admin',
                'author_status' => 'approved',
                'bio' => 'Administrator Sebelas.',
                'is_verified' => true,
            ]
        );

        $author = User::query()->updateOrCreate(
            ['email' => 'penulis@portalberita.test'],
            [
                'name' => 'Penulis Lorem',
                'username' => 'penulislorem',
                'password' => 'password',
                'role' => 'author',
                'author_status' => 'approved',
                'bio' => 'Penulis contoh untuk konten lorem ipsum.',
                'is_verified' => true,
            ]
        );

        $coverPath = 'covers/lorem-news.svg';
        Storage::disk('public')->put($coverPath, <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630" viewBox="0 0 1200 630">
  <defs>
    <linearGradient id="g" x1="0" x2="1" y1="0" y2="1">
      <stop offset="0%" stop-color="#0ea5a1"/>
      <stop offset="100%" stop-color="#155e75"/>
    </linearGradient>
  </defs>
  <rect width="1200" height="630" fill="url(#g)"/>
  <circle cx="1020" cy="120" r="180" fill="rgba(255,255,255,0.13)"/>
  <circle cx="140" cy="540" r="210" fill="rgba(255,255,255,0.09)"/>
  <text x="80" y="280" font-family="Segoe UI, Arial, sans-serif" font-size="68" fill="#ffffff" font-weight="700">Portal Berita</text>
  <text x="80" y="360" font-family="Segoe UI, Arial, sans-serif" font-size="44" fill="#d9fffb">Lorem Ipsum Edition</text>
</svg>
SVG);

        $channels = collect([
            ['name' => 'Indonesia', 'slug' => 'indonesia'],
            ['name' => 'Bisnis', 'slug' => 'bisnis'],
            ['name' => 'Tekno & Sains', 'slug' => 'tekno-sains'],
            ['name' => 'Arsip', 'slug' => 'arsip'],
            ['name' => 'News', 'slug' => 'news'],
            ['name' => 'Media', 'slug' => 'media'],
            ['name' => 'Digital', 'slug' => 'digital'],
            ['name' => 'Hikmah', 'slug' => 'hikmah'],
            ['name' => 'Creator', 'slug' => 'creator'],
            ['name' => 'Store', 'slug' => 'store'],
            ['name' => 'Bot', 'slug' => 'bot'],
            ['name' => 'Tutorial', 'slug' => 'tutorial'],
        ])->mapWithKeys(function (array $channel) {
            $model = Category::query()->updateOrCreate(
                ['slug' => $channel['slug']],
                ['name' => $channel['name'], 'description' => 'Kanal ' . $channel['name'] . ' terbaru.']
            );

            return [$channel['slug'] => $model];
        });

        $topicSeed = [
            'Lorem',
            'Ipsum',
            'Dolor',
            'Sit Amet',
            'Breaking',
            'Update',
            'Analisis',
            'Populer',
            'Headline',
            'Terkini',
            'Fitur',
            'Opini',
        ];
        $topics = collect($topicSeed)->mapWithKeys(function (string $name) {
            $topic = Tag::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
            return [$topic->slug => $topic];
        });

        $postCountByChannel = [
            'arsip' => 12,
            'bisnis' => 12,
            'tekno-sains' => 12,
        ];

        foreach ($channels as $channelSlug => $channel) {
            $postCount = $postCountByChannel[$channelSlug] ?? 6;

            for ($i = 1; $i <= $postCount; $i++) {
                $title = "Lorem Ipsum {$channel->name} {$i}";
                $slug = Str::slug("{$channel->slug}-update-{$i}-sebelas");

                $post = Post::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'author_id' => $author->id,
                        'category_id' => $channel->id,
                        'title' => $title,
                        'excerpt' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Edisi {$i} kanal {$channel->name}.",
                        'content' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p><p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p><p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>',
                        'cover_image' => $coverPath,
                        'og_image' => $coverPath,
                        'image_caption' => "Ilustrasi lorem ipsum untuk kanal {$channel->name}",
                        'image_source' => 'Sebelas Studio',
                        'image_source_url' => 'https://example.com/source',
                        'status' => 'published',
                        'published_at' => now()->subHours(($i * 2) + random_int(1, 6)),
                        'seo_title' => "{$title} | Sebelas",
                        'seo_description' => "Lorem ipsum berita {$channel->name} terbaru di Sebelas.",
                        'views_count' => random_int(300, 12000),
                        'unique_views_count' => random_int(180, 9000),
                    ]
                );

                $topicA = $topics->get(Str::slug($channelSlug));
                $topicB = $topics->random();
                $post->tags()->sync(array_values(array_filter(array_unique([
                    $topicA?->id,
                    $topicB->id,
                ]))));
            }
        }

        SiteSetting::updateMany([
            'adsense_publisher_id' => '',
            'adsense_script' => '',
            'banner_top_html' => '',
            'banner_inline_html' => '',
            'banner_footer_html' => '',
        ]);
    }
}
