<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Atelier;
use App\Models\Evenement;

class AtelierController extends Controller
{
    public function index()
    {
        $ateliers = Atelier::all();
        return view('atelier.index', compact('ateliers'));
    }

    public function create()
    {
        $evenements = Evenement::all();
        return view('atelier.create', compact('evenements'));
    }

    public function store(Request $request)
    {
        $evenement = Evenement::findOrFail($request->evenement_id);
        $evenement->ateliers()->create([
            'evenement_id' => $request->evenement_id,
            'nomAtelier' => $request->nomAtelier,
            'descriptionAtelier' => $request->descriptionAtelier,
        ]);

        return redirect('atelier')->with('message', "Atelier ajouté avec succès");
    }

    public function edit(int $atelier_id)
    {
        $evenements = Evenement::all();
        $atelier = Atelier::findOrFail($atelier_id);
        return view('atelier.edit', compact('evenements', 'atelier'));
    }

    public function update(Request $request, $atelier_id)
    {
        $atelier = Atelier::findOrFail($atelier_id);
        $atelier->evenement_id = $request->evenement_id;
        $atelier->nomAtelier = $request->nomAtelier;
        $atelier->descriptionAtelier = $request->descriptionAtelier;
        $atelier->update();

        return redirect('atelier')->with('message', "Atelier modifié avec succès");
    }

    public function destroy($atelier_id)
    {
        Atelier::findOrFail($atelier_id)->delete();
        return redirect('atelier')->with('message', "Atelier supprimé avec succès");
    }
}
