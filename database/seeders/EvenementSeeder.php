<?php
namespace Database\Seeders;

use App\Models\Evenement;
use App\Models\Expert;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class EvenementSeeder extends Seeder
{
/**
* Run the database seeds.
*/
public function run(): void
{
$experts = Expert::all();
for($i = 1; $i <= 20; $i++){
$date = Carbon::create(2023, 5, 28, 0, 0, 0);
Evenement::create([
'theme' => "Evénement $i",
'date_debut' => $date->format('Y-m-d'),
'date_fin' => $date->addWeeks(rand(1, 4))->format('Y-m-d'),
'description' => "Description Evénement $i",
'cout_journalier' => rand(1000, 5000),
'expert_id' => $experts->random()->id,
]);
}
}
}