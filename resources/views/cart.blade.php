@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h2 class="mb-4 text-center">Сохранённые планировки</h2>

    @if($items->isEmpty())
        <p class="text-center">Пока ничего нет</p>
    @else

    <div class="row">
        @foreach($items as $item)
            <div class="col-md-4 mb-4">

                <div class="card">
                    <img src="{{ asset('images/'.$item->image) }}">

                    <div class="p-3">
                        <h5>{{ $item->title }}</h5>
                        <p>{{ $item->area }} м² • {{ $item->rooms }} комн.</p>
                        <small>{{ $item->type }}</small>
                    </div>
                </div>

            </div>
        @endforeach
    </div>

    @endif

</div>

@endsection