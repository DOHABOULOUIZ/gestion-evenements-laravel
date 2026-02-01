<?php
namespace App\Http\Controllers;

use App\Models\Atelier;
use App\Models\Evenement;
use App\Models\Expert;
use App\Models\Inscription;
use App\Models\Participant;
use Illuminate\Http\Request;
class RechercheController extends Controller
{
public function indexEvent()
{
$ateliers = Atelier::all();
return view("recherche.evenement", compact('ateliers'));
}

public function searchEvent(Request $request){
$search = $request->search;
$ateliers = Atelier::where(function($query) use($search){
$query->where('nomAtelier','like', "%$search%");
})
->orWhereHas('evenements', function($query) use($search){
$query->where('theme','like', "%$search%")
->orWhereHas('experts', function($query) use($search){
$query->where('nomExp','like', "%$search%")
->orWhere('prenomExp','like', "%$search%");
});
})->get();
return view('recherche.evenement', compact('ateliers', 'search'));
}
//=========================================================================================
public function indexPart()
{
$inscriptions = Inscription::all();
return view("recherche.participant", compact('inscriptions'));
}
public function searchPart(Request $request){
$search = $request->search;
$inscriptions = Inscription::where(function($query) use($search){
$query->where('statutInscription','like', "%$search%");
})

->orWhereHas('participants', function($query) use($search){
$query->where('nomPart','like', "%$search%")
->orWhere('prenomPart','like', "%$search%");;
})
->orWhereHas('evenements', function($query) use($search){
$query->where('theme','like', "%$search%");
})
->get();
return view('recherche.participant', compact('inscriptions', 'search'));
}
}
