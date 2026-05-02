/* ============================================================
   EduTrack Students Index - Interactive Functions
   ============================================================ */

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initializeAnimations();
    initializeTooltips();
    initializeSearch();
});

/* ============================================================
   Animation Handlers
   ============================================================ */

function initializeAnimations() {
    // Stagger animation for table rows
    const rows = document.querySelectorAll('.student-row');
    rows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            row.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
            row.style.opacity = '1';
            row.style.transform = 'translateY(0)';
        }, index * 50);
    });

    // Pulse animation for stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        setTimeout(() => {
            card.style.animation = 'pulse 0.6s ease';
        }, index * 100);
    });
}

/* ============================================================
   Tooltip Initialization
   ============================================================ */

function initializeTooltips() {
    // Add Bootstrap tooltip initialization if using Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        // Simple native tooltip - Bootstrap tooltips would need Bootstrap JS
        tooltipTriggerEl.addEventListener('mouseenter', function() {
            this.setAttribute('data-original-title', this.getAttribute('title'));
        });
    });
}

/* ============================================================
   Search Functionality (Optional Enhancement)
   ============================================================ */

function initializeSearch() {
    // You can add a search bar functionality here
    // This is a placeholder for future enhancement
    const searchInput = document.getElementById('studentSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            filterStudents(e.target.value);
        });
    }
}

function filterStudents(searchTerm) {
    const rows = document.querySelectorAll('.student-row');
    const term = searchTerm.toLowerCase();
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(term)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

/* ============================================================
   Delete Handler with SweetAlert-style Confirmation
   ============================================================ */

function handleDelete(studentId, studentName) {
    // Create custom modal instead of browser confirm
    const modal = createConfirmModal(
        'Delete Student',
        `Are you sure you want to delete <strong>${studentName}</strong>?<br>This action cannot be undone.`,
        'danger'
    );
    
    modal.onConfirm = function() {
        // Show loading state
        showLoadingOverlay();
        
        // Redirect to delete endpoint
        window.location.href = '/students/delete/' + studentId;
    };
    
    modal.show();
}

/* ============================================================
   Logout Handler
   ============================================================ */

function handleLogout() {
    const modal = createConfirmModal(
        'Confirm Logout',
        'Are you sure you want to log out?',
        'warning'
    );
    
    modal.onConfirm = function() {
        window.location.href = '/logout';
    };
    
    modal.show();
}

/* ============================================================
   Custom Confirmation Modal
   ============================================================ */

function createConfirmModal(title, message, type = 'info') {
    // Remove existing modal if any
    const existingModal = document.getElementById('customConfirmModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Create modal HTML
    const modal = document.createElement('div');
    modal.id = 'customConfirmModal';
    modal.className = 'custom-modal';
    modal.innerHTML = `
        <div class="modal-overlay"></div>
        <div class="modal-container">
            <div class="modal-header modal-${type}">
                <h3>${title}</h3>
            </div>
            <div class="modal-body">
                <p>${message}</p>
            </div>
            <div class="modal-footer">
                <button class="btn-modal btn-cancel">Cancel</button>
                <button class="btn-modal btn-confirm btn-${type}">Confirm</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Add styles
    addModalStyles();
    
    // Event handlers
    const cancelBtn = modal.querySelector('.btn-cancel');
    const confirmBtn = modal.querySelector('.btn-confirm');
    const overlay = modal.querySelector('.modal-overlay');
    
    const hideModal = () => {
        modal.classList.remove('show');
        setTimeout(() => modal.remove(), 300);
    };
    
    cancelBtn.addEventListener('click', hideModal);
    overlay.addEventListener('click', hideModal);
    
    confirmBtn.addEventListener('click', () => {
        if (modal.onConfirm) {
            modal.onConfirm();
        }
        hideModal();
    });
    
    // Show modal
    setTimeout(() => modal.classList.add('show'), 10);
    
    return modal;
}

function addModalStyles() {
    if (document.getElementById('modalStyles')) return;
    
    const style = document.createElement('style');
    style.id = 'modalStyles';
    style.textContent = `
        .custom-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .custom-modal.show {
            opacity: 1;
        }
        
        .modal-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
        }
        
        .modal-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            width: 90%;
            overflow: hidden;
            animation: modalSlideIn 0.3s ease;
        }
        
        @keyframes modalSlideIn {
            from {
                transform: translate(-50%, -60%);
                opacity: 0;
            }
            to {
                transform: translate(-50%, -50%);
                opacity: 1;
            }
        }
        
        .modal-header {
            padding: 1.5rem;
            color: white;
        }
        
        .modal-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .modal-danger {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
        }
        
        .modal-warning {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        }
        
        .modal-info {
            background: linear-gradient(135deg, #4F46E5 0%, #4338CA 100%);
        }
        
        .modal-body {
            padding: 2rem 1.5rem;
            color: #1F2937;
            font-size: 1.05rem;
            line-height: 1.6;
        }
        
        .modal-footer {
            padding: 1rem 1.5rem;
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            background: #F9FAFB;
            border-top: 1px solid #E5E7EB;
        }
        
        .btn-modal {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }
        
        .btn-cancel {
            background: #E5E7EB;
            color: #4B5563;
        }
        
        .btn-cancel:hover {
            background: #D1D5DB;
        }
        
        .btn-confirm {
            color: white;
        }
        
        .btn-confirm.btn-danger {
            background: #EF4444;
        }
        
        .btn-confirm.btn-danger:hover {
            background: #DC2626;
        }
        
        .btn-confirm.btn-warning {
            background: #F59E0B;
        }
        
        .btn-confirm.btn-warning:hover {
            background: #D97706;
        }
        
        .btn-modal:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .btn-modal:active {
            transform: translateY(0);
        }
    `;
    
    document.head.appendChild(style);
}

/* ============================================================
   Loading Overlay
   ============================================================ */

function showLoadingOverlay() {
    const overlay = document.createElement('div');
    overlay.className = 'loading-overlay';
    overlay.innerHTML = `
        <div class="loading-spinner">
            <div class="spinner-ring"></div>
            <p>Processing...</p>
        </div>
    `;
    
    document.body.appendChild(overlay);
    
    // Add loading styles
    addLoadingStyles();
}

function addLoadingStyles() {
    if (document.getElementById('loadingStyles')) return;
    
    const style = document.createElement('style');
    style.id = 'loadingStyles';
    style.textContent = `
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }
        
        .loading-spinner {
            text-align: center;
            color: white;
        }
        
        .spinner-ring {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            margin: 0 auto 1rem;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .loading-spinner p {
            font-size: 1.1rem;
            font-weight: 600;
        }
    `;
    
    document.head.appendChild(style);
}

/* ============================================================
   Utility Functions
   ============================================================ */

// Add row highlight on hover
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.student-row');
    rows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + K to focus search (if search is added)
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.getElementById('studentSearch');
        if (searchInput) {
            searchInput.focus();
        }
    }
});

/* ============================================================
   Export Functions for Global Use
   ============================================================ */

window.handleDelete = handleDelete;
window.handleLogout = handleLogout;
window.filterStudents = filterStudents;