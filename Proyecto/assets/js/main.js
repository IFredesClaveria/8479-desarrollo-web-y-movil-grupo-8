

document.addEventListener('DOMContentLoaded', () => {
    console.log('El Mariachi Frontend listo.');

    // Actualizar badge del carrito desde localStorage si existe
    updateCartBadge();
});


 // Función para actualizar el contador de ítems en la barra de navegación
 
function updateCartBadge() {
    const cart = JSON.parse(localStorage.getItem('mariachi_cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.cantidad, 0);
    const cartBadge = document.getElementById('cart-badge');
    if (cartBadge) {
        cartBadge.textContent = totalItems;
    }
}
