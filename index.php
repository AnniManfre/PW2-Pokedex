<?php
include_once("config/conexion.php");

// Lógica de búsqueda
$busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : '';

if ($busqueda != '') {
    $sql = "SELECT * FROM pokemones WHERE nombre LIKE '%$busqueda%' OR numero = '$busqueda'";
} else {
    $sql = "SELECT * FROM pokemones";
}

$resultado = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pokédex - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand">Pokédex Online</span>
        <a href="login.php" class="btn btn-outline-light">Admin Login</a>
    </div>
</nav>

<div class="container">
    <form action="index.php" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="buscar" class="form-control" placeholder="Ingrese el nombre o número de pokémon">
            <button class="btn btn-primary" type="submit">¿Quién es este pokemon?</button>
        </div>
    </form>

    <?php if(mysqli_num_rows($resultado) == 0): ?>
        <div class="alert alert-danger">Pokémon no encontrado. Mostrando todos:</div>
        <?php 
            $sql = "SELECT * FROM pokemones";
            $resultado = mysqli_query($conn, $sql);
        ?>
    <?php endif; ?>

    <table class="table table-hover bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Imagen</th>
                <th>Tipo</th>
                <th>Número</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            <?php while($pkm = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><img src="<?php echo $pkm['imagen']; ?>" width="50"></td>
                <td><img src="<?php echo $pkm['tipo_imagen']; ?>" width="80"></td>
                <td><?php echo $pkm['numero']; ?></td>
                <td><a href="detalle.php?id=<?php echo $pkm['id']; ?>"><?php echo $pkm['nombre']; ?></a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>