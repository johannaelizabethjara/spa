@extends('layouts.app')

@section('content')
<div class="container">
    <div class="image-carousel">
        <div class="carousel-container">
            @foreach($images as $image)
                <img src="{{ asset('storage/' . $image) }}" alt="Imagen" class="carousel-image">
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/carousel.css') }}">
@endsection

@section('scripts')
<script src="{{ asset('js/carousel.js') }}"></script>
@endsection