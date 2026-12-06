<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('canteens', function (Blueprint $table) {
            $table->string('owner_username')->nullable()->unique()->after('slug');
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->softDeletes();
        });

        foreach (DB::table('canteens')->orderBy('id')->get() as $canteen) {
            $password = (string) $canteen->owner_password;

            DB::table('canteens')->where('id', $canteen->id)->update([
                'owner_username' => $canteen->slug,
                'owner_password' => str_starts_with($password, '$2y$') ? $password : Hash::make($password),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('canteens', function (Blueprint $table) {
            $table->dropUnique(['owner_username']);
            $table->dropColumn('owner_username');
        });
    }
};
