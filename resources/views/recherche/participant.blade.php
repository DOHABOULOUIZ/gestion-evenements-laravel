@extends('layout');
@section('content')
<div id = "main" class = "container w-75 m-auto border boder-5 border-danger rounded" >
<div class="container">
<h1 class="text-center"><span class="text-danger">RECHERCHE</span> DES PARTICIPANTS</h1>
<hr>
<div class="card m-3 p-3">
<a href="{{ url('dashboard') }}"class="btn btn-outline-success">MENU PRINCIPAL</a>
</div>
<div class="row py-2">
<div class="col-md-6">
<div class="form-group w-100">
<form method="get" action="/participants/search">

<div class="input-group">
<input class="from-control" name="search" placeholder="Search ..." value="{{ isset($search) ? $search : ''}}">
<button type="submit" class="btn btn-primary">Filtrer</button>
</div>
</form>
</div>
</div>
<div class="col-md-6">
<a href="{{ url('/recherche/participants') }}" class="btn btn-warning float-right">AFFICHER TOUT</a>
</div>
</div>
<table class="table table-dark table-hover rounded">
<thead>
<tr>
<th scope="col">PARTICIPANT</th>
<th scope="col">EVENEMENT</th>
<th scope="col">DATE INSCRIPTION</th>
<th scope="col">STATUS INSCRIPTION</th>
</tr>
</thead>
<tbody>
@foreach ($inscriptions as $item)
<tr>
<th scope="row">{{ $item->participants->nomPart }} {{ $item->participants->prenomPart }}</th>
<td>{{ $item->evenements->theme }}</td>
<td>{{ $item->dateInscription }}</td>
<td>{{ $item->statutInscription }}</td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>
@endsection
