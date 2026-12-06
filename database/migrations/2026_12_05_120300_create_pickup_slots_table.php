<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_slots', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('start_time', 5);
            $table->string('end_time', 5);
            $table->unsignedInteger('capacity')->default(30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('pickup_slot_id')->nullable()->index()->after('pickup_time');
        });

        $now = now();
        $slots = [
            ['11:30', '12:00', 30],
            ['12:00', '12:30', 30],
            ['12:30', '13:00', 30],
            ['13:00', '13:30', 30],
            ['16:00', '16:30', 30],
        ];

        foreach ($slots as [$start, $end, $capacity]) {
            DB::table('pickup_slots')->insert([
                'label' => $start . ' – ' . $end,
                'start_time' => $start,
                'end_time' => $end,
                'capacity' => $capacity,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('pickup_slot_id');
        });

        Schema::dropIfExists('pickup_slots');
    }
};
