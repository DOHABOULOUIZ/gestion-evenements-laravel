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
<h4>Liste des experts :
<a href="{{ url('admin/expert/create') }}" class="btn btn-primary float-right">Ajouter un expert</a>
</h4>
</div>
<div class="card-body">
<table class="table table-dark table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>NOM</th>
            <th>PRENOM</th>
            <th>TELEPHONE</th>
            <th>SPECIALITE</th>
            <th>EMAIL</th>
            <th>ACTIONS</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($experts as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->nomExp }}</td>
            <td>{{ $item->prenomExp }}</td>
            <td>{{ $item->telExp }}</td>
            <td>{{ $item->specialiteExp }}</td>
            <td>{{ $item->emailExp }}</td>
            <td>
                <a href="{{ url('admin/expert/'.$item->id.'/edit') }}" class="btn btn-success">Modifier</a>
                <a href="{{ url('admin/expert/'.$item->id.'/delete') }}" class="btn btn-danger">Supprimer</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>