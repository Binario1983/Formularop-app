<?php
$conn = new mysqli("localhost", "usuario", "clave", "pacientes_db");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$apellido = htmlspecialchars(trim($_GET['apellido']), ENT_QUOTES, 'UTF-8');
$stmt = $conn->prepare("SELECT rut, nombres, apellidos FROM pacientes WHERE apellidos LIKE CONCAT('%', ?, '%')");
$stmt->bind_param("s", $apellido);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>Resultados:</h2>";
while ($row = $result->fetch_assoc()) {
    echo "<p>{$row['nombres']} {$row['apellidos']} - RUT: {$row['rut']}</p>";
}

$stmt->close();
$conn->close();
?>