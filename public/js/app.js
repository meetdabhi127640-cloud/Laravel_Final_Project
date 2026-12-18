/**
 * MedPrescribe - Advanced Medical Management SaaS
 * Frontend Interactive Logic & Utilities
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Sidebar Collapse & Persistence
    const sidebar = document.getElementById('appSidebar');
    const toggleBtn = document.getElementById('sidebarToggleBtn');

    if (sidebar && toggleBtn) {
        // Load saved state
        const isCollapsed = localStorage.getItem('sidebar_collapsed') === 'true';
        if (isCollapsed && window.innerWidth > 992) {
            sidebar.classList.add('collapsed');
        }

        toggleBtn.addEventListener('click', function () {
            if (window.innerWidth <= 992) {
                sidebar.classList.toggle('show-mobile');
            } else {
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('collapsed'));
            }
        });

        // Close mobile sidebar on backdrop click
        document.addEventListener('click', function (e) {
            if (window.innerWidth <= 992 && sidebar.classList.contains('show-mobile')) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove('show-mobile');
                }
            }
        });
    }

    // 2. Password Visibility Toggle
    document.querySelectorAll('.btn-toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) {
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    }
                } else {
                    input.type = 'password';
                    if (icon) {
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                }
            }
        });
    });

    // 3. Auto-dismiss alerts after 5 seconds
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(alert => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        });
    }, 5000);

    // 4. Dynamic Medicine Repeater for Prescription Form
    const medicineContainer = document.getElementById('medicineRepeaterContainer');
    const addMedicineBtn = document.getElementById('addMedicineBtn');

    if (medicineContainer && addMedicineBtn) {
        let medIndex = medicineContainer.querySelectorAll('.medicine-item-row').length;

        addMedicineBtn.addEventListener('click', function () {
            const row = document.createElement('div');
            row.className = 'medicine-item-row p-3 mb-3 border rounded bg-light position-relative animate-fade-in';
            row.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-secondary fw-semibold">Medication #${medIndex + 1}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-medicine">
                        <i class="bi bi-trash me-1"></i>Remove
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label small">Medicine Name *</label>
                        <input type="text" name="medicines[${medIndex}][medicine_name]" class="form-control" placeholder="e.g. Amoxicillin, Paracetamol" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Dosage *</label>
                        <input type="text" name="medicines[${medIndex}][dosage]" class="form-control" placeholder="e.g. 500mg, 1 tablet" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Frequency *</label>
                        <input type="text" name="medicines[${medIndex}][frequency]" class="form-control" placeholder="e.g. 1-0-1, Twice daily" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Duration *</label>
                        <input type="text" name="medicines[${medIndex}][duration]" class="form-control" placeholder="e.g. 5 days, 2 weeks" required>
                    </div>
                    <div class="col-12 mt-2">
                        <label class="form-label small">Instructions</label>
                        <input type="text" name="medicines[${medIndex}][instructions]" class="form-control" placeholder="e.g. Take after meals with plenty of water">
                    </div>
                </div>
            `;
            medicineContainer.appendChild(row);
            medIndex++;
        });

        // Event delegation for removal
        medicineContainer.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('.btn-remove-medicine');
            if (removeBtn) {
                const totalRows = medicineContainer.querySelectorAll('.medicine-item-row').length;
                if (totalRows <= 1) {
                    alert('At least one medication is required in the prescription.');
                    return;
                }
                const row = removeBtn.closest('.medicine-item-row');
                if (row) row.remove();
            }
        });
    }
});
