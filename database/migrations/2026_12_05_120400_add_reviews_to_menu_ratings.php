<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_ratings', function (Blueprint $table) {
            $table->string('reviewer_name')->nullable()->after('rating');
            $table->text('comment')->nullable()->after('reviewer_name');
            $table->string('photo_path')->nullable()->after('comment');
            $table->string('review_status')->default('pending')->after('photo_path');
            $table->text('owner_reply')->nullable()->after('review_status');
            $table->timestamp('replied_at')->nullable()->after('owner_reply');

            $table->index(['menu_id', 'review_status']);
        });

        DB::table('menu_ratings')->update(['review_status' => 'approved']);
    }

    public function down(): void
    {
        Schema::table('menu_ratings', function (Blueprint $table) {
            $table->dropIndex(['menu_id', 'review_status']);
            $table->dropColumn([
                'reviewer_name',
                'comment',
                'photo_path',
                'review_status',
                'owner_reply',
                'replied_at',
            ]);
        });
    }
};
