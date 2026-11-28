document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formProducto');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        const inputNombre = document.getElementById('nombre');
        const inputCategoria = document.getElementById('categoria');
        const inputPrecio = document.getElementById('precio');
        const inputCantidad = document.getElementById('cantidad_disponible');

        [inputNombre, inputCategoria, inputPrecio, inputCantidad].forEach((el) => {
            el?.classList.remove('is-invalid');
        });

        const nombre = inputNombre?.value.trim() ?? '';
        const categoria = inputCategoria?.value.trim() ?? '';
        const precioRaw = inputPrecio?.value.trim() ?? '';
        const cantidadRaw = inputCantidad?.value.trim() ?? '';

        const errores = [];
        const precio = Number(precioRaw);
        const cantidad = Number(cantidadRaw);

        if (nombre === '') {
            errores.push('El nombre del producto es obligatorio.');
            inputNombre?.classList.add('is-invalid');
        }
        if (categoria === '') {
            errores.push('La categoría es obligatoria.');
            inputCategoria?.classList.add('is-invalid');
        }
        if (precioRaw === '' || Number.isNaN(precio) || precio < 0) {
            errores.push('El precio debe ser un número válido mayor o igual a 0.');
            inputPrecio?.classList.add('is-invalid');
        }
        if (cantidadRaw === '' || !Number.isInteger(cantidad) || cantidad < 0) {
            errores.push('La cantidad disponible debe ser un número entero mayor o igual a 0.');
            inputCantidad?.classList.add('is-invalid');
        }

        const alertaPrev = document.getElementById('alertaValidacionJS');
        if (alertaPrev) alertaPrev.remove();

        if (errores.length > 0) {
            e.preventDefault();
            const alerta = document.createElement('div');
            alerta.id = 'alertaValidacionJS';
            alerta.className = 'alert alert-danger alert-dismissible fade show';
            alerta.innerHTML = `
                <strong>Revisa los siguientes campos:</strong>
                <ul class="mb-0 mt-1">${errores.map((err) => `<li>${err}</li>`).join('')}</ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            `;
            form.prepend(alerta);
        }
    });
});