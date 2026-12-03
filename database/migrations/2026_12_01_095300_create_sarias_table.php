<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('sariak', function (Blueprint $table) {
      $table->id('sari_id');
      $table->string('izena', 150);
      $table->year('urtea');
      $table->string('kategoria', 100)->nullable();
      $table->foreignId('musikari_id')->nullable()->unique()->references ('musikari_id')-> on ('musikariak');
      $table->foreignId('talde_id')->nullable()->unique()->references ('talde_id')-> on('taldeak');
      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('sariak');
  }
};
