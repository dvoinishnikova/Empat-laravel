<!DOCTYPE html>
<html>

<head>
    <title>Programmer Shop</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
            background: #f2f2f2;
        }

        nav a {
            margin-right: 10px;
            text-decoration: none;
            color: #0066cc;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .card {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .expensive {
            color: red;
            font-weight: bold;
        }

        .cheap {
            color: green;
        }
    </style>
</head>

<body>
    <h1>🛒 Programmer Shop</h1>
    <nav>
        <a href="{{ route('item.index') }}">Усі продукти</a>
        <a href="{{ route('item.create') }}">Додати продукт</a>
    </nav>
    <hr>
    @yield('content')
</body>

</html>