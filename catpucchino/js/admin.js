document.addEventListener('DOMContentLoaded', () => {
    cargarProductos();
    cargarPedidos();
    cargarEstadisticas();
});

// ================== PRODUCTOS ==================
function cargarProductos() {
    fetch('productos.php')
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('productos-lista');
            tbody.innerHTML = '';
            data.forEach(p => {
                const destacado = p.destacado === 'ninguno' ? '' : 
                                p.destacado === 'popular' ? 'Popular' : 'Nuevo';
                tbody.innerHTML += `
                    <tr>
                        <td>${p.id_producto}</td>
                        <td>${p.nombre}</td>
                        <td>${p.categoria}</td>
                        <td>$${parseFloat(p.precio).toFixed(2)}</td>
                        <td>${destacado}</td>
                        <td>
                            <button class="btn btn-small" onclick="editarProducto(${p.id_producto}, ${JSON.stringify(p).replace(/"/g, '&quot;')})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-small btn-danger" onclick="eliminarProducto(${p.id_producto})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        });
}

function guardarProducto() {
    const id = document.getElementById('product-id').value;
    const data = {
        nombre: document.getElementById('nombre').value,
        descripcion: document.getElementById('descripcion').value,
        precio: document.getElementById('precio').value,
        calorias: document.getElementById('calorias').value || null,
        destacado: document.getElementById('destacado').value,
        categoria: document.getElementById('categoria').value
    };

    const url = id ? `productos.php?id=${id}` : 'productos.php';
    const method = id ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            alert('Producto guardado correctamente');
            cancelarFormulario();
            cargarProductos();
            cargarEstadisticas();
        } else {
            alert('Error al guardar: ' + (result.error || ''));
        }
    })
    .catch(() => alert('Error de conexión'));
}

function editarProducto(id, producto) {
    document.getElementById('product-id').value = id;
    document.getElementById('nombre').value = producto.nombre;
    document.getElementById('descripcion').value = producto.descripcion || '';
    document.getElementById('precio').value = producto.precio;
    document.getElementById('calorias').value = producto.calorias || '';
    document.getElementById('destacado').value = producto.destacado;
    document.getElementById('categoria').value = producto.id_categoria || producto.categoria_id;
    document.getElementById('formulario-producto').style.display = 'block';
}

function eliminarProducto(id) {
    if (confirm('¿Eliminar este producto? Esta acción no se puede deshacer.')) {
        fetch(`productos.php?id=${id}`, { method: 'DELETE' })
            .then(res => res.json())
            .then(result => {
                if (result.success) {
                    cargarProductos();
                    cargarEstadisticas();
                }
            });
    }
}

function cancelarFormulario() {
    document.getElementById('product-form').reset();
    document.getElementById('product-id').value = '';
    document.getElementById('formulario-producto').style.display = 'none';
}

// ================== PEDIDOS ==================
function cargarPedidos() {
    fetch('pedidos.php')
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('pedidos-lista');
            tbody.innerHTML = '';
            data.forEach(p => {
                const color = p.estado === 'pendiente' ? '#e67e22' : 
                             p.estado === 'confirmado' ? '#27ae60' : '#95a5a6';
                tbody.innerHTML += `
                    <tr>
                        <td>#${p.id_pedido}</td>
                        <td>${p.cliente}</td>
                        <td>${new Date(p.fecha_pedido).toLocaleString('es-MX')}</td>
                        <td>$${parseFloat(p.total).toFixed(2)}</td>
                        <td><span style="color:${color}">${p.estado}</span></td>
                        <td>
                            <button class="btn btn-small" onclick="verPedido(${p.id_pedido})">Ver</button>
                            ${p.estado === 'pendiente' ? 
                                `<button class="btn btn-small" onclick="confirmarPedido(${p.id_pedido})">Confirmar</button>` 
                                : ''}
                        </td>
                    </tr>
                `;
            });
        });
}

function confirmarPedido(id) {
    if (confirm('¿Confirmar este pedido?')) {
        fetch(`pedidos.php?id=${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ estado: 'confirmado' })
        })
        .then(res => res.json())
        .then(result => {
            if (result.success) {
                cargarPedidos();
                cargarEstadisticas();
            }
        });
    }
}

function verPedido(id) {
    alert('Detalles del pedido #' + id + ' (pendiente de implementar)');
}

// ================== ESTADÍSTICAS ==================
function cargarEstadisticas() {
    // Aquí podrías hacer llamadas a nuevas APIs, pero por ahora usamos datos simulados
    document.getElementById('total-productos').textContent = '11';
    document.getElementById('pedidos-hoy').textContent = '12';
    document.getElementById('ingresos-hoy').textContent = '$840 MXN';
    document.getElementById('pendientes').textContent = '3';
}

// ================== EVENTOS ==================
document.getElementById('btn-nuevo-producto').addEventListener('click', () => {
    cancelarFormulario();
    document.getElementById('formulario-producto').style.display = 'block';
});

document.getElementById('btn-cancelar').addEventListener('click', cancelarFormulario);

document.getElementById('product-form')?.addEventListener('submit', (e) => {
    e.preventDefault();
    guardarProducto();
});