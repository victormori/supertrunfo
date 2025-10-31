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
        Schema::create('cards', function (Blueprint $table) {
            $table->id(); #unsigned bigint
            $table->string('name'); #varchar(255)
            $table->string('class'); #varchar(255)
            $table->boolean('is_super')->default(false); #tinyint(1)
            $table->decimal('size', 6, 2); #9.999,99
            $table->decimal('max_deep', 6, 2); #decimal(6,2)
            $table->decimal('min_deep', 6, 2); #decimal(6,2)
            $table->integer('babies')->default(0); #int
            $table->decimal('babies_size', 6, 2); #decimal(6,2)
            $table->timestamps(); #timestamp
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
