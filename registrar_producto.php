<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $nif_proveedor = $_POST['nif_proveedor'];

    $sql = "INSERT INTO producto (codigo, nombre, precio, nif_proveedor) 
            VALUES ('$codigo', '$nombre', '$precio', '$nif_proveedor')";

    if ($conn->query($sql) === TRUE) {
        echo "Producto registrado correctamente";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
