<?php

namespace App\Http\Controllers;
use App\Models\Participant;
use Illuminate\Http\Request;
class ParticipantController extends Controller
{
public function index(){
$participants = Participant::all();
return view('participant.index',compact('participants'));
}
public function create(){
return view('participant.create');
}
public function store(Request $request){
Participant::create([
'nomPart' => $request->nomPart,
'prenomPart' => $request->prenomPart,
'genrePart' => $request->genrePart,
'telPart' => $request->telPart,
'emailPart' => $request->emailPart,
]);
return redirect('admin/participant')->with('message',"Participant ajouté avec succés");
}
public function edit(int $participant_id){
$participant = Participant::findOrFail($participant_id);
return view('participant.edit', compact('participant'));
}

public function update(Request $request, $participant_id){
Participant::findOrFail($participant_id)->update([
'nomPart' => $request->nomPart,
'prenomPart' => $request->prenomPart,
'genrePart' => $request->genrePart,
'telPart' => $request->telPart,
'emailPart' => $request->emailPart,
]);
return redirect('admin/participant')->with('message',"Participant modifié avec succés");
}
public function destroy(int $participant_id){
Participant::findOrFail($participant_id)->delete();
return redirect('admin/participant')->with('message',"Participant supprimé avec succés y compris les données en relation");
}
}