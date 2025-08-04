document.addEventListener('DOMContentLoaded', function() {
    // Confirm delete functionality
    window.confirmDelete = function(productName) {
        return confirm(`Apakah Anda yakin ingin menghapus produk "${productName}"?\n\nTindakan ini tidak dapat dibatalkan.`);
    };

    // Add loading state to buy buttons
    const buyButtons = document.querySelectorAll('.btn-buy:not(.disabled)');
    buyButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!this.classList.contains('disabled')) {
                const originalContent = this.innerHTML;
                this.innerHTML = '<span class="loading-spinner"></span>Memproses...';
                this.style.pointerEvents = 'none';

                // Reset after 3 seconds if no redirect occurs
                setTimeout(() => {
                    this.innerHTML = originalContent;
                    this.style.pointerEvents = 'auto';
                }, 3000);
            }
        });
    });

    // Add loading state to delete buttons
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        const form = button.closest('form');
        form.addEventListener('submit', function(e) {
            if (confirmDelete(button.dataset.productName || 'produk ini')) {
                button.innerHTML = '<span class="loading-spinner"></span>Menghapus...';
                button.disabled = true;
            } else {
                e.preventDefault();
            }
        });
    });

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // Add hover effects for product cards
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Lazy loading for images (if you add product images later)
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '50px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe product cards for entrance animations
    productCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
        card.style.transitionDelay = `${index * 0.1}s`;
        observer.observe(card);
    });

    // Add keyboard navigation for accessibility
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            // Close any modals or overlays
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 300);
            });
        }
    });

    // Track product interactions for analytics (placeholder)
    function trackProductView(productId, productName) {
        // Add your analytics tracking code here
        console.log(`Product viewed: ${productName} (ID: ${productId})`);
    }

    function trackProductPurchaseAttempt(productId, productName) {
        // Add your analytics tracking code here
        console.log(`Purchase attempted: ${productName} (ID: ${productId})`);
    }

    // Add smooth scrolling to top button (if needed)
    function addScrollToTop() {
        if (window.scrollY > 300) {
            if (!document.querySelector('.scroll-to-top')) {
                const scrollBtn = document.createElement('button');
                scrollBtn.className = 'scroll-to-top';
                scrollBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
                scrollBtn.style.cssText = `
                    position: fixed;
                    bottom: 2rem;
                    right: 2rem;
                    width: 50px;
                    height: 50px;
                    border-radius: 50%;
                    background: linear-gradient(135deg, #dc3545, #c82333);
                    border: none;
                    color: white;
                    cursor: pointer;
                    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
                    transition: all 0.3s ease;
                    z-index: 1000;
                `;

                scrollBtn.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                scrollBtn.addEventListener('mouseenter', () => {
                    scrollBtn.style.transform = 'translateY(-3px)';
                    scrollBtn.style.boxShadow = '0 8px 25px rgba(220, 53, 69, 0.4)';
                });

                scrollBtn.addEventListener('mouseleave', () => {
                    scrollBtn.style.transform = 'translateY(0)';
                    scrollBtn.style.boxShadow = '0 4px 15px rgba(220, 53, 69, 0.3)';
                });

                document.body.appendChild(scrollBtn);
            }
        } else {
            const scrollBtn = document.querySelector('.scroll-to-top');
            if (scrollBtn) {
                scrollBtn.remove();
            }
        }
    }

    window.addEventListener('scroll', addScrollToTop);
});
