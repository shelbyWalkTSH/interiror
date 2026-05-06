@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h2>{{ $interior->title }}</h2>

    <img src="{{ asset('images/'.$interior->image) }}" class="w-100 mb-3">

    <p>{{ $interior->area }} м² • {{ $interior->rooms }} комнат</p>

    <p>{{ $interior->description }}</p>

</div>

@endsection