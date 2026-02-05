<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('post_views', function (Blueprint $table) {
            $table->string('visitor_hash', 64)->nullable()->after('post_id');
            $table->date('viewed_date')->nullable()->after('viewed_at');

            $table->index(['viewed_date', 'visitor_hash']);
            $table->unique(['post_id', 'visitor_hash', 'viewed_date'], 'post_views_post_visitor_date_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_views', function (Blueprint $table) {
            $table->dropUnique('post_views_post_visitor_date_unique');
            $table->dropIndex(['viewed_date', 'visitor_hash']);
            $table->dropColumn(['visitor_hash', 'viewed_date']);
        });
    }
};
