<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Expert extends Model
{
use HasFactory;
protected $table = 'experts';
protected $fillable = [
'nomExp',
'prenomExp',
'telExp',
'specialiteExp',
'emailExp',
];
public function evenements(){
return $this->hasMany(Evenement::class, 'expert_id', 'id');
}

}
