<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use Illuminate\Http\Request;

class ExpertController extends Controller
{
    public function index(){
        $experts = Expert::all();
        return view('expert.index',compact('experts'));
    }

    public function create(){
        return view('expert.create');
    }

    public function store(Request $request){
        Expert::create([
            'nomExp' => $request->nomExp,
            'prenomExp' => $request->prenomExp,
            'telExp' => $request->telExp,
            'specialiteExp' => $request->specialiteExp,
            'emailExp' => $request->emailExp,
        ]);

        return redirect('admin/expert')->with('message','Expert ajouté avec succès');
    }

    public function edit(int $expert_id){
        $expert = Expert::findOrFail($expert_id);
        return view('expert.edit', compact('expert'));
    }

    public function update(Request $request, $expert_id){
        Expert::findOrFail($expert_id)->update([
            'nomExp' => $request->nomExp,
            'prenomExp' => $request->prenomExp,
            'telExp' => $request->telExp,
            'specialiteExp' => $request->specialiteExp,
            'emailExp' => $request->emailExp,
        ]);

        return redirect('admin/expert')->with('message','Expert modifié avec succès');
    }

    public function destroy(int $expert_id){
        Expert::findOrFail($expert_id)->delete();

        return redirect('admin/expert')->with('message','Expert supprimé avec succès y compris les données en relation');
    }
}