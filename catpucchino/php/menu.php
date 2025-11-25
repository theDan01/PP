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
    <title>Catpuchino´s | Menú</title>
    <link rel="icon" href="../imagenes/Logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/menu.css">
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
                    <a href="principal.php">Inicio</a>
                    <a href="#menu" class="active">Menú</a>
                    <a href="#contacto">Contacto</a>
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

    <!-- Hero Section del Menú -->
    <section class="menu-hero" id="menu">
        <div class="menu-hero-content">
            <h2>Nuestro Menú</h2>
            <p>Descubre la variedad de bebidas y frappés que tenemos para ofrecerte</p>
        </div>
    </section>

    <!-- Navegación de categorías -->
    <section class="menu-filters">
        <div class="container">
            <nav class="filters-container">
                <a href="#bebidas-calientes" class="filter-btn active">Bebidas Calientes</a>
                <a href="#bebidas-frias" class="filter-btn">Bebidas Frías</a>
                <a href="#frappes" class="filter-btn">Frappés</a>
            </nav>
        </div>
    </section>

    <!-- Grid de productos -->
    <section class="menu-grid">
        <div class="container">
            <!-- Bebidas Calientes -->
            <h2 class="category-title" id="bebidas-calientes">Bebidas Calientes</h2>
            <div class="products-grid" data-category="bebidas-calientes">
                <div class="product-card" data-id="1" data-name="Café Americano" data-price="45" data-image="../imagenes/cafeAmericano.jpeg">
                    <div class="product-image">
                        <img src="../imagenes/cafeAmericano.jpeg" alt="Café Americano">
                        <span class="product-badge">Popular</span>
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Café Americano</h3>
                        <p class="product-description">Espresso suave con agua caliente para crear una bebida ligera de cuerpo y rica aroma.</p>
                        <div class="product-price">$45 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">10-15 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="2" data-name="Capuchino" data-price="55" data-image="../imagenes/capuchino.jpg">
                    <div class="product-image">
                        <img src="../imagenes/capucchino.png" alt="Capuchino">
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Capuchino</h3>
                        <p class="product-description">La clásica combinación de espresso, vaporizada y espuma de leche a partes iguales.</p>
                        <div class="product-price">$55 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">120-140 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="3" data-name="Latte" data-price="60" data-image="../imagenes/latte.avif">
                    <div class="product-image">
                        <img src="../imagenes/latte.jpg" alt="Latte">
                        <span class="product-badge">Nuevo</span>
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Latte</h3>
                        <p class="product-description">Espresso con leche vaporizada y un toque de espuma. Suave y cremoso.</p>
                        <div class="product-price">$60 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">150-190 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="4" data-name="Mocha" data-price="65" data-image="../imagenes/mocha.jpeg">
                    <div class="product-image">
                        <img src="../imagenes/mocha.png" alt="Mocha">
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Mocha</h3>
                        <p class="product-description">Mezcla perfecta de espresso, leche vaporizada y chocolate. Terminado con crema batida.</p>
                        <div class="product-price">$65 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">290-360 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Bebidas Frías -->
            <h2 class="category-title" id="bebidas-frias">Bebidas Frías</h2>
            <div class="products-grid" data-category="bebidas-frias">
                <div class="product-card" data-id="5" data-name="Café Helado" data-price="50" data-image="../imagenes/cafeHelado.avif">
                    <div class="product-image">
                        <img src="../imagenes/cafehelado.avif" alt="Café Helado">
                        <span class="product-badge">Popular</span>
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Café Helado</h3>
                        <p class="product-description">Nuestro café de especialidad preparado y enfriado para un sabor refrescante.</p>
                        <div class="product-price">$50 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">5-10 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="6" data-name="Cold Brew" data-price="55" data-image="../imagenes/coldBrew.jpg">
                    <div class="product-image">
                        <img src="../imagenes/coldBrew.jpg" alt="Cold Brew">
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Cold Brew</h3>
                        <p class="product-description">Café infusionado en frío durante 20 horas para un sabor suave y menos ácido.</p>
                        <div class="product-price">$55 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">5 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="7" data-name="Té Helado" data-price="40" data-image="../imagenes/teHelado.jpg">
                    <div class="product-image">
                        <img src="../imagenes/teHelado.jpg" alt="Té Helado">
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Té Helado</h3>
                        <p class="product-description">Té de alta calidad infusionado y enfriado. Disponible en diferentes variedades.</p>
                        <div class="product-price">$40 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">60-90 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Frappés -->
            <h2 class="category-title" id="frappes">Frappés</h2>
            <div class="products-grid" data-category="frappes">
                <div class="product-card" data-id="8" data-name="Frappé de Café" data-price="70" data-image="../imagenes/frappe.jpg">
                    <div class="product-image">
                        <img src="../imagenes/frappe.jpg" alt="Frappé de Café">
                        <span class="product-badge">Popular</span>
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Frappé de Café</h3>
                        <p class="product-description">Mezcla helada de café, hielo y otros ingredientes dulces. Refrescante y cremoso.</p>
                        <div class="product-price">$70 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">240-400 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="9" data-name="Frappé de Mocha" data-price="75" data-image="../imagenes/frappeMocha.avif">
                    <div class="product-image">
                        <img src="../imagenes/frappeMocha.avif" alt="Frappé de Mocha">
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Frappé de Mocha</h3>
                        <p class="product-description">Deliciosa combinación de café, chocolate y hielo batido. Cubierto con crema batida.</p>
                        <div class="product-price">$75 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">380-450 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="10" data-name="Frappé de Vainilla" data-price="70" data-image="../imagenes/frappeVainilla.jpeg">
                    <div class="product-image">
                        <img src="../imagenes/frappeVainilla.jpeg" alt="Frappé de Vainilla">
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Frappé de Vainilla</h3>
                        <p class="product-description">Bebida cremosa con sabor a vainilla, perfecta para los amantes de lo dulce.</p>
                        <div class="product-price">$70 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">350-420 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="11" data-name="Frappé de Caramelo" data-price="80" data-image="../imagenes/Caramel.webp">
                    <div class="product-image">
                        <img src="../imagenes/Caramel.webp" alt="Frappé de Caramelo">
                        <span class="product-badge">Nuevo</span>
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">Frappé de Caramelo</h3>
                        <p class="product-description">Irresistible combinación de café, caramelo y hielo. Decorado con sirope de caramelo.</p>
                        <div class="product-price">$80 MXN</div>
                        <div class="product-details">
                            <span class="product-calories">410-480 cal</span>
                            <button class="btn btn-primary btn-small add-to-cart">Agregar</button>
                        </div>
                    </div>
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
                    <h3>Menú</h3>
                    <ul>
                        <li><a href="#bebidas-calientes">Bebidas Calientes</a></li>
                        <li><a href="#bebidas-frias">Bebidas Frías</a></li>
                        <li><a href="#frappes">Frappés</a></li>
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

    <script src="../js/menu.js"></script>
</body>
</html>

