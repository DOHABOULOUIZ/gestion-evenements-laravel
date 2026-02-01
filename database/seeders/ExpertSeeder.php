<?php

namespace Database\Seeders;

use App\Models\Expert;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpertSeeder extends Seeder
{
    /** 
     * Run the database seeds. 
     */ 
    public function run(): void 
    {
        Expert::create([ 
            'nomExp' => "ALAMI", 
            'prenomExp' => "Ali", 
            'telExp' => "0611111111", 
            'specialiteExp' => "Big Data", 
            'emailExp' => "alami@gmail.com", 
        ]);
        Expert::create([ 
            'nomExp' => "DAMIR", 
            'prenomExp' => "Fatima", 
            'telExp' => "0622222222", 
            'specialiteExp' => "UX/UI", 
            'emailExp' => "damir@gmail.com", 
        ]);
        Expert::create([ 
            'nomExp' => "HAFID", 
            'prenomExp' => "Meriem", 
            'telExp' => "0633333333", 
            'specialiteExp' => "Audio Visual", 
            'emailExp' => "hafid@gmail.com", 
        ]);
        Expert::create([ 
            'nomExp' => "DAHMANI", 
            'prenomExp' => "Rachid", 
            'telExp' => "0644444444", 
            'specialiteExp' => "Finance", 
            'emailExp' => "dahmani@gmail.com", 
        ]);
        Expert::create([ 
            'nomExp' => "AGOUZAL", 
            'prenomExp' => "Mahfoud", 
            'telExp' => "0655555555", 
            'specialiteExp' => "Administration", 
            'emailExp' => "agouzal@gmail.com", 
        ]);
        Expert::create([
            'nomExp' => "IBRAHIMI",
            'prenomExp' => "Manal",
            'telExp' => "0656565656",
            'specialiteExp' => "Test Skills",
            'emailExp' => "ibrahimi@gmail.com",
        ]);
    }
}