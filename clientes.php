<?php
// Incluir archivo de conexión
include 'conexion.php';

// Procesar formularios
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Registrar nuevo cliente
    if (isset($_POST['registrar_cliente'])) {
        $dni = $_POST['dni'];
        $nombre = $_POST['nombre'];
        $fecha_nac = $_POST['fecha_nac'];
        $tfno = $_POST['tfno'];
        
        $sql = "INSERT INTO cliente (dni, nombre, fecha_nac, tfno) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $dni, $nombre, $fecha_nac, $tfno);
        
        if ($stmt->execute()) {
            $mensaje_cliente = "Cliente registrado exitosamente";
        } else {
            $error_cliente = "Error al registrar cliente: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Clientes</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Sistema de Gestión de Clientes</h1>

    <!-- Sección de Registro de Clientes -->
    <h2>Registro de Clientes</h2>
    <?php if (isset($mensaje_cliente)): ?>
        <div class="mensaje exito"><?php echo $mensaje_cliente; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error_cliente)): ?>
        <div class="mensaje error"><?php echo $error_cliente; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <table>
            <tr>
                <td><label for="dni">DNI:</label></td>
                <td><input type="number" id="dni" name="dni" required></td>
            </tr>
            <tr>
                <td><label for="nombre">Nombre:</label></td>
                <td><input type="text" id="nombre" name="nombre" required></td>
            </tr>
            <tr>
                <td><label for="fecha_nac">Fecha de Nacimiento:</label></td>
                <td><input type="date" id="fecha_nac" name="fecha_nac" required></td>
            </tr>
            <tr>
                <td><label for="tfno">Teléfono:</label></td>
                <td><input type="text" id="tfno" name="tfno" required></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <input type="submit" name="registrar_cliente" value="Registrar Cliente">
                </td>
            </tr>
        </table>
    </form>

    <!-- Lista de Clientes Registrados -->
    <h2>Clientes Registrados</h2>
    <?php
    $clientes_lista = $conn->query("SELECT * FROM cliente ORDER BY nombre");
    if ($clientes_lista->num_rows > 0): ?>
        <table>
            <tr>
                <th>DNI</th>
                <th>Nombre</th>
                <th>Fecha Nacimiento</th>
                <th>Teléfono</th>
            </tr>
            <?php while($cliente = $clientes_lista->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($cliente['dni']); ?></td>
                <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                <td><?php echo htmlspecialchars($cliente['fecha_nac']); ?></td>
                <td><?php echo htmlspecialchars($cliente['tfno']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No hay clientes registrados.</p>
    <?php endif; ?>
    
</body>
</html>

<?php
// Cerrar conexión
if (isset($conn)) {
    $conn->close();
}