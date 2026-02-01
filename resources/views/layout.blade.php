<!DOCTYPE html>
<html>
<head>
<title>Advanced Events Solutions</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
<style type="text/css">
@import url(https://fonts.googleapis.com/css?family=Raleway:300,400,600);
body{
margin: 0;
font-size: .9rem;
font-weight: 400;
line-height: 1.6;
color: #212529;
text-align: left;
background-color: #f5f8fa;
}

.navbar-laravel{
box-shadow: 0 2px 4px rgba(0,0,0,.04);
}
.navbar-brand , .nav-link, .my-form, .login-form{
font-family: Raleway, sans-serif;
}
.my-form{
padding-top: 1.5rem;
padding-bottom: 1.5rem;
}
.my-form .row{
margin-left: 0;
margin-right: 0;
}
.login-form{
padding-top: 1.5rem;
padding-bottom: 1.5rem;
}
.login-form .row{
margin-left: 0;
margin-right: 0;
}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light navbar-laravel">
<div class="container">
<a class="navbar-brand" href="/">
<img class="border border-5 border-primary rounded"
src="{{ asset('images/image1.jpg')}}"
Page 34 / 88
alt="Advanced Events Solutions"
width="100px"/>
</a>
<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-
expanded="false" aria-label="Toggle navigation">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarSupportedContent">
<ul class="navbar-nav ml-auto h2">
{{-- Authentication Links (guard routes to avoid RouteNotFoundException) --}}
@if (Route::has('login'))
	@auth
			<li class="nav-item mx-3 bg-warning rounded">
				<a class="nav-link" href="{{ url('dashboard') }}">Home</a>
			</li>
	@else
		<li class="nav-item mx-3 bg-warning rounded">
			{{-- safe: only call route('login') if it exists --}}
			<a class="nav-link" href="{{ Route::has('login') ? route('login') : url('/') }}">Login</a>
		</li>
		@if (Route::has('register'))
			<li class="nav-item mx-3 bg-warning rounded">
				<a class="nav-link" href="{{ route('register') }}">Register</a>
			</li>
		@endif
	@endauth
@endif
</ul>
</div>
</div>
</nav>
@yield('content')
</body>
</html>