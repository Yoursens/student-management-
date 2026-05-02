document.addEventListener('DOMContentLoaded', function () {

    // Counter animation
    document.querySelectorAll('.counter').forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 1000;
        const step = target / (duration / 16);
        let current = 0;
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            counter.textContent = Math.floor(current);
        }, 16);
    });

    // Theme toggle
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);

        themeToggle.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            updateThemeIcon(next);
        });
    }

    function updateThemeIcon(theme) {
        if (!themeToggle) return;
        const icon = themeToggle.querySelector('i');
        if (icon) {
            icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }
    }

    // Search
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.student-card').forEach(card => {
                card.style.display = card.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    }
});

// Delete handler
function handleDelete(studentId, studentName) {
    const modal = createConfirmModal(
        'Delete Student',
        `Are you sure you want to delete <strong>${studentName}</strong>?<br>This action cannot be undone.`,
        'danger'
    );
    modal.onConfirm = function () {
        window.location.href = '/students/delete/' + studentId;
    };
    modal.show();
}

// Logout handler
function handleLogout() {
    const modal = createConfirmModal('Confirm Logout', 'Are you sure you want to log out?', 'warning');
    modal.onConfirm = function () {
        window.location.href = '/logout';
    };
    modal.show();
}

// View student
function viewStudent(id) {
    window.location.href = '/students/edit/' + id;
}

// Modal
function createConfirmModal(title, message, type = 'info') {
    const existing = document.getElementById('customConfirmModal');
    if (existing) existing.remove();

    const modal = document.createElement('div');
    modal.id = 'customConfirmModal';
    modal.innerHTML = `
        <div style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);backdrop-filter:blur(4px);z-index:9999;display:flex;align-items:center;justify-content:center;">
            <div style="background:white;border-radius:1rem;box-shadow:0 20px 25px rgba(0,0,0,0.3);max-width:450px;width:90%;overflow:hidden;animation:modalIn 0.3s ease;">
                <div style="padding:1.5rem;background:${type === 'danger' ? 'linear-gradient(135deg,#EF4444,#DC2626)' : 'linear-gradient(135deg,#F59E0B,#D97706)'};color:white;">
                    <h3 style="margin:0;font-size:1.4rem;font-weight:700;">${title}</h3>
                </div>
                <div style="padding:2rem 1.5rem;color:#1F2937;font-size:1rem;line-height:1.6;">${message}</div>
                <div style="padding:1rem 1.5rem;display:flex;gap:1rem;justify-content:flex-end;background:#F9FAFB;border-top:1px solid #E5E7EB;">
                    <button id="modalCancel" style="padding:0.75rem 1.5rem;border:none;border-radius:0.5rem;background:#E5E7EB;color:#4B5563;font-weight:600;cursor:pointer;">Cancel</button>
                    <button id="modalConfirm" style="padding:0.75rem 1.5rem;border:none;border-radius:0.5rem;background:${type === 'danger' ? '#EF4444' : '#F59E0B'};color:white;font-weight:600;cursor:pointer;">Confirm</button>
                </div>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    const hide = () => modal.remove();
    modal.querySelector('#modalCancel').addEventListener('click', hide);
    modal.querySelector('#modalConfirm').addEventListener('click', () => {
        if (modal.onConfirm) modal.onConfirm();
        hide();
    });

    modal.show = () => {};
    return modal;
}

window.handleDelete = handleDelete;
window.handleLogout = handleLogout;
window.viewStudent = viewStudent;