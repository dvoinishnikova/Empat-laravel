@extends('layouts.app')

@section('content')

<h2>Product List</h2>


@if(session('success'))
    <div class="card" style="background-color: #d4edda; color: #155724;">
        {{ session('success') }}
    </div>
@endif

@if(count($items) > 0)

    @foreach($items as $item)
        <div class="card">
            <h3>{{ $item['name'] }}</h3>

            <p class="{{ $item['price'] > 15000 ? 'expensive' : 'cheap' }}">
                Price: {{ $item['price'] }} грн
            </p>

            <a href="/item/{{ $item['id'] }}">View details</a>
        </div>
    @endforeach

@else
    <p>No products found</p>
@endif

@endsection