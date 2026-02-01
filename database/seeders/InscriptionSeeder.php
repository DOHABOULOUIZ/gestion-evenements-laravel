<?php
namespace Database\Seeders;
use App\Models\Inscription;
use App\Models\Participant;
use App\Models\Evenement;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class InscriptionSeeder extends Seeder
{
/**
* Run the database seeds.
*/
public function run(): void
{
$evenements = Evenement::all();
$participants = Participant::all();
for($i = 1; $i <= 20; $i++){
$date = Carbon::create(2022, 5, 28, 0, 0, 0);
Inscription::create([
'dateInscription' => $date->format('Y-m-d'),

'statutInscription' => "Statut $i",
'participant_id' => $participants->random()->id,
'evenement_id' => $evenements->random()->id,
]);
}
}
}
