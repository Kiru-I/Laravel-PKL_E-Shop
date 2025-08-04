document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation
    document.querySelector('.add-product-container').classList.add('fade-in');

    // Animate form groups
    const formGroups = document.querySelectorAll('.form-group');
    formGroups.forEach((group, index) => {
        group.style.opacity = '0';
        group.style.transform = 'translateY(20px)';
        group.style.transition = 'all 0.6s ease-out';

        setTimeout(() => {
            group.style.opacity = '1';
            group.style.transform = 'translateY(0)';
        }, 200 + (index * 100));
    });

    // Enhanced input interactions
    const inputs = document.querySelectorAll('.modern-input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });

        // Real-time validation feedback
        input.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.style.borderColor = 'rgba(76, 175, 80, 0.6)';
            } else {
                this.style.borderColor = 'rgba(220, 53, 69, 0.6)';
            }
        });
    });

    // Price formatting
    const priceInput = document.getElementById('harga');
    if (priceInput) {
        priceInput.addEventListener('input', function() {
            // Remove non-numeric characters except for the value itself
            let value = this.value.replace(/[^\d]/g, '');
            this.value = value;
        });

        priceInput.addEventListener('blur', function() {
            if (this.value) {
                // Add visual feedback for price formatting
                const value = parseInt(this.value);
                if (value > 0) {
                    this.style.borderColor = 'rgba(76, 175, 80, 0.6)';
                }
            }
        });
    }

    // Form submission with loading state
    document.getElementById('productForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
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

    // Auto-resize textarea
    const textarea = document.getElementById('deskripsi');
    if (textarea) {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    }

    // Add smooth scroll to validation errors
    if (document.querySelector('.modern-alert.error')) {
        document.querySelector('.modern-alert.error').scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }
});
