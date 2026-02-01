<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Inscription extends Model
{
use HasFactory;
protected $table = 'inscriptions';
protected $fillable = [
'dateInscription',
'statutInscription',
'participant_id',
'evenement_id',
];
public function participants(){
return $this->belongsTo(Participant::class, 'participant_id', 'id');
}
public function evenements(){
return $this->belongsTo(Evenement::class, 'evenement_id', 'id');
}
}
Seeder :