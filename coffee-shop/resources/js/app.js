import './bootstrap';

// Cart counter update
window.updateCartCounter = function() {
    fetch('/cart/count')
        .then(response => response.json())
        .then(data => {
            const counter = document.getElementById('cart-counter');
            if (counter) {
                counter.textContent = data.count;
                if (data.count > 0) {
                    counter.classList.remove('hidden');
                } else {
                    counter.classList.add('hidden');
                }
            }
        });
};

// Add to cart
window.addToCart = function(productId, quantity = 1) {
    const button = event.target;
    button.disabled = true;
    button.innerHTML = '<span class="spinner"></span>';
    
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ product_id: productId, quantity: quantity })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Product added to cart!', 'success');
            updateCartCounter();
        } else {
            showToast(data.message || 'Failed to add to cart', 'error');
        }
        button.disabled = false;
        button.innerHTML = 'Add to Cart';
    })
    .catch(error => {
        showToast('An error occurred', 'error');
        button.disabled = false;
        button.innerHTML = 'Add to Cart';
    });
};

// Update cart quantity
window.updateCartQuantity = function(cartId, quantity) {
    fetch('/cart/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ cart_id: cartId, quantity: quantity })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            showToast(data.message || 'Failed to update cart', 'error');
        }
    });
};

// Remove from cart
window.removeFromCart = function(cartId) {
    if (!confirm('Remove this item from cart?')) return;
    
    fetch('/cart/remove', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ cart_id: cartId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Item removed from cart', 'success');
            location.reload();
        } else {
            showToast(data.message || 'Failed to remove item', 'error');
        }
    });
};

// Toast notification
window.showToast = function(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast px-6 py-4 rounded-lg shadow-lg text-white ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 
        'bg-blue-500'
    }`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
};

// Star rating
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.star-rating .star');
    const ratingInput = document.getElementById('rating-input');
    
    stars.forEach((star, index) => {
        star.addEventListener('click', function() {
            const rating = index + 1;
            if (ratingInput) {
                ratingInput.value = rating;
            }
            
            stars.forEach((s, i) => {
                if (i < rating) {
                    s.classList.add('filled');
                } else {
                    s.classList.remove('filled');
                }
            });
        });
    });
    
    // Back to top button
    const backToTop = document.getElementById('back-to-top');
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTop.classList.remove('hidden');
            } else {
                backToTop.classList.add('hidden');
            }
        });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
    
    // Auto-slide promo
    const promoSlider = document.getElementById('promo-slider');
    if (promoSlider) {
        let currentSlide = 0;
        const slides = promoSlider.querySelectorAll('.promo-slide');
        
        setInterval(() => {
            slides[currentSlide].classList.add('hidden');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.remove('hidden');
        }, 4000);
    }
});
