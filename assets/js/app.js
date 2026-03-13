document.addEventListener('DOMContentLoaded', () => {
    updateCartBadge();
});

async function updateCartBadge() {
    try {
        const data = await Api.get('/cart.php');
        const badge = document.getElementById('cart-badge');

        if (badge) {
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
    } catch (error) {
        console.log('Could not update cart badge (guest or empty)');
    }
}

async function addToCart(productId, quantity = 1) {
    try {
        await Api.post('/cart.php', { product_id: productId, quantity: quantity });
        showToast('Added to cart!');
        updateCartBadge();
    } catch (error) {
        showToast(error.message, 'error');
    }
}
