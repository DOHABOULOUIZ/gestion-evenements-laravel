@extends('layout');
@section('content')
<div class="container">
<div class="row">
<div class="col-md-12">
<div class="card border-5 border-danger">
<div class="card-header">
<h4>Modifier un Expert :
<a href="{{ url('admin/expert') }}" class="btn btn-primary float-right">RETOUR</a>
</h4>
</div>
<div class="card-body">
<form action="{{ url('admin/expert/'.$expert->id) }}" method="POST">
@csrf
@method('PUT')
<div class="mb-3">
<label for="name">Nom : </label>
<input type="text" name="nomExp" value="{{ $expert->nomExp }}" class="form-control">
</div>
<div class="mb-3">
<label for="name">Prénom : </label>
<input type="text" name="prenomExp" value="{{ $expert->prenomExp }}" class="form-control">
</div>
<div class="mb-3">
<label for="name">Téléphone : </label>
<input type="text" name="telExp" value="{{ $expert->telExp }}" class="form-control">

</div>
<div class="mb-3">
<label for="name">Spécialité : </label>
<input type="text" name="specialiteExp" value="{{ $expert->specialiteExp }}" class="form-control">
</div>
<div class="mb-3">
<label for="name">Email : </label>
<input type="email" name="emailExp" value="{{ $expert->emailExp }}" class="form-control">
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