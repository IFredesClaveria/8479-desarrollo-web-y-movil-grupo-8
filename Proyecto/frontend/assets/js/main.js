
const API\_BASE\_URL = 'http://localhost:8000/api/v1';

document.addEventListener('DOMContentLoaded', () => {
    console.log('El Mariachi Frontend listo.');

    // Actualizar badge del carrito desde localStorage si existe
    updateCartBadge();

    // Actualizar estado del navbar según sesión
    checkSessionNavbar();

});

// Función para actualizar el contador de ítems en el navbar
 
function updateCartBadge() {
    const cart = JSON.parse(localStorage.getItem('mariachi_cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.cantidad, 0);
    const cartBadge = document.getElementById('cart-badge');
    if (cartBadge) {
        cartBadge.textContent = totalItems;
    }
}

// Función para cambiar "Inciar Sesión" por el nombre de usuario si hay token activo

function checkSessionNavbar() {
    const token = localStorage.getItem('access_token');
    const userName = localStorage.getItem('user_name');
    const authBtn = document.getElementById('nav-auth-btn');

    if(token && userName && authBtn) {
        authBtn.innerHTML = `<i class = "bi bi-person-circle me-1"></i> ${userName}`;
        authBtn.href = 'perfil.php';
        authBtn.removeAttribute('data-bs-toggle');
    }
}

// Función para formatear dinero en CLP

function formatCLP(amount){
    return new Intl.NumberFormat('es-CL', {style: 'currency', currency: 'CLP'}).format(amount);   
}