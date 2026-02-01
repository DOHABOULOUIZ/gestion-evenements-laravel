@extends('layout')
@section('content')
<div class="container">
<div class="row justify-content-center">
<div class="col-md-11">
<div class="card border border-5 border-danger">
<div class="card-header bg-info">{{ __('Dashboard') }}</div>
<div class="card-body">
@if (session('success'))
<div class="alert alert-success" role="alert">
{{ session('success') }}
</div>
@endif
<div class="bg-secondary text-light">You are Logged In</div>
<div class="container">
<div class="row m-3 p-3">
<div class="col-4 border border-5 border-danger rounded">
<ul class="nav flex-column p-3 h3">
<li class="nav-item rounded">
<a class="nav-link active" href="{{ url('admin/expert')}}">Experts</a>
</li>
<li class="nav-item">
	<a class="nav-link" href="{{ route('evenement.index') }}">Evénements</a>
</li>
<li class="nav-item">
	<a class="nav-link" href="{{ route('atelier.index') }}">Ateliers</a>
</li>
<li class="nav-item">
	<a class="nav-link" href="{{ route('participant.index') }}">Participants</a>

</li>
<li class="nav-item">
<a class="nav-link" href="{{ url('admin/inscription') }}">Inscriptions</a>
</li>
<li class="nav-item">
<a class="nav-link" href="{{ url('/recherche/evenements') }}">Recherche Evénements</a>
</li>
<li class="nav-item">
<a class="nav-link" href="{{ url('recherche/participants') }}">Recherche Participants</a>

</li>
</ul>
</div>
<div class="col-8 border border-5 border-danger rounded">
<img src="{{ asset('images/image2.jpg') }}"
	alt="Advanced Events Solutions"
	class="img-fluid rounded m-auto" />
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
@endsection