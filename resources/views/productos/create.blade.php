<!DOCTYPE html>
<html>
<head>
    <title>Registrar Producto</title>
</head>
<body>

<h2>Registrar Producto</h2>

@if($errors->any())
    <div style="color:red;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="/productos" method="POST">
    @csrf

    <label>Código:</label><br>
    <input type="text" name="codigo"><br><br>

    <label>Nombre:</label><br>
    <input type="text" name="nombre"><br><br>

    <label>Categoría:</label><br>
    <input type="text" name="categoria"><br><br>

    <label>Precio:</label><br>
    <input type="number" step="0.01" name="precio"><br><br>

    <label>Stock:</label><br>
    <input type="number" name="cantidad_stock"><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="/productos">Ver productos</a>

</body>
</html>