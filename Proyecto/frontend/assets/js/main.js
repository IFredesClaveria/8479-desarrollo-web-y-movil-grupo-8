
const API_BASE_URL = 'http://localhost:8000/api/v1';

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

    if (authBtn) {
        if (token && userName) {
            // Sesión activa -> Redirige a perfil.php
            authBtn.innerHTML = `<i class="bi bi-person-circle me-1"></i> ${userName}`;
            authBtn.classList.remove('btn-gold', 'text-dark');
            authBtn.classList.add('btn-light', 'text-mariachi', 'fw-bold');
            authBtn.href = 'perfil.php';
        } else {
            authBtn.innerHTML = `<i class="bi bi-person-circle me-1"></i> Iniciar Sesión`;
            authBtn.classList.remove('btn-light', 'text-mariachi');
            authBtn.classList.add('btn-gold', 'text-dark', 'fw-bold');
            authBtn.href = 'login.php';
        }
    }
    
    const userRole = localStorage.getItem('user_role');
    const adminItem = document.getElementById('nav-admin-item');
    if (adminItem) {
        if (token && userRole === 'admin') {
            adminItem.classList.remove('d-none');
        } else {
            adminItem.classList.add('d-none');
        }
    }
}

// Función para formatear dinero en CLP

function formatCLP(amount){
    return new Intl.NumberFormat('es-CL', {style: 'currency', currency: 'CLP'}).format(amount);   
}

// Función global para el Logout
function logout() {
    localStorage.removeItem('access_token');
    localStorage.removeItem('user_name');
    localStorage.removeItem('user_role');

    window.location.href = 'index.php';
}