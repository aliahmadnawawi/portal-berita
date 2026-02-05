<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\Tag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        View::composer('*', function ($view): void {
            $view->with('globalChannels', Category::query()->orderBy('name')->get(['name', 'slug']));
            $view->with('siteSettings', SiteSetting::allAsMap());

            $user = auth()->user();
            if ($user && in_array($user->role, [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR], true)) {
                $headerNotifications = Post::query()
                    ->where('author_id', $user->id)
                    ->whereIn('status', [Post::STATUS_PENDING_REVIEW, Post::STATUS_PUBLISHED, Post::STATUS_REJECTED])
                    ->with('author:id,username')
                    ->latest('updated_at')
                    ->take(5)
                    ->get()
                    ->map(function (Post $post) {
                        $label = match ($post->status) {
                            Post::STATUS_PUBLISHED => 'Dipublikasikan',
                            Post::STATUS_REJECTED => 'Ditolak',
                            default => 'Menunggu review',
                        };

                        return (object) [
                            'text' => $label . ': ' . Str::limit($post->title, 56),
                            'url' => $post->status === Post::STATUS_PUBLISHED
                                ? route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug])
                                : route('writer.posts.index'),
                            'time' => $post->updated_at?->diffForHumans(),
                        ];
                    });
            } else {
                $headerNotifications = Post::query()
                    ->publicVisible()
                    ->with('author:id,username')
                    ->latest('published_at')
                    ->take(5)
                    ->get()
                    ->map(fn (Post $post) => (object) [
                        'text' => Str::limit($post->title, 62),
                        'url' => route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]),
                        'time' => optional($post->published_at)->diffForHumans(),
                    ]);
            }

            $view->with('headerNotifications', $headerNotifications);

            $stripTopics = collect();
            if (Route::currentRouteName() === 'channels.show') {
                $channelSlug = request()->route('slug');
                $channel = Category::query()->where('slug', $channelSlug)->first();

                if ($channel) {
                    $stripTopics = Tag::query()
                        ->whereHas('posts', fn ($query) => $query->publicVisible()->where('category_id', $channel->id))
                        ->orderBy('name')
                        ->take(12)
                        ->get(['name', 'slug']);
                }
            }
            $view->with('stripTopics', $stripTopics);
        });
    }
}
