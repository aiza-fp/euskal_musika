<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Abestia extends Model {
  protected $table = 'abestiak';
  protected $primaryKey = 'abesti_id';

  protected $fillable = [
    'izena', 'iraupena', 'hizkuntza', 'album_id'
  ];

  // 1:1 erlazioa Albumarekin
  public function albuma() {
    return $this->belongsTo(Albuma::class, 'album_id');
  }
}
