<?php
namespace App\Http\Controllers;
use App\Models\Evenement;
use App\Models\Expert;
use Illuminate\Http\Request;

class EvenementController extends Controller

{
public function index(){
$evenements = Evenement::all();
return view('evenement.index',compact('evenements'));
}
public function create(){
$experts = Expert::all();
return view('evenement.create', compact('experts'));
}
public function store(Request $request){
$expert = Expert::findOrFail($request->expert_id);
$expert->evenements()->create([
'expert_id' => $request->expert_id,
'theme' => $request->theme,
'date_debut' => $request->date_debut,
'date_fin' => $request->date_fin,
'description' => $request->description,
'cout_journalier' => $request->cout_journalier,
]);
return redirect('admin/evenement')->with('message',"Evénement ajouté avec succés");
}
public function edit(int $evenement_id){
$experts = Expert::all();
$evenement = Evenement::findOrFail($evenement_id);
return view('evenement.edit', compact('experts', 'evenement'));
}
public function update(Request $request, $evenement_id){

$evenement = Evenement::findOrFail($evenement_id);
$evenement->expert_id = $request->expert_id;
$evenement->theme = $request->theme;
$evenement->date_debut = $request->date_debut;
$evenement->date_fin = $request->date_fin;
$evenement->description = $request->description;
$evenement->cout_journalier = $request->cout_journalier;
$evenement->update();
return redirect('admin/evenement')->with('message',"Evénement modifié avec succés");
}
public function destroy($evenement_id){
$evenement = Evenement::findOrFail($evenement_id)->delete();
return redirect('admin/evenement')->with('message',"Evénement supprimé avec succés");
}
}