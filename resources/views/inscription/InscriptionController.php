<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Inscription;
use App\Models\Participant;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    public function index()
    {
        $inscriptions = Inscription::all();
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
            'dateInscription'   => $request->dateInscription,
            'statutInscription' => $request->statutInscription,
            'participant_id'    => $request->participant_id,
            'evenement_id'      => $request->evenement_id,
        ]);

        return redirect('admin/inscription')
            ->with('message', 'Inscription ajoutée avec succès');
    }

    public function edit(int $inscription_id)
    {
        $participants = Participant::all();
        $evenements = Evenement::all();
        $inscription = Inscription::findOrFail($inscription_id);

        return view('inscription.edit', compact('participants', 'evenements', 'inscription'));
    }

    public function update(Request $request, int $inscription_id)
    {
        $inscription = Inscription::
