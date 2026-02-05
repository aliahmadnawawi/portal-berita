<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Support\ContentCache;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:seed-channels', function () {
    $author = User::query()
        ->where('email', 'penulis@portalberita.test')
        ->first()
        ?? User::query()->where('role', User::ROLE_AUTHOR)->first()
        ?? User::query()->where('role', User::ROLE_ADMIN)->first();

    if (!$author) {
        $this->error('Tidak ada user author/admin yang bisa dipakai untuk membuat konten.');
        return self::FAILURE;
    }

    $targets = [
        ['name' => 'Arsip', 'slug' => 'arsip', 'count' => 12],
        ['name' => 'Bisnis', 'slug' => 'bisnis', 'count' => 12],
        ['name' => 'Tekno & Sains', 'slug' => 'tekno-sains', 'count' => 12],
    ];

    $inserted = 0;
    $updated = 0;
    $tagSeed = [
        'Update',
        'Populer',
        'Analisis',
        'Terkini',
        'Headline',
        'Digital',
        'Bisnis',
        'Sains',
        'Teknologi',
        'Arsip',
    ];
    $tags = collect($tagSeed)->mapWithKeys(function (string $name) {
        $tag = Tag::query()->updateOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        );
        return [$tag->slug => $tag];
    });

    foreach ($targets as $target) {
        $channel = Category::query()->updateOrCreate(
            ['slug' => $target['slug']],
            [
                'name' => $target['name'],
                'description' => 'Kanal ' . $target['name'] . ' terbaru.',
            ]
        );

        for ($i = 1; $i <= $target['count']; $i++) {
            $title = "Lorem Ipsum {$channel->name} {$i}";
            $slug = Str::slug("{$channel->slug}-update-{$i}-sebelas");

            $post = Post::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'author_id' => $author->id,
                    'category_id' => $channel->id,
                    'title' => $title,
                    'excerpt' => "Konten {$channel->name} {$i}.",
                    'content' => '<p>Konten contoh untuk kanal ' . e($channel->name) . '.</p>',
                    'status' => Post::STATUS_PUBLISHED,
                    'published_at' => now()->subHours($i),
                    'seo_title' => "{$title} | Sebelas",
                    'seo_description' => "Konten {$channel->name} terbaru di Sebelas.",
                    'views_count' => random_int(120, 9000),
                    'unique_views_count' => random_int(80, 6000),
                ]
            );

            $channelTag = $tags->get(Str::slug($channel->name));
            $randomTag = $tags->random();
            $tagIds = array_values(array_filter(array_unique([
                $channelTag?->id,
                $randomTag?->id,
            ])));
            if (!empty($tagIds)) {
                $post->tags()->syncWithoutDetaching($tagIds);
            }

            if ($post->wasRecentlyCreated) {
                $inserted++;
            } else {
                $updated++;
            }
        }
    }

    $this->info("Selesai. Inserted: {$inserted}, Updated: {$updated}");
    return self::SUCCESS;
})->purpose('Tambah/update channel Arsip, Bisnis, Tekno & Sains beserta kontennya');

Artisan::command('app:fix-post-slugs', function () {
    $posts = Post::query()->orderBy('id')->get(['id', 'title', 'slug']);
    if ($posts->isEmpty()) {
        $this->warn('Tidak ada post untuk diperbaiki.');
        return self::SUCCESS;
    }

    $used = [];
    $updated = 0;

    foreach ($posts as $post) {
        $base = Str::slug((string) $post->title);
        if ($base === '') {
            $base = 'post-' . $post->id;
        }

        $candidate = $base;
        $counter = 2;
        while (in_array($candidate, $used, true)) {
            $candidate = $base . '-' . $counter++;
        }

        $used[] = $candidate;

        if ($post->slug !== $candidate) {
            $post->slug = $candidate;
            $post->save();
            $updated++;
        }
    }

    $this->info("Selesai. {$updated} slug diperbarui sesuai judul.");
    return self::SUCCESS;
})->purpose('Samakan slug URL post dengan judul post (unik)');

Artisan::command('posts:publish-scheduled', function () {
    $count = Post::query()
        ->where('status', Post::STATUS_SCHEDULED)
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->update([
            'status' => Post::STATUS_PUBLISHED,
            'updated_at' => now(),
        ]);

    if ($count > 0) {
        ContentCache::bust();
    }

    $this->info("Published scheduled posts: {$count}");
    return self::SUCCESS;
})->purpose('Publish scheduled posts whose publish time has passed');

Schedule::command('posts:publish-scheduled')->everyMinute();
