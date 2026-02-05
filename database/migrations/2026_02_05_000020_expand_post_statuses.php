<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        DB::statement('PRAGMA foreign_keys=OFF');

        $hasPosts = (bool) DB::selectOne("SELECT name FROM sqlite_master WHERE type='table' AND name='posts'");
        $hasPostsOld = (bool) DB::selectOne("SELECT name FROM sqlite_master WHERE type='table' AND name='posts_old'");

        // Recover from an interrupted previous run (posts already rebuilt, posts_old still present).
        if ($hasPosts && $hasPostsOld) {
            DB::statement('CREATE INDEX IF NOT EXISTS posts_status_published_at_index ON posts (status, published_at)');
            DB::statement('CREATE INDEX IF NOT EXISTS posts_deleted_at_index ON posts (deleted_at)');
            DB::statement('DROP TABLE posts_old');
            DB::statement('PRAGMA foreign_keys=ON');
            return;
        }

        DB::statement('ALTER TABLE posts RENAME TO posts_old');

        DB::statement("CREATE TABLE posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            author_id INTEGER NOT NULL,
            category_id INTEGER NOT NULL,
            title VARCHAR NOT NULL,
            slug VARCHAR NOT NULL UNIQUE,
            excerpt VARCHAR NOT NULL,
            content TEXT NOT NULL,
            cover_image VARCHAR NULL,
            seo_title VARCHAR NULL,
            seo_description VARCHAR NULL,
            status VARCHAR NOT NULL DEFAULT 'draft' CHECK (status IN ('draft','pending_review','scheduled','published','rejected','archived')),
            published_at DATETIME NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            views_count INTEGER NOT NULL DEFAULT '0',
            og_image VARCHAR NULL,
            unique_views_count INTEGER NOT NULL DEFAULT '0',
            image_caption VARCHAR NULL,
            image_source VARCHAR NULL,
            image_source_url VARCHAR NULL,
            deleted_at DATETIME NULL,
            FOREIGN KEY(author_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE
        )");

        DB::statement("INSERT INTO posts (id,author_id,category_id,title,slug,excerpt,content,cover_image,seo_title,seo_description,status,published_at,created_at,updated_at,views_count,og_image,unique_views_count,image_caption,image_source,image_source_url,deleted_at)
            SELECT id,author_id,category_id,title,slug,excerpt,content,cover_image,seo_title,seo_description,
            CASE
                WHEN status='draft' THEN 'draft'
                WHEN status='pending_review' THEN 'pending_review'
                WHEN status='published' THEN 'published'
                WHEN status='rejected' THEN 'rejected'
                WHEN status='scheduled' THEN 'scheduled'
                WHEN status='archived' THEN 'archived'
                ELSE 'draft'
            END,
            published_at,created_at,updated_at,views_count,og_image,unique_views_count,image_caption,image_source,image_source_url,deleted_at
            FROM posts_old");

        DB::statement('CREATE INDEX IF NOT EXISTS posts_status_published_at_index ON posts (status, published_at)');
        DB::statement('CREATE INDEX IF NOT EXISTS posts_deleted_at_index ON posts (deleted_at)');

        DB::statement('DROP TABLE posts_old');

        DB::statement('PRAGMA foreign_keys=ON');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        DB::statement('PRAGMA foreign_keys=OFF');

        DB::statement('ALTER TABLE posts RENAME TO posts_new_status');

        DB::statement("CREATE TABLE posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            author_id INTEGER NOT NULL,
            category_id INTEGER NOT NULL,
            title VARCHAR NOT NULL,
            slug VARCHAR NOT NULL UNIQUE,
            excerpt VARCHAR NOT NULL,
            content TEXT NOT NULL,
            cover_image VARCHAR NULL,
            seo_title VARCHAR NULL,
            seo_description VARCHAR NULL,
            status VARCHAR NOT NULL DEFAULT 'draft' CHECK (status IN ('draft','pending_review','published','rejected')),
            published_at DATETIME NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            views_count INTEGER NOT NULL DEFAULT '0',
            og_image VARCHAR NULL,
            unique_views_count INTEGER NOT NULL DEFAULT '0',
            image_caption VARCHAR NULL,
            image_source VARCHAR NULL,
            image_source_url VARCHAR NULL,
            deleted_at DATETIME NULL,
            FOREIGN KEY(author_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE
        )");

        DB::statement("INSERT INTO posts (id,author_id,category_id,title,slug,excerpt,content,cover_image,seo_title,seo_description,status,published_at,created_at,updated_at,views_count,og_image,unique_views_count,image_caption,image_source,image_source_url,deleted_at)
            SELECT id,author_id,category_id,title,slug,excerpt,content,cover_image,seo_title,seo_description,
            CASE
                WHEN status='published' THEN 'published'
                WHEN status='rejected' THEN 'rejected'
                WHEN status='pending_review' THEN 'pending_review'
                ELSE 'draft'
            END,
            published_at,created_at,updated_at,views_count,og_image,unique_views_count,image_caption,image_source,image_source_url,deleted_at
            FROM posts_new_status");

        DB::statement('CREATE INDEX IF NOT EXISTS posts_status_published_at_index ON posts (status, published_at)');
        DB::statement('CREATE INDEX IF NOT EXISTS posts_deleted_at_index ON posts (deleted_at)');

        DB::statement('DROP TABLE posts_new_status');

        DB::statement('PRAGMA foreign_keys=ON');
    }
};
