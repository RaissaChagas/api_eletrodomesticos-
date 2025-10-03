<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estoque', function (Blueprint $table) {
            $table->id();
            $table->string('nomeprod');
            $table->string('marcaprod');
            $table->text('descprod');
            $table->integer('qtdprod');
            $table->dateTime('dtentradaprod');
            $table->dateTime('dtsaidaprod')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estoque');
    }
};