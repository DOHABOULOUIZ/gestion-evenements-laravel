@extends('layout');
@section('content')
<div class="container">
<div class="row">
<div class="col-md-12">
<div class="card border-5 border-danger">
<div class="card-header">
<h4>Ajouter un Participant :
<a href="{{ url('admin/participant') }}" class="btn btn-primary float-right">RETOUR</a>
</h4>
</div>
<div class="card-body">
<form action="{{ url('admin/participant') }}" method="POST">
@csrf
<div class="mb-3">
<label for="nomPart">Nom : </label>
<input type="text" name="nomPart" class="form-control">
</div>
<div class="mb-3">
<label for="prenomPart">Prénom : </label>

<input type="text" name="prenomPart" class="form-control">
</div>
<div class="mb-3">
<label for="genrePart">Genre : </label>
<select name="genrePart" class="form-control">
<option value="Homme">Homme</option>
<option value="Femme">Femme</option>
</select>
</div>
<div class="mb-3">
<label for="telPart">Téléphone : </label>
<input type="text" name="telPart" class="form-control">
</div>
<div class="mb-3">
<label for="emailPart">Email : </label>
<input type="email" name="emailPart" class="form-control">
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