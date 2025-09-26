<h1>Nuevo Producto</h1>
<form action="<?= BASE_URL ?>/productos/guardar" method="POST">
    Nombre: <input name="nombre"><br>
    Precio: <input name="precio"><br>
    Stock: <input name= "stock"><br>
    Categoria: <input name= "categoria"><br>
    CodigoBarra: <input name= "codigobarra"><br>
    <button type="submit">Guardar</button>
</form>
