@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h2 class="mb-4">Админка</h2>

    <a href="/admin/create" class="btn btn-dark mb-4">Добавить</a>

    <div class="row">
        @foreach($interiors as $item)
            <div class="col-md-4 mb-4">

                <div class="card">

                    <!-- КАРТИНКА -->
                    <img src="{{ asset('images/'.$item->image) }}" style="height: 220px; object-fit: cover;">

                    <div class="p-3">

                        <h5>{{ $item->title }}</h5>

                        <p class="mb-1">
                            {{ $item->area }} м² • {{ $item->rooms }} комн.
                        </p>

                        <small>{{ $item->type }}</small>

                        <!-- КНОПКИ -->
                        <div class="d-flex gap-2 mt-3">

                            <a href="/admin/edit/{{ $item->id }}" 
                               class="btn btn-sm btn-outline-dark w-50">
                                Редактировать
                            </a>

                            <form method="POST" action="/admin/delete/{{ $item->id }}" class="w-50">
                                @csrf
                                <button class="btn btn-sm btn-danger w-100">
                                    Удалить
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            </div>
        @endforeach
    </div>

</div>

@endsection