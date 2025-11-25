<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos - Catpuchino’s</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body {
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 20px;
        }
        h1 {
            color: #006241;
            margin-bottom: 20px;
            text-align: center;
        }
        .btn {
            background: #006241;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #d4e9e2;
            color: #1e3932;
        }
        .actions button {
            margin: 0 5px;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        .edit { background: #3498db; color: white; }
        .delete { background: #e74c3c; color: white; }
        #productModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        .modal-content {
            background: white;
            width: 500px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .modal-footer {
            text-align: right;
            margin-top: 20px;
        }
        .close {
            float: right;
            cursor: pointer;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestión de Productos</h1>
        <button class="btn" id="btnNuevo">+ Agregar Producto</button>
        
        <table id="productosTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Destacado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- Se llenará con JS -->
            </tbody>
        </table>
    </div>

    <!-- Modal para formulario -->
    <div id="productModal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Agregar Producto</h2>
            <form id="productForm">
                <input type="hidden" id="productId">
                <div class="form-group">
                    <label>Nombre *</label>
                    <input type="text" id="nombre" required>
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea id="descripcion" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Precio (MXN) *</label>
                    <input type="number" id="precio" step="0.01" min="0.01" required>
                </div>
                <div class="form-group">
                    <label>Calorías</label>
                    <input type="number" id="calorias" placeholder="Opcional">
                </div>
                <div class="form-group">
                    <label>URL de Imagen</label>
                    <input type="url" id="imagen_url" placeholder="https://ejemplo.com/imagen.jpg">
                </div>
                <div class="form-group">
    <label>Categoría</label>
    <select id="categoria" required>
        <option value="">Seleccionar</option>
        <option value="1">Bebidas Calientes</option>
        <option value="2">Bebidas Frías</option>
        <option value="3">Frappés</option>
    </select>
</div>
                <div class="form-group">
                    <label>Destacado</label>
                    <select id="destacado">
                        <option value="ninguno">Ninguno</option>
                        <option value="popular">Popular</option>
                        <option value="nuevo">Nuevo</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" id="btnGuardar">Guardar</button>
                    <button type="button" class="btn" style="background:#95a5a6;" id="btnCancelar">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let productos = [];
        const modal = document.getElementById('productModal');
        const form = document.getElementById('productForm');

        // Cargar productos
        function cargarProductos() {
            fetch('productos-api.php')
                .then(res => res.json())
                .then(data => {
                    productos = data;
                    renderTable();
                })
                .catch(err => console.error('Error:', err));
        }

        // Renderizar tabla
        function renderTable() {
            const tbody = document.querySelector('#productosTable tbody');
            tbody.innerHTML = productos.map(p => `
                <tr>
                    <td>${p.id_producto}</td>
                    <td>${p.nombre}</td>
                    <td>${p.categoria}</td>
                    <td>$${parseFloat(p.precio).toFixed(2)}</td>
                    <td>${p.destacado === 'ninguno' ? '-' : p.destacado}</td>
                    <td class="actions">
                        <button class="edit" onclick="editarProducto(${p.id_producto})">
                            <i class="fas fa-edit"></i> Editar
                        </button>
                        <button class="delete" onclick="eliminarProducto(${p.id_producto})">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // Abrir modal para nuevo producto
        document.getElementById('btnNuevo').addEventListener('click', () => {
            document.getElementById('modalTitle').textContent = 'Agregar Producto';
            form.reset();
            document.getElementById('productId').value = '';
            modal.style.display = 'block';
        });

        // Cerrar modal
        document.querySelector('.close').addEventListener('click', () => {
            modal.style.display = 'none';
        });
        document.getElementById('btnCancelar').addEventListener('click', () => {
            modal.style.display = 'none';
        });

        // Guardar producto
        document.getElementById('btnGuardar').addEventListener('click', () => {
            const id = document.getElementById('productId').value;
            const producto = {
                nombre: document.getElementById('nombre').value,
                descripcion: document.getElementById('descripcion').value,
                precio: document.getElementById('precio').value,
                calorias: document.getElementById('calorias').value || null,
                imagen_url: document.getElementById('imagen_url').value || '',
                categoria: document.getElementById('categoria').value,
                destacado: document.getElementById('destacado').value
            };

            const method = id ? 'PUT' : 'POST';
            const url = id ? `productos-api.php?id=${id}` : 'productos-api.php';

            fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(producto)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    modal.style.display = 'none';
                    cargarProductos();
                } else {
                    alert('Error: ' + (data.error || 'No se pudo guardar'));
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error al guardar el producto');
            });
        });

        // Editar producto
        function editarProducto(id) {
            const producto = productos.find(p => p.id_producto == id);
            if (producto) {
                document.getElementById('modalTitle').textContent = 'Editar Producto';
                document.getElementById('productId').value = producto.id_producto;
                document.getElementById('nombre').value = producto.nombre;
                document.getElementById('descripcion').value = producto.descripcion || '';
                document.getElementById('precio').value = producto.precio;
                document.getElementById('calorias').value = producto.calorias || '';
                document.getElementById('imagen_url').value = producto.imagen_url || '';
                document.getElementById('categoria').value = producto.id_categoria;
                document.getElementById('destacado').value = producto.destacado;
                modal.style.display = 'block';
            }
        }

        // Eliminar producto
        function eliminarProducto(id) {
            if (confirm('¿Seguro que deseas eliminar este producto?')) {
                fetch(`productos-api.php?id=${id}`, { method: 'DELETE' })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            cargarProductos();
                        } else {
                            alert('Error al eliminar');
                        }
                    });
            }
        }

        // Inicializar
        cargarProductos();
    </script>
</body>
</html>