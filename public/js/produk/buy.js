document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantity');
    const displayQuantity = document.getElementById('displayQuantity');
    const totalPrice = document.getElementById('totalPrice');

    // Add fade-in animation
    document.querySelector('.purchase-container').classList.add('fade-in');

    // Update total price
    function updateTotal() {
        const quantity = parseInt(quantityInput.value) || 1;
        const total = unitPrice * quantity;

        displayQuantity.textContent = quantity;
        totalPrice.textContent = 'Rp' + total.toLocaleString('id-ID');
    }

    // Quantity change function
    window.changeQuantity = function(change) {
        const currentValue = parseInt(quantityInput.value) || 1;
        const newValue = Math.max(1, Math.min(maxStock, currentValue + change));

        quantityInput.value = newValue;
        updateTotal();

        // Add visual feedback
        const selector = document.querySelector('.quantity-selector');
        selector.style.transform = 'scale(1.02)';
        setTimeout(() => {
            selector.style.transform = 'scale(1)';
        }, 150);
    };

    // Listen for input changes
    quantityInput.addEventListener('input', function() {
        const value = Math.max(1, Math.min(maxStock, parseInt(this.value) || 1));
        this.value = value;
        updateTotal();
    });

    // Form submission with loading state
    document.getElementById('purchaseForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('.purchase-btn');
        if (!submitBtn.disabled) {
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;

            // Re-enable after 10 seconds as fallback
            setTimeout(() => {
                submitBtn.classList.remove('btn-loading');
                submitBtn.disabled = false;
            }, 10000);
        }
    });

    // Initialize
    updateTotal();
});
