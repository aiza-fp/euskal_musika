<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MusikariTaldea extends Model {
  protected $table = 'musikari_taldeak';

  protected $fillable = [
    'musikari_id', 'talde_id', 'hasiera_urtea', 'amaiera_urtea', 'instrumentua'
  ];

  public $timestamps = false;

  // Musikariarekin erlazioa
  public function musikaria() {
    return $this->belongsTo(Musikaria::class, 'musikari_id');
  }

  // Taldearekin erlazioa
  public function taldea() {
    return $this->belongsTo(Taldea::class, 'talde_id');
  }
}
