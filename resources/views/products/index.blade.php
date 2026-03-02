@extends('layouts.app')

@section('content')
@if(session('success'))
<div style="background:#d4edda;color:#155724;padding:10px;margin-bottom:15px;">
    {{ session('success') }}
</div>
@endif

@foreach($products as $product)
<div class="card">
    <h3>{{ $product->name }}</h3>
    <p>Категорія: {{ $product->category->name }}</p>
    <p>Теги: {{ $product->tags->pluck('name')->join(', ') }}</p>
    <p class="{{ $product->price > 15000 ? 'expensive' : 'cheap' }}">Ціна: {{ $product->price }} грн</p>
    <a href="{{ route('item.show', $product->id) }}">Деталі</a>
</div>
@endforeach
@endsection