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

<h4>Liste des inscriptions :
<a href="{{ url('admin/inscription/create') }}" class="btn btn-primary float-right">Ajouter une Inscription</a>
</h4>
</div>
<div class="card-body">
<table class="table table-dark table-bordered">
<thead>
<tr>
<th>ID INSCRIPTION</th>
<th>PARTICIPANT</th>
<th>EVENEMENT</th>
<th>DATE INSCRIPTION</th>
<th>STATUT INSCRIPTION</th>
<th>ACTIONS</th>
</tr>
</thead>
<tbody>
@foreach ($inscriptions as $item)
<tr>
<td>{{ $item->id }}</td>
<td>{{ $item->participants->nomPart }} {{ $item->participants->prenomPart }}</td>
<td>{{ $item->evenements->theme }}</td>
<td>{{ $item->dateInscription }}</td>
<td>{{ $item->statutInscription }}</td>
<td>
<a href="{{ url('admin/inscription/'.$item->id.'/edit') }}" class="btn btn-success">Modifier</a>
<a href="{{ url('admin/inscription/'.$item->id.'/delete') }}" class="btn btn-danger">Supprimer</a>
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