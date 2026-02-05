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

        $fk = DB::select("PRAGMA foreign_key_list('post_views')");
        $fkTable = $fk[0]->table ?? null;
        if ($fkTable !== 'posts_old') {
            return;
        }

        DB::statement('PRAGMA foreign_keys=OFF');

        DB::statement('ALTER TABLE post_views RENAME TO post_views_old');

        DB::statement("CREATE TABLE post_views (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            post_id INTEGER NOT NULL,
            visitor_hash VARCHAR(64) NULL,
            viewed_at DATETIME NOT NULL,
            viewed_date DATE NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            FOREIGN KEY(post_id) REFERENCES posts(id) ON DELETE CASCADE
        )");

        DB::statement("INSERT INTO post_views (id, post_id, visitor_hash, viewed_at, viewed_date, created_at, updated_at)
            SELECT id, post_id, visitor_hash, viewed_at, viewed_date, created_at, updated_at
            FROM post_views_old");

        DB::statement('CREATE INDEX IF NOT EXISTS post_views_viewed_at_index ON post_views (viewed_at)');
        DB::statement('CREATE INDEX IF NOT EXISTS post_views_viewed_date_visitor_hash_index ON post_views (viewed_date, visitor_hash)');
        DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS post_views_post_visitor_date_unique ON post_views (post_id, visitor_hash, viewed_date)');

        DB::statement('DROP TABLE post_views_old');

        DB::statement('PRAGMA foreign_keys=ON');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }
    }
};
