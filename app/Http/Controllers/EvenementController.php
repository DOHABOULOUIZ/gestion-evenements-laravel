<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Expert;
use Illuminate\Http\Request;

class EvenementController extends Controller
{
    /**
     * Afficher la liste des événements
     */
    public function index()
    {
        $evenements = Evenement::all();
        return view('evenement.index', compact('evenements'));
    }

    /**
     * Afficher le formulaire d'ajout
     */
    public function create()
    {
        $experts = Expert::all();
        return view('evenement.create', compact('experts'));
    }

    /**
     * Enregistrer un nouvel événement
     */
    public function store(Request $request)
    {
        $request->validate([
            'expert_id' => 'required|exists:experts,id',
            'theme' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'description' => 'required|string',
            'cout_journalier' => 'required|numeric',
        ]);

        Evenement::create([
            'expert_id' => $request->expert_id,
            'theme' => $request->theme,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'description' => $request->description,
            'cout_journalier' => $request->cout_journalier,
        ]);

        return redirect()->route('evenement.index')
                         ->with('message', 'Événement ajouté avec succès');
    }

    /**
     * Afficher le formulaire de modification
     */
    public function edit($id)
    {
        $experts = Expert::all();
        $evenement = Evenement::findOrFail($id);

        return view('evenement.edit', compact('experts', 'evenement'));
    }

    /**
     * Mettre à jour un événement
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'expert_id' => 'required|exists:experts,id',
            'theme' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'description' => 'required|string',
            'cout_journalier' => 'required|numeric',
        ]);

        $evenement = Evenement::findOrFail($id);

        $evenement->update([
            'expert_id' => $request->expert_id,
            'theme' => $request->theme,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'description' => $request->description,
            'cout_journalier' => $request->cout_journalier,
        ]);

        return redirect()->route('evenement.index')
                         ->with('message', 'Événement modifié avec succès');
    }

    /**
     * Supprimer un événement
     */
    public function destroy($id)
    {
        Evenement::findOrFail($id)->delete();

        return redirect()->route('evenement.index')
                         ->with('message', 'Événement supprimé avec succès');
    }
}
