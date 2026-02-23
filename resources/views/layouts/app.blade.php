<!DOCTYPE html>
<html>
<head>
    <title>Mini Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 20px;
        }

        h1 {
            color: #333;
        }

        nav a {
            text-decoration: none;
            margin-right: 10px;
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
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .expensive {
            color: red;
            font-weight: bold;
        }

        .cheap {
            color: green;
        }

        button {
            padding: 5px 10px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 4px;
        }

        button:hover {
            background-color: #004999;
        }

        input {
            padding: 5px;
            width: 200px;
        }
    </style>
</head>
<body>

<h1>🛒 Mini Shop</h1>

<nav>
    <a href="/">All Products</a>
    <a href="/create">Add Product</a>
</nav>

<hr>

@yield('content')

</body>
</html>