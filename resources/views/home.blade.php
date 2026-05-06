@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4 text-center">Планировки квартир и домов</h2>

    <!-- ФИЛЬТРЫ -->
    <div class="text-center mb-4">

        <a href="/" class="btn btn-sm {{ request()->hasAny(['rooms','type','area']) ? 'btn-outline-dark' : 'btn-dark' }}">Все</a>

        <!-- комнаты -->
        <a href="/?rooms=1" class="btn btn-sm {{ request('rooms') == 1 ? 'btn-dark' : 'btn-outline-dark' }}">1 комната</a>
        <a href="/?rooms=2" class="btn btn-sm {{ request('rooms') == 2 ? 'btn-dark' : 'btn-outline-dark' }}">2 комнаты</a>
        <a href="/?rooms=3" class="btn btn-sm {{ request('rooms') == 3 ? 'btn-dark' : 'btn-outline-dark' }}">3 комнаты</a>

        <!-- тип -->
        <a href="/?type=квартира" class="btn btn-sm {{ request('type') == 'квартира' ? 'btn-dark' : 'btn-outline-dark' }}">Квартиры</a>
        <a href="/?type=дом" class="btn btn-sm {{ request('type') == 'дом' ? 'btn-dark' : 'btn-outline-dark' }}">Дома</a>

        <!-- площадь -->
        <a href="/?area=small" class="btn btn-sm {{ request('area') == 'small' ? 'btn-dark' : 'btn-outline-dark' }}">до 50 м²</a>
        <a href="/?area=medium" class="btn btn-sm {{ request('area') == 'medium' ? 'btn-dark' : 'btn-outline-dark' }}">50–100 м²</a>
        <a href="/?area=large" class="btn btn-sm {{ request('area') == 'large' ? 'btn-dark' : 'btn-outline-dark' }}">100+ м²</a>

    </div>

    <!-- СЕТКА -->
    <div class="row">

        @foreach($interiors as $item)
            <div class="col-md-4 mb-4">

                <div class="card">

                    <a href="/interior/{{ $item->id }}">
                        <img src="{{ asset('images/'.$item->image) }}">
                    </a>

                    <div class="p-3">

                        <h5>{{ $item->title }}</h5>

                        <p>
                            {{ $item->area }} м² • {{ $item->rooms }} комн.
                        </p>

                        <small>{{ $item->type }}</small>

                        @auth
                        <form method="POST" action="/cart/add/{{ $item->id }}">
                            @csrf
                            <button class="btn btn-sm btn-dark mt-2 w-100">
                                Сохранить
                            </button>
                        </form>
                        @endauth

                    </div>

                </div>

            </div>
        @endforeach

    </div>

</div>

@endsection