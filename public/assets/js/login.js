
(function () {
    'use strict';

    const form            = document.getElementById('loginForm');
    const emailInput      = document.getElementById('email');
    const passwordInput   = document.getElementById('password');
    const submitBtn       = document.getElementById('submitBtn');
    const toggleBtn       = document.getElementById('togglePassword');
    const emailFeedback   = document.getElementById('emailFeedback');
    const passwordFeedback= document.getElementById('passwordFeedback');
    const alertContainer  = document.getElementById('alertContainer');

    // Helpers
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert-custom alert-${type}`;
        alertDiv.innerHTML = `
            <i class="fas ${type === 'error' ? 'fa-exclamation-triangle' : 'fa-check-circle'}"></i>
            <span>${escapeHtml(message)}</span>
            <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
        `;
        alertContainer.appendChild(alertDiv);
        setTimeout(() => { if (alertDiv.parentElement) alertDiv.remove(); }, 5000);
    }

    function updateFieldState(input, isValid) {
        const shell = input ? input.closest('.field-shell') : null;
        if (!shell) return;

        shell.classList.remove('is-valid', 'is-invalid');
        if (input.classList.contains('is-valid') || input.classList.contains('is-invalid')) {
            shell.classList.add(isValid ? 'is-valid' : 'is-invalid');
        }
    }

    function captureFlashMessages() {
        const errorDiv   = document.querySelector('[data-flash="error"]');
        const successDiv = document.querySelector('[data-flash="success"]');
        if (errorDiv)   showAlert('error',   errorDiv.textContent);
        if (successDiv) showAlert('success', successDiv.textContent);
    }

    // Validation 
    function isValidEmail(email) {
        return /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/.test(email.trim());
    }

    function validateEmail() {
        const email = emailInput.value;
        if (!email) {
            emailInput.classList.add('is-invalid');
            emailInput.classList.remove('is-valid');
            updateFieldState(emailInput, false);
            emailFeedback.textContent = 'Email address is required';
            emailFeedback.style.display = 'flex';
            return false;
        }
        if (!isValidEmail(email)) {
            emailInput.classList.add('is-invalid');
            emailInput.classList.remove('is-valid');
            updateFieldState(emailInput, false);
            emailFeedback.textContent = 'Enter a valid email (e.g., name@example.com)';
            emailFeedback.style.display = 'flex';
            return false;
        }
        emailInput.classList.remove('is-invalid');
        emailInput.classList.add('is-valid');
        updateFieldState(emailInput, true);
        emailFeedback.style.display = 'none';
        return true;
    }

    function validatePassword() {
        const password = passwordInput.value;
        if (!password) {
            passwordInput.classList.add('is-invalid');
            passwordInput.classList.remove('is-valid');
            updateFieldState(passwordInput, false);
            passwordFeedback.textContent = 'Password is required';
            passwordFeedback.style.display = 'flex';
            return false;
        }
        if (password.length < 4) {
            passwordInput.classList.add('is-invalid');
            passwordInput.classList.remove('is-valid');
            updateFieldState(passwordInput, false);
            passwordFeedback.textContent = 'Password must be at least 4 characters';
            passwordFeedback.style.display = 'flex';
            return false;
        }
        passwordInput.classList.remove('is-invalid');
        passwordInput.classList.add('is-valid');
        updateFieldState(passwordInput, true);
        passwordFeedback.style.display = 'none';
        return true;
    }

    // Real-time validation 
    if (emailInput) {
        emailInput.addEventListener('input', validateEmail);
        emailInput.addEventListener('blur',  validateEmail);
    }
    if (passwordInput) {
        passwordInput.addEventListener('input', validatePassword);
        passwordInput.addEventListener('blur',  validatePassword);
    }

    //  Password toggle 
    if (toggleBtn && passwordInput) {
        const icon = toggleBtn.querySelector('i');
        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            if (icon) icon.className = isPassword ? 'far fa-eye-slash' : 'far fa-eye';
            this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            passwordInput.focus();
        });
    }

    // Form submission 
    let isSubmitting = false;

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const isEmailValid    = validateEmail();
            const isPasswordValid = validatePassword();

            if (!isEmailValid || !isPasswordValid) {
                if (!isEmailValid && emailInput)       emailInput.focus();
                else if (!isPasswordValid && passwordInput) passwordInput.focus();
                return;
            }

            if (isSubmitting) return;
            isSubmitting = true;

            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner"></span><span> Signing in...</span>';

            form.submit();

            setTimeout(() => {
                if (isSubmitting) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    isSubmitting = false;
                }
            }, 10000);
        });
    }

    // Restore button state on bfcache restore
    window.addEventListener('pageshow', function () {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i><span>Sign In</span>';
            isSubmitting = false;
        }
    });

    // Autofill check
    if (emailInput    && emailInput.value)    validateEmail();
    if (passwordInput && passwordInput.value) validatePassword();

    captureFlashMessages();
})();
