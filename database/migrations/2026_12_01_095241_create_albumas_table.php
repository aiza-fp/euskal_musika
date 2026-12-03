<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('albumak', function (Blueprint $table) {
      $table->id('album_id');
      $table->string('izena', 150);
      $table->year('argitaratze_urtea')->nullable();
      $table->boolean('estudioa')->default(true);
      $table->enum('formatua', ['CD', 'Binilo', 'Kasete', 'Digitala'])->default('CD');
      $table->foreignId('musikari_id')->nullable()->references('musikari_id') -> on('musikariak') ;
      $table->foreignId('talde_id')->nullable()->references('talde_id')->on ('taldeak');
      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('albumak');
  }
};
