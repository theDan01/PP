<?php
session_start();
// Verificar si hay sesión activa
$usuario_logueado = isset($_SESSION['cliente_id']) || isset($_SESSION['admin_id']);
$nombre_usuario = '';
if (isset($_SESSION['cliente_name'])) {
    $nombre_usuario = $_SESSION['cliente_name'];
} elseif (isset($_SESSION['admin_name'])) {
    $nombre_usuario = $_SESSION['admin_name'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catpuchino´s | Café de Especialidad</title>
    <link rel="icon" href="../imagenes/Logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
    <div class="container">
        <div class="header-container">
            <div class="logo">
                <img src="../imagenes/Logo.ico" alt="Catpuchino's" class="logo-img">
                <h1>Catpuchino´s</h1>
            </div>
            
            <nav class="nav-menu" id="nav-menu">
                <a href="#inicio">Inicio</a>
                <a href="menu.php">Menú</a>
                <a href="#cafe">Nuestro Café</a>
                <a href="#metodos">Métodos de Preparación</a>
            </nav>
            
            <div class="header-actions">
    <div class="location">
        <a href="#contacto">Encuéntranos</a>
    </div>
    <div class="cart-icon">
        <i class="fas fa-shopping-bag"></i>
        <span class="cart-count">0</span>
    </div>
    
    <?php if ($usuario_logueado): ?>
    <div class="user-menu">
        <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
    </div>
    <?php endif; ?>
    
    <div class="menu-toggle" id="menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
</div>
        </div>
    </div>
</header>

    <!-- Hero Section -->
    <section class="hero" id="inicio">
        <div class="hero-content">
            <h2>Descubre el auténtico sabor del café</h2>
            <p>En Catpuchino´s nos apasiona el café de especialidad. Cada taza cuenta una historia de origen, proceso y dedicación.</p>
            <a href="menu.php" class="btn btn-primary">Ver Menú</a>
        </div>
    </section>

    <!-- Sección Nuestro Café -->
    <section class="info-section" id="cafe">
        <div class="container">
            <div class="section-title">
                <h2>Nuestro Café</h2>
                <p>Descubre la diversidad de sabores y aromas que ofrecemos en cada una de nuestras selecciones especiales.</p>
            </div>
            
            <div class="grid-3">
                <div class="info-card">
                    <div class="card-img">
                        <img src="../imagenes/cafeArabica.jpg" alt="Café Arábica">
                    </div>
                    <div class="card-content">
                        <h3>Café Arábica</h3>
                        <p>Conocido por su sabor suave y aromático, con notas de frutas, chocolate y nueces. Cultivado en las tierras altas de América Latina.</p>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="card-img">
                        <img src="../imagenes/cafeRobusta.jpg" alt="Café Robusta">
                    </div>
                    <div class="card-content">
                        <h3>Café Robusta</h3>
                        <p>De sabor más intenso y mayor contenido de cafeína. Perfecto para quienes buscan un café con cuerpo y carácter marcado.</p>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="card-img">
                        <img src="../imagenes/c1.png" alt="Café de Origen Único">
                    </div>
                    <div class="card-content">
                        <h3>Origen Único</h3>
                        <p>Cafés de fincas específicas que destacan por sus características únicas, reflejando el terruño y proceso de cultivo.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Métodos de Preparación -->
    <section class="info-section section-light" id="metodos">
        <div class="container">
            <div class="section-title">
                <h2>Métodos de Preparación</h2>
                <p>Explora diferentes formas de preparar café y descubre cómo cada método resalta características únicas del grano.</p>
            </div>
            
            <div class="coffee-types">
                <div class="coffee-type">
                    <i class="fas fa-coffee"></i>
                    <h3>Espresso</h3>
                    <p>Método italiano que extrae lo mejor del café en una pequeña cantidad de agua caliente a presión.</p>
                </div>
                
                <div class="coffee-type">
                    <i class="fas fa-filter"></i>
                    <h3>Pour Over</h3>
                    <p>Preparación manual que permite controlar cada variable para obtener una taza limpia y balanceada.</p>
                </div>
                
                <div class="coffee-type">
                    <i class="fas fa-tint"></i>
                    <h3>Aeropress</h3>
                    <p>Método versátil que combina inmersión y presión para un café suave y de cuerpo medio.</p>
                </div>
                
                <div class="coffee-type">
                    <i class="fas fa-flask"></i>
                    <h3>Chemex</h3>
                    <p>Preparación que utiliza un filtro grueso para obtener un café excepcionalmente limpio y aromático.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Sobre Nosotros -->
    <section class="info-section" id="sobre-nosotros">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Sobre Catpuchino´s</h2>
                    <p>En esta pagina web, usted podra ver acerca de mi cafeteria, preparacion y productos que le ofrecemos.</p>
                    <p>Podrá ver los distintos cafés y tés que ofrece la cafeteria mas reconocida de Cecytem.</p>
                    <p>En esta pagina creemos en el comercio justo, en prácticas sostenibles, en la salud del consumidor y el medio ambiente.</p>
                    <a href="#contacto" class="btn btn-primary">Contáctanos</a>
                </div>
                <div class="about-image">
                    <img src="../imagenes/bg.jpg" alt="Nuestro equipo">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contacto">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Catpuchino´s</h3>
                    <p>Dedicados a ofrecer la mejor experiencia de café de especialidad.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Enlaces Rápidos</h3>
                    <ul>
                        <li><a href="#inicio">Inicio</a></li>
                        <li><a href="menu.php">Menú</a></li>
                        <li><a href="#cafe">Nuestro Café</a></li>
                        <li><a href="#metodos">Métodos de Preparación</a></li>
                        <li><a href="#sobre-nosotros">Sobre Nosotros</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Horarios</h3>
                    <ul>
                        <li>Lunes a Viernes: 7:00 - 21:00</li>
                        <li>Sábados: 8:00 - 22:00</li>
                        <li>Domingos: 9:00 - 20:00</li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contacto</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> Cecytem Plantel Cuautitlán Izcalli</li>
                        <li><i class="fas fa-phone"></i>5538554491</li>
                        <li><i class="fas fa-envelope"></i>Catpuchinos@gmail.com</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 Catpuchino´s. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Modal del Carrito -->
    <div class="cart-overlay"></div>
    <div class="cart-modal">
        <div class="cart-header">
            <h2>Tu Pedido</h2>
            <button class="close-cart">&times;</button>
        </div>
        <div class="cart-items">
            <!-- Los elementos del carrito se insertarán aquí dinámicamente -->
        </div>
        <div class="cart-total">
            <span>Total:</span>
            <span id="cart-total-price">$0 MXN</span>
        </div>
        <div class="cart-actions">
            <button class="checkout-btn" id="checkout-btn">Realizar Pedido</button>
            <a href="#" class="continue-shopping">Seguir Comprando</a>
        </div>
    </div>

   <!-- Formulario de Pedido -->
<div class="order-form-modal">
    <div class="order-form">
        <div class="form-header">
            <h2>Completar Pedido</h2>
            <button class="close-form">&times;</button>
        </div>
        <form id="order-form">
            <div class="form-group">
                <label for="customer-name">Nombre Completo</label>
                <input type="text" id="customer-name" name="customer-name" required>
            </div>
            <div class="form-group">
                <label for="customer-email">Correo Electrónico</label>
                <input type="email" id="customer-email" name="customer-email" required>
            </div>
            <div class="form-group">
                <label for="customer-address">Dirección de Entrega</label>
                <input type="text" id="customer-address" name="customer-address" required>
            </div>
            <div class="form-group">
                <label for="payment-method">Método de Pago</label>
                <select id="payment-method" name="payment-method" required>
                    <option value="">Selecciona un método</option>
                    <option value="efectivo">Efectivo</option>
                    <option value="tarjeta">Tarjeta de Crédito/Débito</option>
                    <option value="transferencia">Transferencia Bancaria</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-outline" id="cancel-order">Cancelar</button>
                <button type="submit" class="btn btn-primary">Confirmar Pedido</button>
            </div>
        </form>
    </div>
</div>

    <script src="../js/script.js"></script>
</body>
</html>

