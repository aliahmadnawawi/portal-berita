<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Laravel\Scout\Searchable;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory, Searchable, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING_REVIEW = 'pending_review';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_ARCHIVED = 'archived';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PENDING_REVIEW,
        self::STATUS_SCHEDULED,
        self::STATUS_PUBLISHED,
        self::STATUS_REJECTED,
        self::STATUS_ARCHIVED,
    ];

    protected $fillable = [
        'author_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'cover_image',
        'image_caption',
        'image_source',
        'image_source_url',
        'og_image',
        'seo_title',
        'seo_description',
        'status',
        'published_at',
        'views_count',
        'unique_views_count',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(PostView::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where('published_at', '<=', Carbon::now());
    }

    public function scopePublicVisible(Builder $query): Builder
    {
        return $query->published()
            ->whereHas('author', function (Builder $authorQuery): void {
                $authorQuery
                    ->where(function (Builder $roleQuery): void {
                        $roleQuery
                            ->whereIn('role', [
                                User::ROLE_SUPER_ADMIN,
                                User::ROLE_ADMIN,
                                User::ROLE_MANAGING_EDITOR,
                                User::ROLE_EDITOR,
                            ])
                            ->orWhere(fn (Builder $q) => $q
                                ->whereIn('role', [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR])
                                ->where('author_status', 'approved'));
                    })
                    ->whereNotIn('username', [
                        'login',
                        'logout',
                        'penulis',
                        'channel',
                        'tag',
                        'topic',
                        'breakingnews',
                        'trending',
                    ]);
            });
    }

    public function coverImageUrl(): ?string
    {
        if (!$this->cover_image) {
            return null;
        }

        return route('media.file', ['path' => $this->cover_image]);
    }

    public function ogImageUrl(): ?string
    {
        if (!$this->og_image) {
            return null;
        }

        return route('media.file', ['path' => $this->og_image]);
    }

    public function searchableAs(): string
    {
        return config('scout.prefix', '') . 'posts';
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => (string) $this->id,
            'title' => (string) $this->title,
            'slug' => (string) $this->slug,
            'excerpt' => (string) $this->excerpt,
            'content' => strip_tags((string) $this->content),
            'category_id' => (int) $this->category_id,
            'category_name' => (string) optional($this->category)->name,
            'author_id' => (int) $this->author_id,
            'author_name' => (string) optional($this->author)->name,
            'author_username' => (string) optional($this->author)->username,
            'published_at' => optional($this->published_at)?->toAtomString(),
            'status' => (string) $this->status,
        ];
    }

    public function shouldBeSearchable(): bool
    {
        $author = $this->author;
        if (!$author) {
            return false;
        }

        $authorVisible = in_array($author->role, [
            User::ROLE_SUPER_ADMIN,
            User::ROLE_ADMIN,
            User::ROLE_MANAGING_EDITOR,
            User::ROLE_EDITOR,
        ], true) || (
            in_array($author->role, [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR], true)
            && $author->author_status === 'approved'
        );

        return $this->status === self::STATUS_PUBLISHED
            && optional($this->published_at)->lessThanOrEqualTo(now())
            && $authorVisible;
    }
}
