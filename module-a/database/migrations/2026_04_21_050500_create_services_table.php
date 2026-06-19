<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('advert_id');
            $table->enum('type', ['vip', 'top']);
            $table->timestamp('expires_at');
            $table->timestamps();

            $table->foreign('advert_id', 'fk_services_advert')
                ->references('id')
                ->on('adverts')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
