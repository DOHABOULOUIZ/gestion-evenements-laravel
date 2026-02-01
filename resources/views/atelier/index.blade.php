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
<h4>Liste des ateliers :
<a href="{{ url('admin/atelier/create') }}" class="btn btn-primary float-right">Ajouter un Atelier</a>
</h4>
</div>
<div class="card-body">
<table class="table table-dark table-bordered">
<thead>
<tr>
<th>ID ATELIER</th>
<th>EVENEMENT</th>
<th>NOM ATELIER</th>
<th>DESCRIPTION ATELIER</th>
<th>ACTIONS</th>
</tr>
</thead>
<tbody>
@foreach ($ateliers as $item)
<tr>
<td>{{ $item->id }}</td>
<td>{{ $item->evenements->theme }}</td>
<td>{{ $item->nomAtelier }}</td>
<td>{{ $item->descriptionAtelier }}</td>
<td>
<a href="{{ url('admin/atelier/'.$item->id.'/edit') }}" class="btn btn-success">Modifier</a>
<a href="{{ url('admin/atelier/'.$item->id.'/delete') }}" class="btn btn-danger">Supprimer</a>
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
