document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    function setupPasswordToggle(toggleId, inputId) {
        const toggle = document.getElementById(toggleId);
        const input = document.getElementById(inputId);

        if (toggle && input) {
            toggle.addEventListener('click', function() {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);

                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        }
    }

    setupPasswordToggle('togglePassword', 'password');
    setupPasswordToggle('toggleConfirmPassword', 'password_confirmation');

    // Password strength checker
    const passwordInput = document.getElementById('password');
    const strengthDiv = document.getElementById('passwordStrength');
    const strengthMeter = strengthDiv.querySelector('.strength-meter');
    const strengthText = strengthDiv.querySelector('.strength-text');

    function checkPasswordStrength(password) {
        let score = 0;
        let feedback = [];

        if (password.length >= 8) score++;
        else feedback.push('minimal 8 karakter');

        if (/[a-z]/.test(password)) score++;
        else feedback.push('huruf kecil');

        if (/[A-Z]/.test(password)) score++;
        else feedback.push('huruf besar');

        if (/[0-9]/.test(password)) score++;
        else feedback.push('angka');

        if (/[^A-Za-z0-9]/.test(password)) score++;
        else feedback.push('karakter khusus');

        // Update visual strength meter
        strengthMeter.className = 'strength-meter';
        if (score < 2) {
            strengthMeter.classList.add('strength-weak');
            strengthText.textContent = `Lemah - Perlu: ${feedback.join(', ')}`;
            strengthText.style.color = '#dc3545';
        } else if (score < 3) {
            strengthMeter.classList.add('strength-medium');
            strengthText.textContent = `Sedang - Perlu: ${feedback.join(', ')}`;
            strengthText.style.color = '#ffc107';
        } else if (score < 4) {
            strengthMeter.classList.add('strength-good');
            strengthText.textContent = 'Bagus - Password cukup kuat';
            strengthText.style.color = '#20c997';
        } else {
            strengthMeter.classList.add('strength-strong');
            strengthText.textContent = 'Sangat Kuat - Password sangat aman';
            strengthText.style.color = '#28a745';
        }

        return score;
    }

    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            if (password.length > 0) {
                strengthDiv.style.display = 'block';
                checkPasswordStrength(password);
            } else {
                strengthDiv.style.display = 'none';
            }
            checkPasswordMatch();
        });
    }

    // Password confirmation checker
    const confirmPasswordInput = document.getElementById('password_confirmation');
    const passwordMatchDiv = document.getElementById('passwordMatch');

    function checkPasswordMatch() {
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (confirmPassword.length > 0) {
            passwordMatchDiv.style.display = 'flex';
            if (password === confirmPassword) {
                passwordMatchDiv.className = 'password-match match';
                passwordMatchDiv.innerHTML = '<i class="fas fa-check-circle"></i> Password cocok';
                confirmPasswordInput.classList.remove('is-invalid');
                confirmPasswordInput.classList.add('is-valid');
            } else {
                passwordMatchDiv.className = 'password-match no-match';
                passwordMatchDiv.innerHTML = '<i class="fas fa-times-circle"></i> Password tidak cocok';
                confirmPasswordInput.classList.remove('is-valid');
                confirmPasswordInput.classList.add('is-invalid');
            }
        } else {
            passwordMatchDiv.style.display = 'none';
            confirmPasswordInput.classList.remove('is-valid', 'is-invalid');
        }
    }

    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', checkPasswordMatch);
    }

    // Form submission with loading state
    const registerForm = document.getElementById('registerForm');
    const registerBtn = document.getElementById('registerBtn');
    const btnText = registerBtn.querySelector('.btn-text');

    if (registerForm && registerBtn) {
        registerForm.addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;

            // Basic validation
            if (password !== confirmPassword) {
                e.preventDefault();
                confirmPasswordInput.style.animation = 'shake 0.5s ease-in-out';
                setTimeout(() => confirmPasswordInput.style.animation = '', 500);
                return;
            }

            // Show loading state
            registerBtn.disabled = true;
            btnText.innerHTML = '<span class="loading-spinner"></span>Mendaftar...';

            // Re-enable after 10 seconds as fallback
            setTimeout(() => {
                registerBtn.disabled = false;
                btnText.innerHTML = 'Daftar Sekarang';
            }, 10000);
        });
    }

    // Enhanced form validation
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateInput(this);
        });

        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                validateInput(this);
            }
        });
    });

    function validateInput(input) {
        const value = input.value.trim();
        let isValid = input.checkValidity() && value !== '';

        // Special validation for name
        if (input.id === 'name') {
            isValid = isValid && value.length >= 2;
        }

        // Special validation for email
        if (input.id === 'email') {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            isValid = isValid && emailRegex.test(value);
        }

        input.classList.toggle('is-valid', isValid);
        input.classList.toggle('is-invalid', !isValid);
    }

    // Auto-focus first input
    const firstInput = document.getElementById('name');
    if (firstInput && !firstInput.value) {
        firstInput.focus();
    }

    // Keyboard navigation enhancement
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && e.target.type !== 'submit') {
            const form = e.target.closest('form');
            if (form) {
                const inputs = Array.from(form.querySelectorAll('input:not([type="submit"])'));
                const index = inputs.indexOf(e.target);
                if (index > -1 && index < inputs.length - 1) {
                    e.preventDefault();
                    inputs[index + 1].focus();
                }
            }
        }
    });

    // Auto-hide alerts after 7 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 300);
        }, 7000);
    });

    // Real-time email validation
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('input', function() {
            const email = this.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (email.length > 0) {
                if (emailRegex.test(email)) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            } else {
                this.classList.remove('is-valid', 'is-invalid');
            }
        });
    }
});
