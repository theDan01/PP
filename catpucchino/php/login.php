<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();    

// Redirigir si ya hay sesión activa
if (isset($_SESSION['admin_id'])) {
    header('Location: admin-panel.php');
    exit;
} elseif (isset($_SESSION['cliente_id'])) {
    header('Location: menu.php');
    exit;
}

require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Por favor, ingresa tu correo y contraseña.";
    } else {
        try {
            // 1. Buscar en la tabla de administradores
            $stmt = $pdo->prepare("SELECT id_admin, username, password_hash, nombre_completo FROM admins WHERE email = ?");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                // ✅ Es administrador
                $_SESSION['admin_id'] = $admin['id_admin'];
                $_SESSION['admin_name'] = $admin['nombre_completo'];
                $_SESSION['admin_username'] = $admin['username'];
                session_regenerate_id(true);
                header('Location: admin-panel.php');
                exit;
            } else {
                // 2. Buscar en la tabla de clientes
                $stmt = $pdo->prepare("SELECT id_cliente, email, password_hash, nombre_completo FROM clientes WHERE email = ?");
                $stmt->execute([$email]);
                $cliente = $stmt->fetch();

                if ($cliente && password_verify($password, $cliente['password_hash'])) {
                    // ✅ Es cliente
                    $_SESSION['cliente_id'] = $cliente['id_cliente'];
                    $_SESSION['cliente_name'] = $cliente['nombre_completo'];
                    $_SESSION['cliente_email'] = $cliente['email'];
                    session_regenerate_id(true);
                    header('Location: menu.php');
                    exit;
                } else {
                    // ❌ Credenciales incorrectas
                    $error = "Correo o contraseña incorrectos.";
                }
            }
        } catch (Exception $e) {
            // 🔥 Mostrar error solo en desarrollo
            error_log("Error en login: " . $e->getMessage());
            $error = "Error al procesar la solicitud. Inténtalo más tarde.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Catpuchino’s</title>
    <link rel="icon" href="../imagenes/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #d4e9e2, #f9f9f9);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 420px;
            padding: 40px 30px;
            text-align: center;
        }
        .logo {
            margin-bottom: 25px;
        }
        .logo img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }
        h1 {
            color: #006241;
            font-size: 28px;
            margin-bottom: 8px;
        }
        .subtitle {
            color: #666;
            font-size: 16px;
            margin-bottom: 30px;
        }
        .alert {
            background: #fdf2f2;
            color: #e74c3c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #fadbd8;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: border 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #006241;
            box-shadow: 0 0 0 3px rgba(0,98,65,0.15);
        }
        .btn {
            background: #006241;
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        .btn:hover {
            background: #004d33;
        }
        .links {
            margin-top: 25px;
            font-size: 14px;
            color: #666;
        }
        .links a {
            color: #006241;
            text-decoration: none;
            font-weight: 600;
            margin: 0 8px;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <img src="../imagenes/logo.ico" alt="Catpuchino's">
        </div>
        <h1>Bienvenido</h1>
        <p class="subtitle">Inicia sesión en tu cuenta</p>

        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" required autofocus placeholder="ejemplo@correo.com">
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn">Iniciar Sesión</button>
        </form>

        <div class="links">
            ¿Eres nuevo? 
            <a href="registro-clientes.php">Regístrate como cliente</a>
            |
            <a href="../php/admin-register.php">registrarte como admin</a>
        </div>
    </div>
</body>
</html>