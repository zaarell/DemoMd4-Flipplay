
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();

            // Atribut utama dari Media
            $table->string('title');
            $table->string('genre');

            // Membedakan Film dan Novel
            $table->string('type');

            // Atribut khusus Film
            $table->unsignedSmallInteger('year')->nullable();
            $table->unsignedInteger('duration')->nullable();
            $table->string('quality')->nullable();

            // Atribut khusus Novel
            $table->string('author')->nullable();
            $table->unsignedInteger('pages')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
