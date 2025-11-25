<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos - Catpuchino's</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #006241; margin-bottom: 20px; }
        .btn { background: #006241; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #d4e9e2; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        #modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; width: 500px; margin: 50px auto; padding: 20px; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestión de Productos</h1>
        <button class="btn" id="btnAdd">+ Agregar Producto</button>
        <table id="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody"></tbody>
        </table>
    </div>

    <div id="modal">
        <div class="modal-content">
            <h2 id="modalTitle">Agregar Producto</h2>
            <form id="form">
                <input type="hidden" id="id">
                <div class="form-group">
                    <label>Nombre *</label>
                    <input type="text" id="nombre" required>
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <input type="text" id="descripcion">
                </div>
                <div class="form-group">
                    <label>Precio *</label>
                    <input type="number" id="precio" step="0.01" min="0.01" required>
                </div>
                <div class="form-group">
                    <label>Calorías</label>
                    <input type="number" id="calorias">
                </div>
                <div class="form-group">
                    <label>URL de Imagen</label>
                    <input type="url" id="imagen_url">
                </div>
                <div class="form-group">
                    <label>Categoría *</label>
                    <select id="categoria" required>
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
                <button type="submit" class="btn">Guardar</button>
                <button type="button" class="btn" style="background:#999;" onclick="closeModal()">Cancelar</button>
            </form>
        </div>
    </div>

    <script>
        let productos = [];
        const categorias = {1: 'Bebidas Calientes', 2: 'Bebidas Frías', 3: 'Frappés'};

        // Cargar productos desde la API
        function cargarProductos() {
            fetch('../admin/api-productos.php')
                .then(res => res.json())
                .then(data => {
                    productos = data;
                    renderTable();
                })
                .catch(err => console.error('Error:', err));
        }

        function renderTable() {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = productos.map(p => `
                <tr>
                    <td>${p.id_producto}</td>
                    <td>${p.nombre}</td>
                    <td>$${parseFloat(p.precio).toFixed(2)}</td>
                    <td>${categorias[p.id_categoria] || p.id_categoria}</td>
                    <td>
                        <button onclick="editar(${p.id_producto})" style="background:#3498db; color:white; border:none; padding:5px 10px; border-radius:3px;">Editar</button>
                        <button onclick="eliminar(${p.id_producto})" style="background:#e74c3c; color:white; border:none; padding:5px 10px; border-radius:3px;">Eliminar</button>
                    </td>
                </tr>
            `).join('');
        }

        document.getElementById('btnAdd').addEventListener('click', () => {
            document.getElementById('modalTitle').textContent = 'Agregar Producto';
            document.getElementById('form').reset();
            document.getElementById('id').value = '';
            document.getElementById('modal').style.display = 'block';
        });

        function closeModal() {
            document.getElementById('modal').style.display = 'none';
        }

        document.getElementById('form').addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('id').value;
            const producto = {
                nombre: document.getElementById('nombre').value,
                descripcion: document.getElementById('descripcion').value || '',
                precio: document.getElementById('precio').value,
                calorias: document.getElementById('calorias').value || null,
                imagen_url: document.getElementById('imagen_url').value || '',
                categoria: document.getElementById('categoria').value,
                destacado: document.getElementById('destacado').value || 'ninguno'
            };

            const url = id ? `../admin/api-productos.php?id=${id}` : '../admin/api-productos.php';
            const method = id ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(producto)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    closeModal();
                    cargarProductos();
                } else {
                    alert('Error: ' + (data.error || 'No se pudo guardar'));
                }
            });
        });

        function editar(id) {
            const p = productos.find(item => item.id_producto == id);
            if (p) {
                document.getElementById('id').value = p.id_producto;
                document.getElementById('nombre').value = p.nombre;
                document.getElementById('descripcion').value = p.descripcion || '';
                document.getElementById('precio').value = p.precio;
                document.getElementById('calorias').value = p.calorias || '';
                document.getElementById('imagen_url').value = p.imagen_url || '';
                document.getElementById('categoria').value = p.id_categoria;
                document.getElementById('destacado').value = p.destacado || 'ninguno';
                document.getElementById('modalTitle').textContent = 'Editar Producto';
                document.getElementById('modal').style.display = 'block';
            }
        }

        function eliminar(id) {
            if (confirm('¿Eliminar producto?')) {
                fetch(`../admin/api-productos.php?id=${id}`, { method: 'DELETE' })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            cargarProductos();
                        }
                    });
            }
        }

        // Inicializar
        cargarProductos();
    </script>
</body>
</html>