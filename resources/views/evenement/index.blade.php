@extends('layout');

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">

            @if (session('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif

            <div class="card m-3 p-3">
                <a href="{{ url('dashboard') }}" class="btn btn-outline-success">MENU PRINCIPAL</a>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Liste des événements :
                        <a href="{{ url('admin/evenement/create') }}" class="btn btn-primary float-right">Ajouter un événement</a>
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-dark table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>EXPERT</th>
                                <th>THÈME</th>
                                <th>DATE DÉBUT</th>
                                <th>DATE FIN</th>
                                <th>DESCRIPTION</th>
                                <th>COÛT JOURNALIER</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($evenements as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ optional($item->experts)->nomExp }} {{ optional($item->experts)->prenomExp }}</td>
                                <td>{{ $item->theme }}</td>
                                <td>{{ $item->date_debut }}</td>
                                <td>{{ $item->date_fin }}</td>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->cout_journalier }}</td>
                                <td>
        <a href="{{ route('evenement.edit', $item->id) }}"
           class="btn btn-warning btn-sm">
           Modifier
        </a>       
        <form action="{{ route('evenement.destroy', $item->id) }}"
              method="POST"
              style="display:inline-block;"
              onsubmit="return confirm('Voulez-vous vraiment supprimer cet événement ?');">
        
            @csrf
            @method('DELETE')
        
            <button type="submit" class="btn btn-danger btn-sm">
                Supprimer
            </button>
        </form>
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