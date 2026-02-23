@extends('layouts.app')

@section('content')

@if($item)

    <div class="card">
        <h2>{{ $item['name'] }}</h2>

        <p>
            Price:
            @if($item['price'] > 15000)
                <span class="expensive">{{ $item['price'] }} грн</span>
            @else
                <span class="cheap">{{ $item['price'] }} грн</span>
            @endif
        </p>

        <a href="/">← Back</a>
    </div>

@else
    <p>Product not found</p>
@endif

@endsection