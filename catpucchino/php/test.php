<?php
require_once 'config.php';
echo "Conexión exitosa. Productos en la base de datos:<br>";
$stmt = $pdo->query("SELECT nombre FROM productos");
while ($row = $stmt->fetch()) {
    echo "- " . $row['nombre'] . "<br>";
}
?>