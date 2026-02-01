@extends('layout')

@section('content')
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
.navbar-brand , .nav-link, .my-form, .login-form{
font-family: Raleway, sans-serif;
}
.my-form{
padding-top: 1.5rem;
}
</style>

<div class="container text-center mt-4">
    <img src="{{ asset('images/image2.jpg') }}" alt="Image 2"
         class="img-fluid rounded border border-5 border-primary">
</div>
<p style="color:red;">IMAGE TEST</p>

<div class="container text-center mt-4">
    <img class="border border-5 border-primary rounded"
         src="{{ asset('images/image1.jpg') }}"
         width="1000"
         height="600"/>
</div>

@endsection
