@extends('layouts.app')

@section('content')

<div class="container mt-5" style="max-width: 600px;">

    <h2 class="mb-4">Добавить планировку</h2>

    <form method="POST" action="/admin/store">
        @csrf

        <!-- Название -->
        <input 
            class="form-control mb-3" 
            name="title" 
            placeholder="Название"
        >

        <!-- Картинка -->
        <input 
            class="form-control mb-3" 
            name="image" 
            placeholder="Имя файла (example.jpg)"
        >

        <!-- Площадь -->
        <input 
            class="form-control mb-3" 
            name="area" 
            placeholder="Площадь (м²)"
        >

        <!-- Комнаты -->
        <input 
            class="form-control mb-3" 
            name="rooms" 
            placeholder="Количество комнат"
        >

        <!-- Тип -->
        <select class="form-control mb-3" name="type">
            <option value="">Выберите тип</option>
            <option value="квартира">Квартира</option>
            <option value="дом">Дом</option>
        </select>

        <!-- Описание -->
        <textarea 
            class="form-control mb-3" 
            name="description" 
            placeholder="Описание"
        ></textarea>

        <!-- Кнопка -->
        <button class="btn btn-dark w-100">
            Добавить
        </button>

    </form>

</div>

@endsection