// forgot_password.js

/**
 * Called on form submit.
 * Shows the success state and injects the submitted email.
 */
document.addEventListener('DOMContentLoaded', function () {
    const form        = document.getElementById('forgot-form');
    const formState   = document.getElementById('form-state');
    const successState = document.getElementById('success-state');
    const sentEmail   = document.getElementById('sent-email');
    const submitBtn   = document.getElementById('submit-btn');

    if (form) {
        form.addEventListener('submit', function (e) {
            // Show loading state on button
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Sending…';

            // For pure front-end demo: show success after brief delay
            // In production, remove this block and let the server handle redirect
            /*
            e.preventDefault();
            const email = document.getElementById('email').value;

            setTimeout(() => {
                sentEmail.textContent = email;
                formState.style.display   = 'none';
                successState.style.display = 'block';
            }, 1200);
            */
        });
    }
});

/**
 * Resend email — resets back to form state.
 */
function resend() {
    const formState    = document.getElementById('form-state');
    const successState = document.getElementById('success-state');

    successState.style.display = 'none';
    formState.style.display    = 'block';
}