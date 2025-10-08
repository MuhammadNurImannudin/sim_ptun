</div> <!-- End of main-content -->

    <!-- Footer -->
    <footer class="footer no-print">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> <strong>SIM-PTUN</strong>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 text-muted">
                        Version 1.0.0 | 
                        <a href="#" class="text-decoration-none">Documentation</a> | 
                        <a href="#" class="text-decoration-none">Support</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (Optional, for easier DOM manipulation) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- SweetAlert2 for better alerts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom Admin JS -->
    <script>
        // Show/hide page loader
        function showLoader() {
            document.getElementById('pageLoader').style.display = 'flex';
        }
        
        function hideLoader() {
            document.getElementById('pageLoader').style.display = 'none';
        }
        
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
        
        // Confirm delete action
        function confirmDelete(url, message = 'Apakah Anda yakin ingin menghapus data ini?') {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoader();
                    window.location.href = url;
                }
            });
            return false;
        }
        
        // Success notification
        function showSuccess(message) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: message,
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        }
        
        // Error notification
        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: message,
                confirmButtonColor: '#2563eb'
            });
        }
        
        // Warning notification
        function showWarning(message) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: message,
                confirmButtonColor: '#f59e0b'
            });
        }
        
        // Info notification
        function showInfo(message) {
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: message,
                confirmButtonColor: '#06b6d4'
            });
        }
        
        // Format number to Indonesian currency
        function formatRupiah(angka) {
            const number_string = angka.toString().replace(/[^,\d]/g, '');
            const split = number_string.split(',');
            const sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            const ribuan = split[0].substr(sisa).match(/\d{3}/gi);
            
            if (ribuan) {
                const separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return 'Rp ' + rupiah;
        }
        
        // Auto format input rupiah
        document.addEventListener('DOMContentLoaded', function() {
            const rupiahInputs = document.querySelectorAll('.input-rupiah');
            rupiahInputs.forEach(function(input) {
                input.addEventListener('keyup', function() {
                    this.value = formatRupiah(this.value);
                });
            });
        });
        
        // DataTable default settings (if using DataTables)
        if (typeof $.fn.DataTable !== 'undefined') {
            $.extend(true, $.fn.dataTable.defaults, {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                },
                responsive: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            });
        }
        
        // Print function
        function printPage() {
            window.print();
        }
        
        // Export to Excel (simple version using table2excel plugin or custom)
        function exportToExcel(tableId, filename = 'export.xls') {
            const table = document.getElementById(tableId);
            const html = table.outerHTML;
            const url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
            const link = document.createElement('a');
            link.href = url;
            link.download = filename;
            link.click();
        }
        
        // Copy to clipboard
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                showSuccess('Berhasil disalin ke clipboard!');
            }, function() {
                showError('Gagal menyalin ke clipboard!');
            });
        }
        
        // Form validation helper
        function validateForm(formId) {
            const form = document.getElementById(formId);
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                showWarning('Mohon lengkapi semua field yang wajib diisi!');
                return false;
            }
            return true;
        }
        
        // Disable submit button after click (prevent double submit)
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn && !submitBtn.disabled) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
                        
                        // Re-enable after 3 seconds as fallback
                        setTimeout(function() {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = submitBtn.getAttribute('data-original-text') || 'Submit';
                        }, 3000);
                    }
                });
            });
        });
        
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
        
        // Initialize popovers
        document.addEventListener('DOMContentLoaded', function() {
            const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            popoverTriggerList.map(function(popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        });
        
        // Back to top button
        const backToTop = document.createElement('button');
        backToTop.innerHTML = '<i class="bi bi-arrow-up"></i>';
        backToTop.setAttribute('id', 'backToTop');
        backToTop.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            border: none;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            transition: all 0.3s ease;
            z-index: 1000;
        `;
        document.body.appendChild(backToTop);
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTop.style.display = 'flex';
            } else {
                backToTop.style.display = 'none';
            }
        });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        backToTop.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        backToTop.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    </script>
    
    <!-- Additional Page JS -->
    <?php if (isset($additional_js)) echo $additional_js; ?>
    
</body>
</html>

<style>
.footer {
    background: white;
    padding: 1.5rem 0;
    margin-top: 3rem;
    border-top: 1px solid #e2e8f0;
    font-size: 0.875rem;
    margin-left: var(--sidebar-width);
    transition: margin-left 0.3s ease;
}

.sidebar.collapsed ~ .main-content .footer {
    margin-left: var(--sidebar-collapsed-width);
}

.footer a {
    color: var(--primary-color);
    transition: color 0.3s ease;
}

.footer a:hover {
    color: var(--primary-dark);
}

@media (max-width: 992px) {
    .footer {
        margin-left: 0 !important;
        text-align: center;
    }
    
    .footer .col-md-6 {
        text-align: center !important;
        margin-bottom: 0.5rem;
    }
}

/* Print Styles */
@media print {
    body {
        font-size: 12pt;
        color: #000;
        background: white;
    }
    
    .sidebar,
    .footer,
    .no-print {
        display: none !important;
    }
    
    .main-content {
        margin-left: 0 !important;
        padding: 0 !important;
    }
    
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        page-break-inside: avoid;
    }
    
    .btn,
    .badge,
    .alert {
        border: 1px solid #ddd !important;
    }
}
</style>