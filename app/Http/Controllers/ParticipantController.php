<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participant;

class ParticipantController extends Controller
{
    public function index()
    {
        $participants = Participant::all();
        return view('participant.index', compact('participants'));
    }

    public function create()
    {
        return view('participant.create');
    }

    public function store(Request $request)
    {
        Participant::create([
            'nomPart' => $request->nomPart,
            'prenomPart' => $request->prenomPart,
            'genrePart' => $request->genrePart,
            'telPart' => $request->telPart,
            'emailPart' => $request->emailPart,
        ]);

        return redirect()->route('admin.participant.index')->with('message', "Participant ajouté avec succès");
    }

    public function edit(int $participant_id)
    {
        $participant = Participant::findOrFail($participant_id);
        return view('participant.edit', compact('participant'));
    }

    public function update(Request $request, $participant_id)
    {
        $participant = Participant::findOrFail($participant_id);
        $participant->nomPart = $request->nomPart;
        $participant->prenomPart = $request->prenomPart;
        $participant->genrePart = $request->genrePart;
        $participant->telPart = $request->telPart;
        $participant->emailPart = $request->emailPart;
        $participant->update();

        return redirect()->route('admin.participant.index')->with('message', "Participant modifié avec succès");
    }

    public function destroy($participant_id)
    {
        Participant::findOrFail($participant_id)->delete();
        return redirect()->route('admin.participant.index')->with('message', "Participant supprimé avec succès");
    }
}
