@extends('layouts.app')

@section('content')

<div class="container mt-5" style="max-width:400px">

<h3>Вход</h3>

<form method="POST" action="/login">
@csrf

<input class="form-control mb-2" name="email" placeholder="Email">
<input class="form-control mb-2" type="password" name="password" placeholder="Пароль">

<button class="btn btn-dark w-100">Войти</button>

</form>

</div>

@endsection