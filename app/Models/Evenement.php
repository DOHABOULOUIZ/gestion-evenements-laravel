<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Inscription;
class Evenement extends Model
{
use HasFactory;
protected $table = 'evenements';
protected $fillable = [
'theme',
'date_debut',
'date_fin',
'description',
'cout_journalier',
'expert_id',
];
public function experts(){
return $this->belongsTo(Expert::class, 'expert_id', 'id');
}
public function ateliers(){
return $this->hasMany(Atelier::class, 'evenement_id', 'id');
}
public function inscriptions(){
return $this->hasMany(Inscription::class, 'evenement_id', 'id');
}
}