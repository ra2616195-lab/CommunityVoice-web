/**
 * CommunityVoice Main JavaScript File
 * Student-Level PHP Project
 */

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {

    // ========================================
    // Auto-dismiss alerts after 5 seconds
    // ========================================
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            // Use Bootstrap's Alert close method
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000); // 5 seconds
    });

    // ========================================
    // Confirm before delete actions
    // ========================================
    const deleteButtons = document.querySelectorAll('[data-confirm-delete]');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // ========================================
    // Form validation enhancement
    // ========================================
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // ========================================
    // Image preview for file inputs
    // ========================================
    const fileInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    fileInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Check if file is an image
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Try to find or create preview element
                        let preview = document.getElementById('imagePreview');
                        if (!preview) {
                            preview = document.createElement('div');
                            preview.id = 'imagePreview';
                            preview.className = 'mt-3';
                            input.parentElement.appendChild(preview);
                        }

                        preview.innerHTML = `
                            <label class="form-label">Preview:</label>
                            <div>
                                <img src="${e.target.result}" alt="Preview" class="img-fluid rounded" style="max-height: 300px;">
                            </div>
                        `;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            }
        });
    });

    // ========================================
    // Character counter for textareas
    // ========================================
    const textareas = document.querySelectorAll('textarea[maxlength]');
    textareas.forEach(function(textarea) {
        const maxLength = textarea.getAttribute('maxlength');
        if (maxLength) {
            // Create counter element
            const counter = document.createElement('small');
            counter.className = 'text-muted float-end';
            textarea.parentElement.appendChild(counter);

            // Update counter function
            function updateCounter() {
                const currentLength = textarea.value.length;
                counter.textContent = `${currentLength} / ${maxLength} characters`;

                if (currentLength >= maxLength) {
                    counter.classList.add('text-danger');
                } else {
                    counter.classList.remove('text-danger');
                }
            }

            // Initial update
            updateCounter();

            // Update on input
            textarea.addEventListener('input', updateCounter);
        }
    });

    // ========================================
    // Tooltips initialization (Bootstrap 5)
    // ========================================
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // ========================================
    // Smooth scroll to top button
    // ========================================
    const scrollToTopBtn = document.getElementById('scrollToTop');
    if (scrollToTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.style.display = 'block';
            } else {
                scrollToTopBtn.style.display = 'none';
            }
        });

        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // ========================================
    // Search/Filter forms - trim whitespace
    // ========================================
    const searchForms = document.querySelectorAll('form[role="search"], form.filter-form');
    searchForms.forEach(function(form) {
        form.addEventListener('submit', function() {
            const inputs = form.querySelectorAll('input[type="text"], input[type="search"]');
            inputs.forEach(function(input) {
                input.value = input.value.trim();
            });
        });
    });

    // ========================================
    // Password visibility toggle
    // ========================================
    const passwordToggles = document.querySelectorAll('.password-toggle');
    passwordToggles.forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    });

    // ========================================
    // Table row highlight on hover
    // ========================================
    const tableRows = document.querySelectorAll('.table-hover tbody tr');
    tableRows.forEach(function(row) {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'rgba(13, 110, 253, 0.05)';
        });

        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });

    // ========================================
    // Loading spinner for form submissions
    // ========================================
    const submitButtons = document.querySelectorAll('form button[type="submit"]');
    submitButtons.forEach(function(button) {
        button.closest('form').addEventListener('submit', function() {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
        });
    });

    // ========================================
    // Prevent double form submission
    // ========================================
    const allForms = document.querySelectorAll('form');
    allForms.forEach(function(form) {
        let isSubmitting = false;

        form.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }

            isSubmitting = true;

            // Reset after 3 seconds as fallback
            setTimeout(function() {
                isSubmitting = false;
            }, 3000);
        });
    });

    // ========================================
    // Dynamic search (optional - for future enhancement)
    // ========================================
    const searchInputs = document.querySelectorAll('.live-search');
    searchInputs.forEach(function(input) {
        let timeout = null;
        input.addEventListener('keyup', function() {
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                // Implement live search functionality here if needed
                console.log('Searching for:', input.value);
            }, 500);
        });
    });

    // ========================================
    // Print functionality
    // ========================================
    const printButtons = document.querySelectorAll('.btn-print');
    printButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            window.print();
        });
    });

    // ========================================
    // Copy to clipboard functionality
    // ========================================
    const copyButtons = document.querySelectorAll('.btn-copy');
    copyButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            const textToCopy = this.getAttribute('data-copy');
            if (textToCopy) {
                navigator.clipboard.writeText(textToCopy).then(function() {
                    // Show success message
                    const originalText = button.textContent;
                    button.textContent = 'Copied!';
                    setTimeout(function() {
                        button.textContent = originalText;
                    }, 2000);
                }).catch(function(err) {
                    console.error('Failed to copy:', err);
                });
            }
        });
    });

    // ========================================
    // Log page view (for analytics - optional)
    // ========================================
    console.log('CommunityVoice loaded successfully');
    console.log('Current page:', window.location.pathname);

});

// ========================================
// Utility Functions
// ========================================

/**
 * Format number with commas
 * @param {number} num - Number to format
 * @return {string} Formatted number
 */
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

/**
 * Show toast notification (Bootstrap 5)
 * @param {string} message - Message to display
 * @param {string} type - Type of toast (success, error, warning, info)
 */
function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        console.warn('Toast container not found');
        return;
    }

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    toastContainer.appendChild(toast);
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();

    // Remove from DOM after hidden
    toast.addEventListener('hidden.bs.toast', function() {
        toast.remove();
    });
}

/**
 * Debounce function to limit function calls
 * @param {function} func - Function to debounce
 * @param {number} wait - Wait time in milliseconds
 * @return {function} Debounced function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
