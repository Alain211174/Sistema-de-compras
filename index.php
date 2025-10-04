<?php
// Incluir archivo de conexión
include 'conexion.php';

// Procesar formularios
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Realizar compra directa
    if (isset($_POST['realizar_compra'])) {
        $dni_cliente = $_POST['dni_cliente'];
        $codigo_producto = $_POST['codigo_producto'];
        
        $sql = "INSERT INTO compras (dni_cliente, codigo_producto) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $dni_cliente, $codigo_producto);
        
        if ($stmt->execute()) {
            $mensaje_compra = "Compra realizada exitosamente";
        } else {
            $error_compra = "Error al realizar compra: " . $conn->error;
        }
    }
}

// Obtener datos para los selectores
$clientes = $conn->query("SELECT * FROM cliente ORDER BY nombre");
$productos = $conn->query("SELECT p.*, pr.nombre as proveedor_nombre FROM producto p LEFT JOIN proveedor pr ON p.nif_proveedor = pr.nif ORDER BY p.nombre");
$compras = $conn->query("SELECT c.dni_cliente, cl.nombre as cliente_nombre, c.codigo_producto, p.nombre as producto_nombre, p.precio 
                         FROM compras c 
                         JOIN cliente cl ON c.dni_cliente = cl.dni 
                         JOIN producto p ON c.codigo_producto = p.codigo");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Compras - Empresa</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Sistema de Compras - Empresa</h1>

    <!-- Sección de Realizar Compra -->
    <h2>Realizar Compra</h2>
    <?php if (isset($mensaje_compra)): ?>
        <div class="mensaje exito"><?php echo $mensaje_compra; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error_compra)): ?>
        <div class="mensaje error"><?php echo $error_compra; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <table>
            <tr>
                <td><label for="dni_cliente">Cliente:</label></td>
                <td>
                    <select name="dni_cliente" id="dni_cliente" required>
                        <option value="">Seleccione un cliente</option>
                        <?php 
                        // Reiniciar el puntero del resultado
                        $clientes->data_seek(0);
                        while($cliente = $clientes->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($cliente['dni']); ?>">
                                <?php echo htmlspecialchars($cliente['dni'] . " - " . $cliente['nombre']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="codigo_producto">Producto:</label></td>
                <td>
                    <select name="codigo_producto" id="codigo_producto" required>
                        <option value="">Seleccione un producto</option>
                        <?php 
                        // Reiniciar el puntero del resultado
                        $productos->data_seek(0);
                        while($producto = $productos->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($producto['codigo']); ?>">
                                <?php echo htmlspecialchars($producto['nombre'] . " - $" . $producto['precio']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <input type="submit" name="realizar_compra" value="Realizar Compra">
                </td>
            </tr>
        </table>
    </form>

    <!-- Historial de Compras -->
    <h2>Historial de Compras</h2>
    <?php if ($compras->num_rows > 0): ?>
        <table>
            <tr>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Precio</th>
            </tr>
            <?php 
            // Reiniciar el puntero del resultado para el historial
            $compras->data_seek(0);
            while($compra = $compras->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($compra['cliente_nombre']); ?></td>
                <td><?php echo htmlspecialchars($compra['producto_nombre']); ?></td>
                <td>$<?php echo htmlspecialchars($compra['precio']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No hay compras registradas.</p>
    <?php endif; ?>

</body>
</html>

<?php
// Cerrar conexión
$conn->close();
?>