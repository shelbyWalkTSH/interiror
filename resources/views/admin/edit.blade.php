@extends('layouts.app')

@section('content')

<div class="container mt-5" style="max-width: 600px;">

    <h2 class="mb-4">Редактирование</h2>

   

    <form method="POST" action="/admin/update/{{ $interior->id }}">
        @csrf

        <!-- Название -->
        <input 
            class="form-control mb-3" 
            name="title" 
            placeholder="Название"
            value="{{ $interior->title }}"
        >

        <!-- Картинка -->
        <input 
            class="form-control mb-3" 
            name="image" 
            placeholder="Имя файла (example.jpg)"
            value="{{ $interior->image }}"
        >

        <!-- Площадь -->
        <input 
            class="form-control mb-3" 
            name="area" 
            placeholder="Площадь"
            value="{{ $interior->area }}"
        >

        <!-- Комнаты -->
        <input 
            class="form-control mb-3" 
            name="rooms" 
            placeholder="Количество комнат"
            value="{{ $interior->rooms }}"
        >

        <!-- Тип -->
        <select class="form-control mb-3" name="type">
            <option value="квартира" {{ $interior->type == 'квартира' ? 'selected' : '' }}>
                Квартира
            </option>
            <option value="дом" {{ $interior->type == 'дом' ? 'selected' : '' }}>
                Дом
            </option>
        </select>

        <!-- Описание -->
        <textarea 
            class="form-control mb-3" 
            name="description" 
            placeholder="Описание"
        >{{ $interior->description }}</textarea>

        <button class="btn btn-dark w-100">
            Сохранить
        </button>

    </form>

</div>

@endsection