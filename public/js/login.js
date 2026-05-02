// login.js

function togglePass() {
    const pw   = document.getElementById('password');
    const icon = document.getElementById('eye-icon');

    if (pw.type === 'password') {
        pw.type        = 'text';
        icon.className = 'bi bi-eye-slash-fill';
    } else {
        pw.type        = 'password';
        icon.className = 'bi bi-eye-fill';
    }
}