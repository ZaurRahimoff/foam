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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('address');
            $table->string('metro');
            $table->string('work_hours');
            $table->string('phone');
            $table->string('email');
            $table->json('images');
            $table->string('yandex_map_url');
            $table->string('google_map_url');
            $table->string('2_gis_url');
            $table->string('telegram');
            $table->string('whatsapp');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
