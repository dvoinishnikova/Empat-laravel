@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Add Product</h2>

    <form method="POST" action="/store">
        @csrf

        <input type="text" name="name" placeholder="Product Name"><br><br>
        <input type="number" name="price" placeholder="Price"><br><br>

        <button type="submit">Save</button>
    </form>
</div>

@endsection