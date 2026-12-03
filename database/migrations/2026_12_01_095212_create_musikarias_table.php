<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('musikariak', function (Blueprint $table) {
      $table->id('musikari_id');
      $table->string('izena_artistikoa', 100);
      $table->string('jatorrizko_izena', 100)->nullable();
      $table->string('jaioterria', 100)->nullable();
      $table->date('jaiotze_data')->nullable();
      $table->date('heriotza_data')->nullable();
      $table->enum('generoa', ['Gizonezkoa', 'Emakumezkoa', 'Taldea']);
      $table->text('deskribapena')->nullable();
      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('musikariak');
  }
};
