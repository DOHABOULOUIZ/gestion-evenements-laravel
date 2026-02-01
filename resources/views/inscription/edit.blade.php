@extends('layout');
@section('content')
<div class="container">
<div class="row">
<div class="col-md-12">
<div class="card border-5 border-danger">
<div class="card-header">
<h4>Modifier une Inscription :
<a href="{{ url('admin/inscription') }}" class="btn btn-primary float-right">RETOUR</a>

</h4>
</div>
<div class="card-body">
<form action="{{ url('admin/inscription/' . $inscription->id) }}" method="POST">
@csrf
@method('PUT')
<label for="name">Selectionner un Participant : </label>
<select name="participant_id" class="form-control">
@foreach ($participants as $item)
<option value="{{ $item->id }}" {{ $inscription->participant_id == $item->id ? 'selected' : '' }}>
{{ $item->nomPart }} {{ $item->prenomPart }}
</option>
@endforeach
</select>
<label for="name">Selectionner un Participant : </label>
<select name="evenement_id" class="form-control">
@foreach ($evenements as $item)
<option value="{{ $item->id }}" {{ $inscription->evenement_id == $item->id ? 'selected' : '' }}>
{{ $item->theme }}
</option>
@endforeach
</select>
<div class="mb-3">
<label for="dateInscription">Date Inscription : </label>
<input type="date" name="dateInscription" value="{{ $inscription->dateInscription }}" class="form-control">
</div>
<div class="mb-3">
<label for="statutInscription">Statut Inscription : </label>
<input type="text" name="statutInscription" value="{{ $inscription->statutInscription }}" class="form-control">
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