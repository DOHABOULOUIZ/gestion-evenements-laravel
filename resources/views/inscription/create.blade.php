@extends('layout')

@section('content')
<div class="container">
<div class="row">
<div class="col-md-12">
<div class="card border-5 border-danger">
<div class="card-header">
<h4>Ajouter une Inscription :
<a href="{{ route('inscription.index') }}" class="btn btn-primary float-right">RETOUR</a>
</h4>
</div>
<div class="card-body">

<form action="{{ route('inscription.store') }}" method="POST">
@csrf

<label>Selectionner un Participant :</label>
<select name="participant_id" class="form-control">
@foreach ($participants as $item)
<option value="{{ $item->id }}">{{ $item->nomPart }} {{ $item->prenomPart }}</option>
@endforeach
</select>

<label>Selectionner un Evénement :</label>
<select name="evenement_id" class="form-control">
@foreach ($evenements as $item)
<option value="{{ $item->id }}">{{ $item->theme }}</option>
@endforeach
</select>

<div class="mb-3">
<label>Date Inscription :</label>
<input type="date" name="dateInscription" class="form-control">
</div>

<div class="mb-3">
<label>Statut Inscription :</label>
<input type="text" name="statutInscription" class="form-control">
</div>

<div class="mb-3">
<button type="submit" class="btn btn-primary">Enregistrer</button>
</div>

</form>

</div>
</div>
</div>
</div>
</div>
@endsection
