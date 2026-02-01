<?php
namespace App\Http\Controllers;

use App\Models\Atelier;
use App\Models\Evenement;
use Illuminate\Http\Request;
class AtelierController extends Controller
{
public function index(){
$ateliers = Atelier::all();
return view('atelier.index',compact('ateliers'));
}
public function create(){
$evenements = Evenement::all();
return view('atelier.create', compact('evenements'));
}
public function store(Request $request){
Atelier::create([
'nomAtelier' => $request->nomAtelier,
'descriptionAtelier' => $request->descriptionAtelier,
'evenement_id' => $request->evenement_id,
]);
return redirect('admin/atelier')->with('message',"Atelier ajouté avec succés");
}
public function edit(int $atelier_id){
$evenements = Evenement::all();
$atelier = Atelier::findOrFail($atelier_id);
return view('atelier.edit', compact('evenements', 'atelier'));
}

public function update(Request $request, $atelier_id){
$atelier = Atelier::findOrFail($atelier_id);
$atelier->nomAtelier = $request->nomAtelier;
$atelier->descriptionAtelier = $request->descriptionAtelier;
$atelier->evenement_id = $request->evenement_id;
$atelier->update();
return redirect('admin/atelier')->with('message',"Atelier modifié avec succés");
}
public function destroy($atelier_id){
Atelier::findOrFail($atelier_id)->delete();
return redirect('admin/atelier')->with('message',"Atelier supprimé avec succés");
}
}
