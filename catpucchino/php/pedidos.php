<?php
require_once 'auth.php';
header('Content-Type: application/json');
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);

try {
    switch ($method) {
        case 'GET':
            $stmt = $pdo->query("
                SELECT p.id_pedido, p.fecha_pedido, p.metodo_pago, p.estado, p.total,
                       c.nombre_completo AS cliente
                FROM pedidos p
                JOIN clientes c ON p.id_cliente = c.id_cliente
                ORDER BY p.fecha_pedido DESC
                LIMIT 20
            ");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;

        case 'PUT':
            $id = $_GET['id'] ?? null;
            $nuevo_estado = $data['estado'] ?? null;

            if (!$id || !$nuevo_estado) {
                http_response_code(400);
                echo json_encode(['error' => 'ID y estado requeridos']);
                exit;
            }

            $stmt = $pdo->prepare("UPDATE pedidos SET estado = :estado WHERE id_pedido = :id");
            $stmt->execute([':estado' => $nuevo_estado, ':id' => $id]);
            echo json_encode(['success' => true]);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor']);
}
?>