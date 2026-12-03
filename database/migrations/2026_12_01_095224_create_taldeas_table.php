<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('taldeak', function (Blueprint $table) {
      $table->id('talde_id');
      $table->string('izena', 100)->unique();
      $table->year('sortze_urtea')->nullable();
      $table->year('desegite_urtea')->nullable();
      $table->string('estiloa', 50)->nullable();
      $table->string('herrialdea', 50)->default('Euskal Herria');
      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('taldeak');
  }
};
