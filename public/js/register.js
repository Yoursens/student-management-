// register.js

function togglePass(id, iconId) {
    const pw   = document.getElementById(id);
    const icon = document.getElementById(iconId);

    if (pw.type === 'password') {
        pw.type        = 'text';
        icon.className = 'bi bi-eye-slash-fill';
    } else {
        pw.type        = 'password';
        icon.className = 'bi bi-eye-fill';
    }
}

function checkStrength(val) {
    const segs  = ['s1', 's2', 's3', 's4'].map(id => document.getElementById(id));
    const label = document.getElementById('strength-label');

    let score = 0;
    if (val.length >= 8)            score++;
    if (/[A-Z]/.test(val))          score++;
    if (/[0-9]/.test(val))          score++;
    if (/[^A-Za-z0-9]/.test(val))  score++;

    const colors = ['#fc8181', '#f6ad55', '#68d391', '#48bb78'];
    const labels = ['Weak', 'Fair', 'Good', 'Strong'];

    segs.forEach((s, i) => {
        s.style.background = i < score ? colors[score - 1] : '#cde3f5';
    });

    if (val.length === 0) {
        label.textContent = 'Enter a password';
        label.style.color = '#6b7fa3';
    } else {
        label.textContent = labels[score - 1] || 'Weak';
        label.style.color = colors[score - 1] || colors[0];
    }
}