<!DOCTYPE html>
<html>
<head>
    <title>Listado de Productos</title>
</head>
<body>

<h2>Productos registrados</h2>

<a href="/productos/create">Nuevo producto</a>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<table border="1">
    <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Precio</th>
        <th>Stock</th>
    </tr>

    @foreach($productos as $producto)
    <tr>
        <td>{{ $producto->id }}</td>
        <td>{{ $producto->codigo }}</td>
        <td>{{ $producto->nombre }}</td>
        <td>{{ $producto->categoria }}</td>
        <td>{{ $producto->precio }}</td>
        <td>{{ $producto->cantidad_stock }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>