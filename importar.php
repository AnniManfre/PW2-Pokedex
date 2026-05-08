<?php
include_once("config/conexion.php");

// 1. Pedimos los 151 pokemones
$url = "https://pokeapi.co/api/v2/pokemon?limit=151";
$response = file_get_contents($url);
$data = json_decode($response, true);

foreach ($data['results'] as $index => $pokemon) {
    $nombre = ucfirst($pokemon['name']);
    $numero = $index + 1;
    
    $detalle_url = $pokemon['url'];
    $detalle_res = file_get_contents($detalle_url);
    $detalle_data = json_decode($detalle_res, true);
    
    // Imagen principal (Artwork oficial)
    $imagen = $detalle_data['sprites']['other']['official-artwork']['front_default'];
    
    // Sacamos el nombre del tipo (fuego, agua, etc.)
    $tipo_nombre = $detalle_data['types'][0]['type']['name'];

    // URL de un repositorio de GitHub que tiene los iconos de los tipos listos
    // Nota: Usamos iconos en formato SVG para que no pesen nada y se vean pro.
    $tipo_imagen = "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/$tipo_nombre.svg";

    $descripcion = "Un pokemon importado directamente de la región de Kanto.";

    $sql = "INSERT INTO pokemones (numero, nombre, tipo_imagen, imagen, descripcion) 
            VALUES ('$numero', '$nombre', '$tipo_imagen', '$imagen', '$descripcion')";
    
    mysqli_query($conn, $sql);
    echo "Cargado: $nombre <br>";
}

echo "<h3>¡Base de datos limpia y actualizada!</h3>";
?>