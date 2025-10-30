{{-- SweetAlert2 Global Functions and Styling --}}
{{-- This file is shared between user and admin layouts --}}

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.5/dist/sweetalert2.all.min.js"></script>

<script>
    // Delete confirmation - Red gradient button
    window.confirmDelete = function(formId, title = 'Are you sure?', text = 'This action cannot be undone!') {
        Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            background: '#1a1a1a',
            color: '#ffffff',
            iconColor: '#ffc107',
            customClass: {
                confirmButton: 'swal2-confirm-custom',
                cancelButton: 'swal2-cancel-custom',
                popup: 'swal2-popup-custom',
                title: 'swal2-title-custom',
                htmlContainer: 'swal2-text-custom',
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }

    // Restore confirmation - Cyan gradient button
    window.confirmRestore = function(formId, title = 'Restore Item?', text = 'This will restore the item and make it active again.') {
        Swal.fire({
            title: title,
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, restore it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            background: '#1a1a1a',
            color: '#ffffff',
            iconColor: '#01ffd5',
            customClass: {
                confirmButton: 'swal2-confirm-success',
                cancelButton: 'swal2-cancel-custom',
                popup: 'swal2-popup-custom',
                title: 'swal2-title-custom',
                htmlContainer: 'swal2-text-custom',
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }

    // Form submission confirmation - Blue gradient button
    window.confirmSubmit = function(form, title = 'Are you sure?', text = 'Please confirm this action.') {
        event.preventDefault();
        Swal.fire({
            title: title,
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, continue',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            background: '#1a1a1a',
            color: '#ffffff',
            iconColor: '#01ffd5',
            customClass: {
                confirmButton: 'swal2-confirm-info',
                cancelButton: 'swal2-cancel-custom',
                popup: 'swal2-popup-custom',
                title: 'swal2-title-custom',
                htmlContainer: 'swal2-text-custom',
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
    
    // Generic confirmation dialog - Customizable button
    window.confirmAction = function(callback, title = 'Are you sure?', text = 'Please confirm your action', confirmText = 'Yes, proceed!') {
        Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#01ffd5',
            cancelButtonColor: '#6c757d',
            confirmButtonText: confirmText,
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            background: '#1a1a1a',
            color: '#ffffff',
            iconColor: '#ffc107',
            customClass: {
                confirmButton: 'swal2-confirm-custom',
                cancelButton: 'swal2-cancel-custom',
                popup: 'swal2-popup-custom',
                title: 'swal2-title-custom',
                htmlContainer: 'swal2-text-custom',
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed && typeof callback === 'function') {
                callback();
            }
        });
    }
</script>

<!-- SweetAlert2 Custom Styling -->
<style>
    /* SweetAlert2 Popup Styling */
    .swal2-popup-custom {
        border-radius: 8px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3) !important;
        padding: 2rem !important;
    }
    
    .swal2-title-custom {
        font-size: 1.5rem !important;
        font-weight: 600 !important;
        margin-bottom: 1rem !important;
    }
    
    .swal2-text-custom {
        font-size: 1.1rem !important;
        line-height: 1.6 !important;
        margin: 1rem 0 !important;
    }
    
    /* Button Styling */
    .swal2-confirm-custom,
    .swal2-confirm-success,
    .swal2-confirm-info,
    .swal2-cancel-custom {
        padding: 0.5rem 1.5rem !important;
        border-radius: 4px !important;
        font-weight: 500 !important;
        font-size: 1rem !important;
        margin: 0.5rem !important;
        transition: all 0.3s ease !important;
        border: none !important;
    }
    
    /* Delete Button (Red) */
    .swal2-confirm-custom {
        background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%) !important;
        color: #ffffff !important;
    }
    
    .swal2-confirm-custom:hover {
        background: linear-gradient(135deg, #ff5078 0%, #ff5f3d 100%) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(255, 65, 108, 0.3) !important;
    }
    
    /* Success Button (Green/Cyan) */
    .swal2-confirm-success {
        background: linear-gradient(135deg, #01ffd5 0%, #00b3ff 100%) !important;
        color: #000000 !important;
    }
    
    .swal2-confirm-success:hover {
        background: linear-gradient(135deg, #1fffdb 0%, #1ac2ff 100%) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(1, 255, 213, 0.3) !important;
    }
    
    /* Info Button (Blue) */
    .swal2-confirm-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
        color: #000000 !important;
    }
    
    .swal2-confirm-info:hover {
        background: linear-gradient(135deg, #5fb7ff 0%, #1af5ff 100%) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3) !important;
    }
    
    /* Cancel Button */
    .swal2-cancel-custom {
        background: #6c757d !important;
        color: #ffffff !important;
    }
    
    .swal2-cancel-custom:hover {
        background: #5a6268 !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3) !important;
    }
    
    /* Icon Styling */
    .swal2-icon.swal2-warning {
        border-color: #ffc107 !important;
        color: #ffc107 !important;
    }
    
    .swal2-icon.swal2-success {
        border-color: #01ffd5 !important;
    }
    
    .swal2-icon.swal2-error {
        border-color: #ff416c !important;
    }
    
    .swal2-icon.swal2-question {
        border-color: #4facfe !important;
        color: #4facfe !important;
    }
    
    /* Actions Container */
    .swal2-actions {
        margin-top: 1.5rem !important;
    }
    
    /* Responsive Design */
    @media (max-width: 576px) {
        .swal2-popup-custom {
            padding: 1.5rem !important;
            margin: 0 1rem !important;
        }
        
        .swal2-title-custom {
            font-size: 1.25rem !important;
        }
        
        .swal2-text-custom {
            font-size: 1rem !important;
        }
        
        .swal2-confirm-custom,
        .swal2-confirm-success,
        .swal2-confirm-info,
        .swal2-cancel-custom {
            padding: 0.4rem 1rem !important;
            font-size: 0.9rem !important;
        }
    }
</style>
