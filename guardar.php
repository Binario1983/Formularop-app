<?php
$conn = new mysqli("localhost", "usuario", "clave", "pacientes_db");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

function limpiar($dato)
{
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

$rut = limpiar($_POST['rut']);
$nombres = limpiar($_POST['nombres']);
$apellidos = limpiar($_POST['apellidos']);
$fecha = limpiar($_POST['fecha_nacimiento']);
$direccion = limpiar($_POST['direccion']);
$ciudad = limpiar($_POST['ciudad']);
$telefono = limpiar($_POST['telefono']);
$email = limpiar($_POST['email']);
$estado = limpiar($_POST['estado_civil']);
$comentarios = isset($_POST['comentarios']) ? limpiar($_POST['comentarios']) : null;

$stmt = $conn->prepare("INSERT INTO pacientes (rut, nombres, apellidos, fecha_nacimiento, direccion, ciudad, telefono, email, estado_civil, comentarios) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssss", $rut, $nombres, $apellidos, $fecha, $direccion, $ciudad, $telefono, $email, $estado, $comentarios);

if ($stmt->execute()) {
    echo "<script>alert('Datos guardados correctamente'); window.location.href='index.html';</script>";
} else {
    echo "<script>alert('Error al guardar los datos'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>