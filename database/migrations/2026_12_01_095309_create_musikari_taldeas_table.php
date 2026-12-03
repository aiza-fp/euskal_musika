<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('musikari_taldeak', function (Blueprint $table) {
      $table->foreignId('musikari_id')->references ('musikari_id')->on('musikariak');
      $table->foreignId('talde_id')->references('talde_id')-> on('taldeak');
      $table->year('hasiera_urtea')->nullable();
      $table->year('amaiera_urtea')->nullable();
      $table->string('instrumentua', 100)->nullable();
      $table->primary(['musikari_id', 'talde_id']);
    });
  }

  public function down(): void {
    Schema::dropIfExists('musikari_taldeak');
  }
};
