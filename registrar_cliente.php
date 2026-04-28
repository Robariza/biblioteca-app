<?php
include 'conexion.php';

$nombre = $_POST['nombre'];
$documento = $_POST['documento'];
$telefono = $_POST['telefono'];

$sql = "INSERT INTO clientes (nombre, documento, telefono) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nombre, $documento, $telefono);

if ($stmt->execute()) {
    echo "Cliente registrado correctamente.<br><a href='index.html'>Volver</a>";
} else {
    echo "Error al registrar cliente.";
}

$stmt->close();
$conn->close();
?>