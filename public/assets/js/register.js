
(function () {
    'use strict';

    const form         = document.getElementById('registerForm');
    const usernameInput= document.getElementById('username');
    const emailInput   = document.getElementById('email');
    const passwordInput= document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    const submitBtn    = document.getElementById('registerBtn');
    const alertContainer = document.getElementById('alertContainer');

    const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;

    // Helpers 
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert-custom mb-3';
        alertDiv.style.background   = type === 'error' ? '#fed7d7' : '#c6f6d5';
        alertDiv.style.color        = type === 'error' ? '#9b2c2c' : '#22543d';
        alertDiv.style.borderLeft   = `4px solid ${type === 'error' ? '#f56565' : '#48bb78'}`;
        alertDiv.innerHTML = `
            <i class="bi ${type === 'error' ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill'}"></i>
            <span>${escapeHtml(message)}</span>
            <button type="button" class="ms-auto" style="background:none;border:none;font-size:1.25rem;cursor:pointer;" onclick="this.parentElement.remove()">&times;</button>
        `;
        alertContainer.appendChild(alertDiv);
        setTimeout(() => { if (alertDiv.parentElement) alertDiv.remove(); }, 5000);
    }

    function captureFlashMessages() {
        const errorDiv   = document.querySelector('[data-flash="error"]');
        const successDiv = document.querySelector('[data-flash="success"]');
        if (errorDiv)   showAlert('error',   errorDiv.textContent);
        if (successDiv) showAlert('success', successDiv.textContent);
    }

    // Field state helpers 
    function setError(input, message) {
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        const errorDiv = document.getElementById(input.id + 'Error');
        if (errorDiv) { errorDiv.textContent = message; errorDiv.classList.remove('d-none'); }
        const group = input.closest('.input-group-custom');
        if (group) group.style.borderColor = '#f56565';
    }

    function setValid(input) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        const errorDiv = document.getElementById(input.id + 'Error');
        if (errorDiv) errorDiv.classList.add('d-none');
        const group = input.closest('.input-group-custom');
        if (group) group.style.borderColor = '#e2e8f0';
    }

    // Validators 
    function validateUsername() {
        const val = usernameInput.value.trim();
        if (!val)                        { setError(usernameInput, 'Username is required'); return false; }
        if (!usernameRegex.test(val))    { setError(usernameInput, 'Username must be 3-20 characters: letters, numbers, underscores only'); return false; }
        setValid(usernameInput);
        return true;
    }

    function validateEmail() {
        const val = emailInput.value.trim();
        if (!val)                                         { setError(emailInput, 'Email address is required'); return false; }
        if (!/^[^\s@]+@([^\s@]+\.)+[^\s@]+$/.test(val)) { setError(emailInput, 'Enter a valid email address'); return false; }
        setValid(emailInput);
        return true;
    }

    function validatePassword() {
        const val = passwordInput.value;
        if (!val)          { setError(passwordInput, 'Password is required'); return false; }
        if (val.length < 6){ setError(passwordInput, 'Password must be at least 6 characters'); return false; }
        setValid(passwordInput);
        return true;
    }

    function validateConfirmPassword() {
        const val = confirmInput.value;
        if (!val)                          { setError(confirmInput, 'Please confirm your password'); return false; }
        if (passwordInput.value !== val)   { setError(confirmInput, 'Passwords do not match'); return false; }
        setValid(confirmInput);
        return true;
    }

    // Real-time events 
    if (usernameInput) { usernameInput.addEventListener('input', validateUsername); usernameInput.addEventListener('blur', validateUsername); }
    if (emailInput)    { emailInput.addEventListener('input', validateEmail);       emailInput.addEventListener('blur', validateEmail); }
    if (passwordInput) {
        passwordInput.addEventListener('input', () => { validatePassword(); if (confirmInput.value) validateConfirmPassword(); });
        passwordInput.addEventListener('blur',  validatePassword);
    }
    if (confirmInput) { confirmInput.addEventListener('input', validateConfirmPassword); confirmInput.addEventListener('blur', validateConfirmPassword); }

    // Password toggles 
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon  = this.querySelector('i');
            const shown = input.type === 'password';
            input.type = shown ? 'text' : 'password';
            icon.classList.toggle('bi-eye',       !shown);
            icon.classList.toggle('bi-eye-slash',  shown);
            input.focus();
        });
    });

    // Form submit 
    let isSubmitting = false;

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const ok = validateUsername() & validateEmail() & validatePassword() & validateConfirmPassword();
            if (!ok) {
                const first = document.querySelector('.is-invalid');
                if (first) { first.scrollIntoView({ behavior: 'smooth', block: 'center' }); first.focus(); }
                return;
            }

            if (isSubmitting) return;
            isSubmitting = true;

            const orig = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-sm"></span><span> Creating account...</span>';

            try { form.submit(); } catch (err) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = orig;
                isSubmitting = false;
                showAlert('error', 'Network error. Please try again.');
            }
        });

        form.addEventListener('reset', () => {
            setTimeout(() => {
                document.querySelectorAll('.form-control-custom').forEach(i => i.classList.remove('is-valid', 'is-invalid'));
            }, 10);
        });
    }

    // Autofill check
    if (usernameInput && usernameInput.value) validateUsername();
    if (emailInput    && emailInput.value)    validateEmail();
    if (passwordInput && passwordInput.value) validatePassword();
    if (confirmInput  && confirmInput.value)  validateConfirmPassword();

    window.addEventListener('pageshow', () => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-person-plus-fill"></i><span>Create Account</span>';
            isSubmitting = false;
        }
    });

    captureFlashMessages();
})();