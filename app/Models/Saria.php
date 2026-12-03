<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Saria extends Model {
  protected $table = 'sariak';
  protected $primaryKey = 'sari_id';

  protected $fillable = [
    'izena', 'urtea', 'kategoria', 'musikari_id', 'talde_id'
  ];

  // 1:1 erlazioa Musikariarekin
  public function musikaria() {
    return $this->belongsTo(Musikaria::class, 'musikari_id');
  }

  // 1:1 erlazioa Taldearekin
  public function taldea() {
    return $this->belongsTo(Taldea::class, 'talde_id');
  }
}
