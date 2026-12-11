<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('company', 180)->nullable();
            $table->string('email', 190);
            $table->string('phone', 40)->nullable();
            $table->string('product_interest', 150)->nullable();
            $table->text('application')->nullable();
            $table->string('status', 40)->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};
