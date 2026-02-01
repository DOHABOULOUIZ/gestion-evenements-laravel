<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Inscription;

class Participant extends Model
{
use HasFactory;
protected $table = 'participants';
protected $fillable = [
'nomPart',
'prenomPart',
'genrePart',
'telPart',
'emailPart',
];
public function inscriptions(){
return $this->hasMany(Inscription::class, 'participant_id', 'id');
}
}