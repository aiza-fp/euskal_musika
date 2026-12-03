<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Albuma extends Model {
  protected $table = 'albumak';
  protected $primaryKey = 'album_id';

  protected $fillable = [
    'izena', 'argitaratze_urtea', 'estudioa',
    'formatua', 'musikari_id', 'talde_id'
  ];

  // 1:N erlazioa Musikariarekin
  public function musikaria() {
    return $this->belongsTo(Musikaria::class, 'musikari_id');
  }

  // 1:N erlazioa Taldearekin
  public function taldea() {
    return $this->belongsTo(Taldea::class, 'talde_id');
  }

  // 1:N erlazioa Abestiekin
  public function abestiak() {
    return $this->hasMany(Abestia::class, 'album_id');
  }
}
