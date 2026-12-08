<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table products (id, name, price). Dans docker-compose, elle peut déjà avoir été créée
     * par l'API Spring ou Express : on ne la recrée pas si elle existe.
     */
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            return;
        }

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->double('price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
