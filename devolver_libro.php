<?php
include 'conexion.php';

$id_prestamo = $_POST['id_prestamo'];
$fecha_devolucion = $_POST['fecha_devolucion'];

$buscar = "SELECT id_libro FROM prestamos WHERE id_prestamo = ?";
$stmt_buscar = $conn->prepare($buscar);
$stmt_buscar->bind_param("i", $id_prestamo);
$stmt_buscar->execute();
$res = $stmt_buscar->get_result();

if ($res->num_rows > 0) {
    $fila = $res->fetch_assoc();
    $id_libro = $fila['id_libro'];

    $sql = "UPDATE prestamos SET fecha_devolucion = ?, estado = 'devuelto' WHERE id_prestamo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $fecha_devolucion, $id_prestamo);

    if ($stmt->execute()) {
        $update = "UPDATE libros SET disponible = 'si' WHERE id_libro = ?";
        $stmt2 = $conn->prepare($update);
        $stmt2->bind_param("i", $id_libro);
        $stmt2->execute();

        echo "Devolución registrada correctamente.<br><a href='index.html'>Volver</a>";
    } else {
        echo "Error al registrar devolución.";
    }
} else {
    echo "Préstamo no encontrado.<br><a href='index.html'>Volver</a>";
}

$conn->close();
?>