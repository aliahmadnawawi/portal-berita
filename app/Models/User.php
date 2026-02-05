<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_MANAGING_EDITOR = 'managing_editor';
    public const ROLE_EDITOR = 'editor';
    public const ROLE_AUTHOR = 'author';
    public const ROLE_CONTRIBUTOR = 'contributor';
    public const ROLE_PREMIUM_AUTHOR = 'premium_author';
    public const ROLE_MODERATOR = 'moderator';

    public const ROLES = [
        self::ROLE_SUPER_ADMIN,
        self::ROLE_ADMIN,
        self::ROLE_MANAGING_EDITOR,
        self::ROLE_EDITOR,
        self::ROLE_AUTHOR,
        self::ROLE_CONTRIBUTOR,
        self::ROLE_PREMIUM_AUTHOR,
        self::ROLE_MODERATOR,
    ];

    public const WRITER_ROLES = [
        self::ROLE_SUPER_ADMIN,
        self::ROLE_ADMIN,
        self::ROLE_MANAGING_EDITOR,
        self::ROLE_EDITOR,
        self::ROLE_AUTHOR,
        self::ROLE_CONTRIBUTOR,
        self::ROLE_PREMIUM_AUTHOR,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'author_status',
        'bio',
        'profile_photo',
        'banner_photo',
        'is_verified',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN], true);
    }

    public function isManagingEditor(): bool
    {
        return $this->role === self::ROLE_MANAGING_EDITOR;
    }

    public function isEditor(): bool
    {
        return in_array($this->role, [self::ROLE_MANAGING_EDITOR, self::ROLE_EDITOR], true);
    }

    public function isAdminOrEditor(): bool
    {
        return $this->isAdmin() || $this->isEditor();
    }

    public function canAccessAdminPanel(): bool
    {
        return $this->isAdminOrEditor() || $this->role === self::ROLE_MODERATOR;
    }

    public function canWritePosts(): bool
    {
        return in_array($this->role, self::WRITER_ROLES, true);
    }

    public function isApprovedAuthor(): bool
    {
        return in_array($this->role, [self::ROLE_AUTHOR, self::ROLE_CONTRIBUTOR, self::ROLE_PREMIUM_AUTHOR], true)
            && $this->author_status === 'approved';
    }

    public function mediaUploadLimitKb(): int
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN,
            self::ROLE_ADMIN,
            self::ROLE_MANAGING_EDITOR,
            self::ROLE_EDITOR => 51200,
            self::ROLE_PREMIUM_AUTHOR => 25600,
            self::ROLE_CONTRIBUTOR => 10240,
            self::ROLE_AUTHOR => 12288,
            default => 8192,
        };
    }

    public function profilePhotoUrl(): ?string
    {
        if (!$this->profile_photo) {
            return null;
        }

        return route('media.file', ['path' => $this->profile_photo]);
    }

    public function bannerPhotoUrl(): ?string
    {
        if (!$this->banner_photo) {
            return null;
        }

        return route('media.file', ['path' => $this->banner_photo]);
    }
}
