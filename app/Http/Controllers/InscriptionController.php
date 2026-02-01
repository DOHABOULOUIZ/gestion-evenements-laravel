<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscription;
use App\Models\Participant;
use App\Models\Evenement;

class InscriptionController extends Controller
{
    public function index()
    {
        $inscriptions = Inscription::with(['participants', 'evenements'])->get();
        return view('inscription.index', compact('inscriptions'));
    }

    public function create()
    {
        $participants = Participant::all();
        $evenements = Evenement::all();
        return view('inscription.create', compact('participants', 'evenements'));
    }

    public function store(Request $request)
    {
        Inscription::create([
            'dateInscription' => $request->dateInscription,
            'statutInscription' => $request->statutInscription,
            'participant_id' => $request->participant_id,
            'evenement_id' => $request->evenement_id,
        ]);

        return redirect()->route('inscription.index')->with('message', "Inscription ajoutée avec succès");
    }

    public function edit(int $inscription_id)
    {
        $participants = Participant::all();
        $evenements = Evenement::all();
        $inscription = Inscription::findOrFail($inscription_id);
        return view('inscription.edit', compact('participants', 'evenements', 'inscription'));
    }

    public function update(Request $request, $inscription_id)
    {
        $inscription = Inscription::findOrFail($inscription_id);
        $inscription->dateInscription = $request->dateInscription;
        $inscription->statutInscription = $request->statutInscription;
        $inscription->participant_id = $request->participant_id;
        $inscription->evenement_id = $request->evenement_id;
        $inscription->update();

        return redirect()->route('inscription.index')->with('message', "Inscription modifiée avec succès");
    }

    public function destroy($inscription_id)
    {
        Inscription::findOrFail($inscription_id)->delete();
        return redirect()->route('inscription.index')->with('message', "Inscription supprimée avec succès");
    }
}
