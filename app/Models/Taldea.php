<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Taldea extends Model {
  protected $table = 'taldeak';
  protected $primaryKey = 'talde_id';

  protected $fillable = [
    'izena', 'sortze_urtea', 'desegite_urtea',
    'estiloa', 'herrialdea'
  ];

  // 1:1 erlazioa Sariarekin
  public function saria() {
    return $this->hasOne(Saria::class, 'talde_id');
  }

  // 1:N erlazioa Albumekin
  public function albumak() {
    return $this->hasMany(Albuma::class, 'talde_id');
  }

  // N:M erlazioa Musikariekin
  public function musikariak() {
    return $this->belongsToMany(
      Musikaria::class,
      'musikari_taldeak',
      'talde_id',
      'musikari_id'
    )->withPivot('hasiera_urtea', 'amaiera_urtea', 'instrumentua');
  }
}
