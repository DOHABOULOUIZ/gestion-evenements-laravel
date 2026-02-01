<?php
namespace Database\Seeders;
use App\Models\Participant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class ParticipantSeeder extends Seeder
{
/**
* Run the database seeds.
*/
public function run(): void

{
Participant::create([
'nomPart' => "AIT OURIR",
'prenomPart' => "Othmane",
'genrePart' => "Homme",
'telPart' => "0666666666",
'emailPart' => "aitourir@gmail.com",
]);
Participant::create([
'nomPart' => "GHALI",
'prenomPart' => "Atika",
'genrePart' => "Femme",
'telPart' => "0677777777",
'emailPart' => "ghali@gmail.com",
]);
Participant::create([
'nomPart' => "HATIM",
'prenomPart' => "Zahra",
'genrePart' => "Femme",
'telPart' => "088888888",
'emailPart' => "hatim@gmail.com",
]);
Participant::create([
'nomPart' => "JALIL",
'prenomPart' => "ElMahdi",
'genrePart' => "Homme",
'telPart' => "0699999999",
'emailPart' => "jalil@gmail.com",
]);
Participant::create([
'nomPart' => "KHALIL",
'prenomPart' => "Tamourte",
'genrePart' => "Femme",
'telPart' => "066778899",
'emailPart' => "khalil@gmail.com",
]);
}
}