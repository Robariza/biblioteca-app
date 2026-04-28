<?php
include 'conexion.php';

$sql = "SELECT p.id_prestamo, c.nombre AS cliente, l.titulo AS libro, p.fecha_prestamo, p.fecha_devolucion, p.estado
        FROM prestamos p
        INNER JOIN clientes c ON p.id_cliente = c.id_cliente
        INNER JOIN libros l ON p.id_libro = l.id_libro";

$resultado = $conn->query($sql);

echo "<h1>Listado de préstamos</h1>";
echo "<table border='1'>
        <tr>
          <th>ID</th>
          <th>Cliente</th>
          <th>Libro</th>
          <th>Fecha préstamo</th>
          <th>Fecha devolución</th>
          <th>Estado</th>
        </tr>";

while ($fila = $resultado->fetch_assoc()) {
    echo "<tr>
            <td>{$fila['id_prestamo']}</td>
            <td>{$fila['cliente']}</td>
            <td>{$fila['libro']}</td>
            <td>{$fila['fecha_prestamo']}</td>
            <td>{$fila['fecha_devolucion']}</td>
            <td>{$fila['estado']}</td>
          </tr>";
}

echo "</table><br><a href='index.html'>Volver</a>";

$conn->close();
