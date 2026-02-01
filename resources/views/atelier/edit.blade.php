@extends('layout');
@section('content')
<div class="container">
<div class="row">
<div class="col-md-12">
<div class="card border-5 border-danger">
<div class="card-header">
<h4>Modifier un Atelier :
<a href="{{ url('admin/atelier') }}" class="btn btn-primary float-right">RETOUR</a>
</h4>
</div>
<div class="card-body">
<form action="{{ url('admin/atelier/' . $atelier->id) }}" method="POST">
@csrf
@method('PUT')

<label for="name">Selectionner un Evénement : </label>
<select name="evenement_id" class="form-control">
@foreach ($evenements as $item)
<option value="{{ $item->id }}" {{ $atelier->evenement_id == $item->id ? 'selected' : '' }}>
{{ $item->theme }}
</option>
@endforeach
</select>
<div class="mb-3">
<label for="nomAtelier">Nom Atelier : </label>
<input type="text" name="nomAtelier" value="{{ $atelier->nomAtelier }}" class="form-control">
</div>
<div class="mb-3">
<label for="descriptionAtelier">Description Atelier : </label>
<input type="text" name="descriptionAtelier" value="{{ $atelier->descriptionAtelier }}" class="form-control">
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