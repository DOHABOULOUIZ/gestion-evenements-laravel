<?php
namespace Database\Seeders;
use App\Models\Atelier;
use App\Models\Evenement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class AtelierSeeder extends Seeder
{
/**
* Run the database seeds.
*/
public function run(): void
{
$evenements = Evenement::all();
for($i = 1; $i <= 20; $i++){
Atelier::create([
'nomAtelier' => "Atelier $i",
'descriptionAtelier' => "Description Atelier $i",
'evenement_id' => $evenements->random()->id,
]);
}
}
}
