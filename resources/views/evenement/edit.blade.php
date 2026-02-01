@extends('layout');
@section('content')
<div class="container">
<div class="row">
<div class="col-md-12">
<div class="card border-5 border-danger">
<div class="card-header">
<h4>Modifier un Evénement :
<a href="{{ route('evenement.index') }}" class="btn btn-primary">RETOUR</a>

</h4>
</div>
<div class="card-body">
<form action="{{ route('evenement.update', $evenement->id) }}" method="POST">

@csrf
@method('PUT')
<label for="name">Selectionner un Expert : </label>
<select name="expert_id" class="form-control">
@foreach ($experts as $item)
<option value="{{ $item->id }}" {{ $evenement->expert_id == $item->id ? 'selected' : '' }}>
{{ $item->nomExp }} {{ $item->prenomExp }}
</option>
@endforeach
</select>
<div class="mb-3">
<label for="theme">Thème : </label>
<input type="text" name="theme" value="{{ $evenement->theme }}" class="form-control">
</div>
<div class="mb-3">
<label for="date_debut">Date Début : </label>

<input type="date" name="date_debut" value="{{ $evenement->date_debut }}" class="form-control">
</div>
<div class="mb-3">
<label for="date_fin">Date Fin : </label>
<input type="date" name="date_fin" value="{{ $evenement->date_fin }}" class="form-control">
</div>
<div class="mb-3">
<label for="description">Description : </label>
<input type="text" name="description" value="{{ $evenement->description }}" class="form-control">
</div>
<div class="mb-3">
<label for="cout_journalier">Coût Journalier : </label>
<input type="number" name="cout_journalier" value="{{ $evenement->cout_journalier }}" class="form-control">
</div>
<div class="mb-3">
<button type="submit" class="btn btn-primary">Modifier</button>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
@endsection