@extends('layout');
@section('content')
<div class="container">
<div class="row">
<div class="col-md-12">
@if (session('message'))
<div class="alert alert-success">{{ session('message') }}</div>
@endif
<div class="card m-3 p-3">
<a href="{{ url('dashboard') }}"class="btn btn-outline-success">MENU PRINCIPAL</a>

</div>
<div class="card">
<div class="card-header">
<h4>Liste des participants :
<a href="{{ url('admin/participant/create') }}" class="btn btn-primary float-right">Ajouter un participant</a>
</h4>
</div>
<div class="card-body">
<table class="table table-dark table-bordered">
<thead>
<tr>
<th>ID</th>
<th>NOM</th>
<th>PRENOM</th>
<th>GENRE</th>
<th>TELEPHONE</th>
<th>EMAIL</th>
<th>ACTIONS</th>
</tr>
</thead>
<tbody>
@foreach ($participants as $item)
<tr>
<td>{{ $item->id }}</td>
<td>{{ $item->nomPart }}</td>
<td>{{ $item->prenomPart }}</td>
<td>{{ $item->genrePart }}</td>
<td>{{ $item->telPart }}</td>
<td>{{ $item->emailPart }}</td>
<td>
<a href="{{ url('admin/participant/'.$item->id.'/edit') }}" class="btn btn-success">Modifier</a>
<a href="{{ url('admin/participant/'.$item->id.'/delete') }}" class="btn btn-danger">Supprimer</a>
</td>

</tr>
@endforeach
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
@endsection