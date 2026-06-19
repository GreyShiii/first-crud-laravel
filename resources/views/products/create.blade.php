<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>Add New Product</h2>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Product Name"><br>
        <input type="text" name="description" placeholder="Product Description"><br>
        <input type="number" step="0.01" name="price" placeholder="Product Price"><br>
        <button type="submit">Save Product</button>
        <a href="{{ route('products.index') }}">Cancel</a>
    </form>
</body>
</html>
