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

        DB::statement('ALTER TABLE users RENAME TO users_old');

        DB::statement("CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            name VARCHAR NOT NULL,
            username VARCHAR NOT NULL UNIQUE,
            email VARCHAR NOT NULL UNIQUE,
            email_verified_at DATETIME NULL,
            password VARCHAR NOT NULL,
            role VARCHAR NOT NULL DEFAULT 'author' CHECK (role IN ('super_admin','admin','managing_editor','editor','author','contributor','moderator')),
            author_status VARCHAR NOT NULL DEFAULT 'pending' CHECK (author_status IN ('pending','approved','rejected')),
            bio TEXT NULL,
            remember_token VARCHAR NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            profile_photo VARCHAR NULL,
            is_verified TINYINT(1) NOT NULL DEFAULT '0',
            banner_photo VARCHAR NULL
        )");

        DB::statement("INSERT INTO users (id,name,username,email,email_verified_at,password,role,author_status,bio,remember_token,created_at,updated_at,profile_photo,is_verified,banner_photo)
            SELECT id,name,username,email,email_verified_at,password,
            CASE
                WHEN role='admin' THEN 'admin'
                WHEN role='editor' THEN 'editor'
                WHEN role='author' THEN 'author'
                ELSE 'author'
            END,
            author_status,bio,remember_token,created_at,updated_at,profile_photo,is_verified,banner_photo
            FROM users_old");

        DB::statement('DROP TABLE users_old');

        DB::statement('PRAGMA foreign_keys=ON');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        DB::statement('PRAGMA foreign_keys=OFF');

        DB::statement('ALTER TABLE users RENAME TO users_new_roles');

        DB::statement("CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            name VARCHAR NOT NULL,
            username VARCHAR NOT NULL UNIQUE,
            email VARCHAR NOT NULL UNIQUE,
            email_verified_at DATETIME NULL,
            password VARCHAR NOT NULL,
            role VARCHAR NOT NULL DEFAULT 'author' CHECK (role IN ('admin','author')),
            author_status VARCHAR NOT NULL DEFAULT 'pending' CHECK (author_status IN ('pending','approved','rejected')),
            bio TEXT NULL,
            remember_token VARCHAR NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            profile_photo VARCHAR NULL,
            is_verified TINYINT(1) NOT NULL DEFAULT '0',
            banner_photo VARCHAR NULL
        )");

        DB::statement("INSERT INTO users (id,name,username,email,email_verified_at,password,role,author_status,bio,remember_token,created_at,updated_at,profile_photo,is_verified,banner_photo)
            SELECT id,name,username,email,email_verified_at,password,
            CASE WHEN role='admin' THEN 'admin' ELSE 'author' END,
            author_status,bio,remember_token,created_at,updated_at,profile_photo,is_verified,banner_photo
            FROM users_new_roles");

        DB::statement('DROP TABLE users_new_roles');

        DB::statement('PRAGMA foreign_keys=ON');
    }
};
