<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nif = $_POST['nif'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];

    $sql = "INSERT INTO proveedor (nif, nombre, direccion) 
            VALUES ('$nif', '$nombre', '$direccion')";

    if ($conn->query($sql) === TRUE) {
        echo "Proveedor registrado correctamente";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
