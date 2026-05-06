@extends('layouts.app')

@section('content')

<div class="container mt-5" style="max-width: 400px;">

    <h3 class="mb-3 text-center">Регистрация</h3>

    <form method="POST" action="/register">
        @csrf

        <input 
            class="form-control mb-2" 
            name="name" 
            placeholder="Имя" 
            value="{{ old('name') }}"
        >

        <input 
            class="form-control mb-2" 
            name="email" 
            placeholder="Email" 
            value="{{ old('email') }}"
        >

        <input 
            class="form-control mb-2" 
            type="password" 
            name="password" 
            placeholder="Пароль"
        >

        <input 
            class="form-control mb-3" 
            type="password" 
            name="password_confirmation" 
            placeholder="Подтвердите пароль"
        >

        <button class="btn btn-dark w-100">
            Зарегистрироваться
        </button>

    </form>

</div>

@endsection