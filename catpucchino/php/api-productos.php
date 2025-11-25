<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Acceso denegado']);
    exit;
}

require_once '../config.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            $stmt = $pdo->query("
                SELECT * FROM productos ORDER BY id_producto DESC
            ");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $pdo->prepare("
                INSERT INTO productos (nombre, descripcion, precio, calorias, destacado, imagen_url, id_categoria)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['nombre'],
                $data['descripcion'] ?? '',
                $data['precio'],
                $data['calorias'] ?? null,
                $data['destacado'] ?? 'ninguno',
                $data['imagen_url'] ?? '',
                $data['categoria']
            ]);
            echo json_encode(['success' => true]);
            break;

        case 'PUT':
            $id = $_GET['id'] ?? null;
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID requerido']);
                exit;
            }
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $pdo->prepare("
    INSERT INTO productos (nombre, descripcion, precio, calorias, destacado, imagen_url, id_categoria)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([
    $input['nombre'],
    $input['descripcion'] ?? '',
    $input['precio'],
    $input['calorias'] ?? null,
    $input['destacado'] ?? 'ninguno',
    $input['imagen_url'] ?? '',
    (int)$input['categoria'] // ← Convertir a entero
]);
            echo json_encode(['success' => true]);
            break;

        case 'DELETE':
            $id = $_GET['id'] ?? null;
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID requerido']);
                exit;
            }
            $stmt = $pdo->prepare("DELETE FROM productos WHERE id_producto = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>