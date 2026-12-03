<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Musikaria extends Model {
  protected $table = 'musikariak';
  protected $primaryKey = 'musikari_id';

  protected $fillable = [
    'izena_artistikoa', 'jatorrizko_izena', 'jaioterria',
    'jaiotze_data', 'heriotza_data', 'generoa', 'deskribapena'
  ];

  // 1:1 erlazioa Sariarekin
  public function saria() {
    return $this->hasOne(Saria::class, 'musikari_id');
  }

  // 1:N erlazioa Albumekin
  public function albumak() {
    return $this->hasMany(Albuma::class, 'musikari_id');
  }

  // N:M erlazioa Taldeekin
  public function taldeak() {
    return $this->belongsToMany(
      Taldea::class,
      'musikari_taldeak',
      'musikari_id',
      'talde_id'
    )->withPivot('hasiera_urtea', 'amaiera_urtea', 'instrumentua');
  }
}
