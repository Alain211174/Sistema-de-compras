<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Proveedores y Productos</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

  <h1>Gestión de Empresa</h1>

  <!-- Formulario Proveedor -->
  <h2>Registrar Proveedor</h2>
  <form id="formProveedor">
    <label>NIF:</label>
    <input type="number" name="nif" required>

    <label>Nombre:</label>
    <input type="text" name="nombre" maxlength="40" required>

    <label>Dirección:</label>
    <input type="text" name="direccion" maxlength="60">

    <button type="submit">Registrar Proveedor</button>
  </form>

  <!-- Formulario Producto -->
  <h2>Registrar Producto</h2>
  <form id="formProducto">
    <label>Código:</label>
    <input type="number" name="codigo" required>

    <label>Nombre:</label>
    <input type="text" name="nombre" maxlength="40" required>

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" required>

    <label>Proveedor (NIF):</label>
    <select name="nif_proveedor" required>
      <option value="">Seleccione un proveedor</option>
      <?php
        $result = $conn->query("SELECT nif, nombre FROM proveedor");
        while ($row = $result->fetch_assoc()) {
          echo "<option value='{$row['nif']}'>{$row['nif']} - {$row['nombre']}</option>";
        }
      ?>
    </select>

    <button type="submit">Registrar Producto</button>
  </form>

<script>
// --- Registrar Proveedor ---
document.getElementById("formProveedor").addEventListener("submit", function(e) {
    e.preventDefault(); // Evita redirección
    let datos = new FormData(this);
    fetch("registrar_proveedor.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.text())
    .then(data => {
        alert(data);  // Muestra respuesta
        this.reset(); // Limpia formulario
    });
});

// --- Registrar Producto ---
document.getElementById("formProducto").addEventListener("submit", function(e) {
    e.preventDefault();
    let datos = new FormData(this);
    fetch("registrar_producto.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
        this.reset();
    });
});
</script>

</body>
</html>
