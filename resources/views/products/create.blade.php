@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Додати продукт</h2>
    <form method="POST" action="{{ route('item.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Назва продукту"><br><br>
        <input type="number" name="price" placeholder="Ціна"><br><br>
        <select name="category_id">
            @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select><br><br>
        <select name="tags[]" multiple>
            @foreach($tags as $tag)
            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
            @endforeach
        </select><br><br>
        <button type="submit">Зберегти</button>
    </form>
</div>
@endsection