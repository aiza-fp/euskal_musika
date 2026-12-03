<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('abestiak', function (Blueprint $table) {
      $table->id('abesti_id');
      $table->string('izena', 150);
      $table->time('iraupena')->nullable();
      $table->enum('hizkuntza', ['Euskara', 'Gaztelania', 'Frantzesa', 'Ingelesa', 'Nahasketa'])->default('Euskara');
      $table->foreignId('album_id')->references('album_id')->on('albumak');
      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('abestiak');
  }
};
