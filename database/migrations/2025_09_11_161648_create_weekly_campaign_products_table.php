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
        Schema::create('weekly_campaign_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('weekly_campaign_id');
            $table->unsignedBigInteger('product_id');
            $table->timestamps();

            $table->foreign('weekly_campaign_id')->references('id')->on('weekly_campaigns');
            $table->foreign('product_id')->references('id')->on('products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weekly_campaign_products');
    }
};
