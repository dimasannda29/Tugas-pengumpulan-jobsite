// JavaScript untuk interaktivitas tambahan
document.addEventListener('DOMContentLoaded', function() {
    // Format input harga secara real-time
    const hargaInput = document.getElementById('harga_menu');
    if (hargaInput) {
        hargaInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value) {
                value = parseInt(value).toLocaleString('id-ID');
                e.target.value = value;
            }
        });
    }

    // Validasi form sebelum submit
    const menuForm = document.getElementById('menuForm');
    if (menuForm) {
        menuForm.addEventListener('submit', function(e) {
            const namaMenu = document.getElementById('nama_menu').value.trim();
            const jenisMenu = document.getElementById('jenis_menu').value;
            const hargaMenu = document.getElementById('harga_menu').value;
            
            if (!namaMenu) {
                e.preventDefault();
                showAlert('Nama menu harus diisi!', 'danger');
                document.getElementById('nama_menu').focus();
                return;
            }
            
            if (!jenisMenu) {
                e.preventDefault();
                showAlert('Jenis menu harus dipilih!', 'danger');
                document.getElementById('jenis_menu').focus();
                return;
            }
            
            if (!hargaMenu || parseInt(hargaMenu.replace(/\D/g, '')) <= 0) {
                e.preventDefault();
                showAlert('Harga menu harus diisi dengan nilai yang valid!', 'danger');
                document.getElementById('harga_menu').focus();
                return;
            }
            
            // Show loading state
            const submitBtn = menuForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 2000);
        });
    }

    // Auto-hide alerts setelah 5 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Smooth scroll untuk anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Highlight table row on hover dengan efek yang lebih smooth
    const tableRows = document.querySelectorAll('.table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s ease';
            this.style.backgroundColor = 'rgba(25, 135, 84, 0.05)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });

    // Confirmation untuk delete action
    const deleteButtons = document.querySelectorAll('a[href*="delete"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus menu ini?')) {
                e.preventDefault();
            }
        });
    });
});

// Fungsi untuk menampilkan alert custom
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container');
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto remove setelah 5 detik
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.parentNode.removeChild(alertDiv);
        }
    }, 5000);
}

// Fungsi untuk format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
}

// Fungsi untuk menampilkan modal konfirmasi
function showConfirmationModal(title, message, confirmCallback) {
    // Create modal element
    const modalHtml = `
        <div class="modal fade" id="confirmationModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${title}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        ${message}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger" id="confirmButton">Ya, Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
    modal.show();
    
    // Handle confirm button click
    document.getElementById('confirmButton').addEventListener('click', function() {
        confirmCallback();
        modal.hide();
    });
    
    // Remove modal from DOM after hide
    document.getElementById('confirmationModal').addEventListener('hidden.bs.modal', function() {
        this.parentNode.removeChild(this);
    });
}