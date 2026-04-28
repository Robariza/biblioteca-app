<?php
include 'conexion.php';

$id_cliente = $_POST['id_cliente'];
$id_libro = $_POST['id_libro'];
$fecha_prestamo = $_POST['fecha_prestamo'];

$verificar = "SELECT disponible FROM libros WHERE id_libro = ?";
$stmt_ver = $conn->prepare($verificar);
$stmt_ver->bind_param("i", $id_libro);
$stmt_ver->execute();
$res = $stmt_ver->get_result();

if ($res->num_rows > 0) {
    $fila = $res->fetch_assoc();
    if ($fila['disponible'] == 'si') {
        $sql = "INSERT INTO prestamos (id_cliente, id_libro, fecha_prestamo, estado) VALUES (?, ?, ?, 'prestado')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iis", $id_cliente, $id_libro, $fecha_prestamo);

        if ($stmt->execute()) {
            $update = "UPDATE libros SET disponible = 'no' WHERE id_libro = ?";
            $stmt_up = $conn->prepare($update);
            $stmt_up->bind_param("i", $id_libro);
            $stmt_up->execute();

            echo "Préstamo registrado correctamente.<br><a href='index.html'>Volver</a>";
        } else {
            echo "Error al registrar préstamo.";
        }
    } else {
        echo "El libro no está disponible.<br><a href='index.html'>Volver</a>";
    }
} else {
    echo "Libro no encontrado.<br><a href='index.html'>Volver</a>";
}

$conn->close();
