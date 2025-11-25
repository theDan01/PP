<?php
session_start();

// 🔒 Requiere que el usuario esté logueado como ADMIN
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Obtener el nombre del administrador
$admin_name = $_SESSION['admin_name'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Catpuchino’s</title>
    <link rel="icon" href="../imagenes/logoGato.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f9f9f9, #d4e9e2);
            color: #2b2b2b;
            line-height: 1.6;
        }
        .admin-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        header {
            text-align: center;
            margin-bottom: 40px;
        }
        header img {
            width: 80px;
            height: 80px;
            margin-bottom: 15px;
        }
        header h1 {
            font-size: 32px;
            color: #006241;
            margin-bottom: 10px;
        }
        .welcome {
            font-size: 18px;
            color: #666;
            margin-bottom: 20px;
        }
        .dashboard {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        .dashboard h2 {
            color: #1e3932;
            margin-bottom: 20px;
            font-size: 24px;
        }
        .admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .action-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e9ecef;
        }
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .action-card i {
            font-size: 32px;
            color: #006241;
            margin-bottom: 15px;
        }
        .action-card h3 {
            margin-bottom: 10px;
            color: #1e3932;
        }
        .action-card a {
            display: inline-block;
            background: #006241;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.3s;
        }
        .action-card a:hover {
            background: #004d33;
        }
        .logout-section {
            text-align: center;
            padding: 20px;
            background: #fff9f9;
            border-radius: 12px;
            border: 1px solid #ffe0e0;
        }
        .logout-section a {
            color: #e74c3c;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .logout-section a:hover {
            text-decoration: underline;
        }
        footer {
            text-align: center;
            margin-top: 40px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <header>
            <img src="../imagenes/logo.ico" alt="Catpuchino's">
            <h1>Panel de Administración</h1>
            <p class="welcome">Hola, <strong><?= htmlspecialchars($admin_name) ?></strong> 👋</p>
        </header>

        <main>
            <div class="dashboard">
                <h2>Acciones Disponibles</h2>
                <div class="admin-actions">
                    <div class="action-card">
                        <i class="fas fa-user-plus"></i>
                        <h3>Registrar Admin</h3>
                        <p>Crea nuevas cuentas de administrador</p>
                        <a href="admin-register.php">Registrar</a>
                    </div>
                    <div class="action-card">
                        <i class="fas fa-coffee"></i>
                        <h3>Gestionar Productos</h3>
                        <p>Agrega, edita o elimina productos del menú</p>
                        <a href="../php/productos.php">Ir al menú</a>
                    </div>
                    <div class="action-card">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>Pedidos</h3>
                        <p>Revisa y gestiona los pedidos recientes</p>
                        <a href="pedidos.php">Ver pedidos</a>
                    </div>
                </div>
            </div>

            <div class="logout-section">
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </main>

        <footer>
            <p>&copy; 2023 Catpuchino’s. Todos los derechos reservados.</p>
        </footer>
    </div>
</body>
</html>