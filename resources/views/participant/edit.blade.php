@extends('layout');
@section('content')
<div class="container">

<div class="row">
<div class="col-md-12">
<div class="card border-5 border-danger">
<div class="card-header">
<h4>Modifier un Participant :
<a href="{{ url('admin/participant') }}" class="btn btn-primary float-right">RETOUR</a>
</h4>
</div>
<div class="card-body">
<form action="{{ url('admin/participant/'.$participant->id) }}" method="POST">
@csrf
@method('PUT')
<div class="mb-3">
<label for="nomPart">Nom : </label>
<input type="text" name="nomPart" value="{{ $participant->nomPart }}" class="form-control">
</div>
<div class="mb-3">
<label for="prenomPart">Prénom : </label>
<input type="text" name="prenomPart" value="{{ $participant->prenomPart }}" class="form-control">
</div>
<div class="mb-3">
<label for="genrePart">Genre : </label>
<select name="genrePart" class="form-control">
<option value="Homme" {{ $participant->genrePart == 'Homme' ? 'selected' : '' }}>Homme</option>
<option value="Femme" {{ $participant->genrePart == 'Femme' ? 'selected' : '' }}>Femme</option>
</select>
</div>
<div class="mb-3">
<label for="telPart">Téléphone : </label>
<input type="text" name="telPart" value="{{ $participant->telPart }}" class="form-control">
</div>
<div class="mb-3">

<label for="emailPart">Email : </label>
<input type="email" name="emailPart" value="{{ $participant->emailPart }}" class="form-control">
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