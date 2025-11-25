// Sistema de Carrito para el Menú
class MenuCartSystem {
    constructor() {
        this.cart = JSON.parse(localStorage.getItem('cart')) || [];
        this.init();
    }

    init() {
        this.updateCartCount();
        this.setupEventListeners();
        this.setupCategoryNavigation();
    }

    setupEventListeners() {
        // Botones de agregar al carrito
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('add-to-cart')) {
                const productCard = e.target.closest('.product-card');
                if (productCard) {
                    this.addToCart(productCard);
                }
            }
        });

        // Abrir/cerrar carrito
        const cartIcon = document.querySelector('.cart-icon');
        if (cartIcon) {
            cartIcon.addEventListener('click', () => this.openCart());
        }

        const closeCartBtn = document.querySelector('.close-cart');
        if (closeCartBtn) {
            closeCartBtn.addEventListener('click', () => this.closeCart());
        }

        const cartOverlay = document.querySelector('.cart-overlay');
        if (cartOverlay) {
            cartOverlay.addEventListener('click', () => this.closeCart());
        }

        const continueShoppingBtn = document.querySelector('.continue-shopping');
        if (continueShoppingBtn) {
            continueShoppingBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.closeCart();
            });
        }

        // Checkout
        const checkoutBtn = document.querySelector('#checkout-btn');
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', () => this.openOrderForm());
        }

        // Formulario de pedido
        const closeFormBtn = document.querySelector('.close-form');
        if (closeFormBtn) {
            closeFormBtn.addEventListener('click', () => this.closeOrderForm());
        }

        const cancelOrderBtn = document.querySelector('#cancel-order');
        if (cancelOrderBtn) {
            cancelOrderBtn.addEventListener('click', () => this.closeOrderForm());
        }

        const orderFormModal = document.querySelector('.order-form-modal');
        if (orderFormModal) {
            orderFormModal.addEventListener('click', (e) => {
                if (e.target === orderFormModal) {
                    this.closeOrderForm();
                }
            });
        }

        const orderForm = document.querySelector('#order-form');
        if (orderForm) {
            orderForm.addEventListener('submit', (e) => this.submitOrder(e));
        }
    }

    setupCategoryNavigation() {
        // Navegación por secciones
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remover clase active de todos los botones
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Agregar clase active al botón clickeado
                this.classList.add('active');
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    // Desplazamiento suave a la sección
                    window.scrollTo({
                        top: targetElement.offsetTop - 120,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Actualizar categoría activa al hacer scroll
        window.addEventListener('scroll', () => this.updateActiveCategory());
    }

    updateActiveCategory() {
        const sections = document.querySelectorAll('.category-title');
        const navLinks = document.querySelectorAll('.filter-btn');
        
        let currentSection = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 150;
            if (window.scrollY >= sectionTop) {
                currentSection = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (currentSection && link.getAttribute('href') === `#${currentSection}`) {
                link.classList.add('active');
            }
        });
    }

    addToCart(productCard) {
        const product = {
            id: productCard.dataset.id,
            name: productCard.dataset.name,
            price: parseFloat(productCard.dataset.price),
            image: productCard.dataset.image,
            quantity: 1
        };

        const existingItem = this.cart.find(item => item.id === product.id);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            this.cart.push(product);
        }

        this.saveCart();
        this.updateCartCount();
        this.showAddToCartAnimation(productCard);
    }

    removeFromCart(productId) {
        this.cart = this.cart.filter(item => item.id !== productId);
        this.saveCart();
        this.updateCartCount();
        this.renderCartItems();
    }

    updateQuantity(productId, change) {
        const item = this.cart.find(item => item.id === productId);
        if (item) {
            item.quantity += change;
            if (item.quantity <= 0) {
                this.removeFromCart(productId);
            } else {
                this.saveCart();
                this.updateCartCount();
                this.renderCartItems();
            }
        }
    }

    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.cart));
    }

    updateCartCount() {
        const totalItems = this.cart.reduce((sum, item) => sum + item.quantity, 0);
        const cartCountEl = document.querySelector('.cart-count');
        if (cartCountEl) {
            cartCountEl.textContent = totalItems;
        }
    }

    openCart() {
        this.renderCartItems();
        const cartOverlay = document.querySelector('.cart-overlay');
        const cartModal = document.querySelector('.cart-modal');
        if (cartOverlay && cartModal) {
            cartOverlay.style.display = 'block';
            cartModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    }

    closeCart() {
        const cartOverlay = document.querySelector('.cart-overlay');
        const cartModal = document.querySelector('.cart-modal');
        if (cartOverlay && cartModal) {
            cartOverlay.style.display = 'none';
            cartModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    renderCartItems() {
        const cartItemsContainer = document.querySelector('.cart-items');
        const cartTotalPrice = document.querySelector('#cart-total-price');

        if (!cartItemsContainer) return;

        if (this.cart.length === 0) {
            cartItemsContainer.innerHTML = '<p style="text-align: center; color: #666;">Tu carrito está vacío</p>';
            if (cartTotalPrice) {
                cartTotalPrice.textContent = '$0.00 MXN';
            }
            return;
        }

        let total = 0;
        cartItemsContainer.innerHTML = this.cart.map(item => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;

            return `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <h4>${item.name}</h4>
                        <p>$${item.price.toFixed(2)} MXN c/u</p>
                    </div>
                    <div class="cart-item-actions">
                        <button class="quantity-btn minus" data-id="${item.id}">-</button>
                        <span style="min-width: 30px; text-align: center;">${item.quantity}</span>
                        <button class="quantity-btn plus" data-id="${item.id}">+</button>
                        <button class="remove-item" data-id="${item.id}" title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        }).join('');

        if (cartTotalPrice) {
            cartTotalPrice.textContent = `$${total.toFixed(2)} MXN`;
        }

        // Agregar event listeners a los botones de cantidad
        cartItemsContainer.querySelectorAll('.quantity-btn.minus').forEach(btn => {
            btn.addEventListener('click', () => this.updateQuantity(btn.dataset.id, -1));
        });

        cartItemsContainer.querySelectorAll('.quantity-btn.plus').forEach(btn => {
            btn.addEventListener('click', () => this.updateQuantity(btn.dataset.id, 1));
        });

        cartItemsContainer.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', () => this.removeFromCart(btn.dataset.id));
        });
    }

    openOrderForm() {
        if (this.cart.length === 0) {
            alert('Tu carrito está vacío');
            return;
        }
        this.closeCart();
        const orderFormModal = document.querySelector('.order-form-modal');
        if (orderFormModal) {
            orderFormModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    closeOrderForm() {
        const orderFormModal = document.querySelector('.order-form-modal');
        if (orderFormModal) {
            orderFormModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    submitOrder(e) {
        e.preventDefault();
        
        const formData = new FormData(e.target);
        const order = {
            customer: {
                name: formData.get('customer-name'),
                phone: formData.get('customer-phone'),
                address: formData.get('customer-address'),
                paymentMethod: formData.get('payment-method')
            },
            items: this.cart,
            total: this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0),
            date: new Date().toISOString(),
            status: 'pending'
        };

        // Aquí normalmente enviarías los datos a un servidor
        console.log('Pedido realizado:', order);
        
        // Simular envío exitoso
        this.showOrderConfirmation(order);
        this.clearCart();
    }

    showOrderConfirmation(order) {
        const itemsList = order.items.map(item => 
            `${item.name} x${item.quantity} - $${(item.price * item.quantity).toFixed(2)}`
        ).join('\n');
        
        alert(`¡Pedido realizado con éxito!\n\nProductos:\n${itemsList}\n\nTotal: $${order.total.toFixed(2)} MXN\n\nTe contactaremos al ${order.customer.phone} para confirmar tu pedido.`);
        this.closeOrderForm();
    }

    clearCart() {
        this.cart = [];
        this.saveCart();
        this.updateCartCount();
        this.renderCartItems();
    }

    showAddToCartAnimation(productCard) {
        const btn = productCard.querySelector('.add-to-cart');
        if (!btn) return;
        const originalText = btn.textContent;
        const originalBgColor = btn.style.backgroundColor;
        
        btn.textContent = '✓ Agregado';
        btn.style.backgroundColor = '#28a745';
        btn.disabled = true;
        
        setTimeout(() => {
            btn.textContent = originalText;
            btn.style.backgroundColor = originalBgColor;
            btn.disabled = false;
        }, 2000);
    }
}

// Smooth scrolling para los enlaces del menú
function setupMenuSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            // Evitar el comportamiento predeterminado para enlaces que no son filtros
            if (!this.classList.contains('filter-btn')) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#' || !targetId) return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
}

// Efecto de cambio de header al hacer scroll
function setupMenuHeaderScrollEffect() {
    const header = document.querySelector('header');
    if (!header) return;

    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            header.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
        } else {
            header.style.boxShadow = '0 1px 3px rgba(0,0,0,0.1)';
        }
    });
}

// Menu toggle para móviles
function setupMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            const isVisible = navMenu.style.display === 'flex';
            navMenu.style.display = isVisible ? 'none' : 'flex';
            
            if (!isVisible) {
                navMenu.style.flexDirection = 'column';
                navMenu.style.position = 'absolute';
                navMenu.style.top = '100%';
                navMenu.style.left = '0';
                navMenu.style.right = '0';
                navMenu.style.background = 'white';
                navMenu.style.padding = '20px';
                navMenu.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
            }
        });
    }
}

// Inicialización cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar sistema de carrito del menú
    window.menuCartSystem = new MenuCartSystem();
    
    // Configurar otras funcionalidades
    setupMenuSmoothScrolling();
    setupMenuHeaderScrollEffect();
    setupMobileMenu();
    
    // Inicializar la categoría activa
    window.menuCartSystem.updateActiveCategory();
    
    console.log('Catpuchino\'s Menú - Sistema inicializado correctamente');
});