@extends('layouts.app')

@section('content')
<div class="card">
    <h2>{{ $product->name }}</h2>
    <p>Категорія: {{ $product->category->name }}</p>
    <p>Теги: {{ $product->tags->pluck('name')->join(', ') }}</p>
    <p class="{{ $product->price > 15000 ? 'expensive' : 'cheap' }}">Ціна: {{ $product->price }} грн</p>
    <p>
        <strong>Опис:</strong> {{ $product->description }}
    </p>
    <a href="{{ route('item.index') }}">← Назад</a>
</div>
@endsection