<?php
include 'conexion.php';

$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$categoria = $_POST['categoria'];

$sql = "INSERT INTO libros (titulo, autor, categoria, disponible) VALUES (?, ?, ?, 'si')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $titulo, $autor, $categoria);

if ($stmt->execute()) {
    echo "Libro registrado correctamente.<br><a href='index.html'>Volver</a>";
} else {
    echo "Error al registrar libro.";
}

$stmt->close();
$conn->close();
?>