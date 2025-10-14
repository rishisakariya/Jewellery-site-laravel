// Global alert function for cart, wishlist, and product pages
function showAlert(message, type = 'success') {
    const alertTypes = {
        'success': {
            icon: 'check-circle',
            gradient: 'linear-gradient(135deg, #01ffd5 0%, #00b3ff 100%)',
            textColor: '#000000'
        },
        'error': {
            icon: 'exclamation-circle',
            gradient: 'linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%)',
            textColor: '#ffffff'
        },
        'warning': {
            icon: 'exclamation-triangle',
            gradient: 'linear-gradient(135deg, #f6d365 0%, #fda085 100%)',
            textColor: '#000000'
        },
        'info': {
            icon: 'info-circle',
            gradient: 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
            textColor: '#000000'
        }
    };

    const alertStyle = alertTypes[type] || alertTypes['info'];
    const alertId = 'alert-' + Date.now();

    const alertHtml = `
        <div id="${alertId}" class="alert alert-dismissible fade show" 
             style="position: fixed;
                    top: 70px;
                    right: 20px;
                    left: auto;
                    max-width: 400px;
                    padding: 1rem 2.5rem 1rem 1.25rem;
                    display: flex;
                    align-items: flex-start;
                    gap: 0.75rem;
                    z-index: 9999;
                    background: ${alertStyle.gradient} !important;
                    color: ${alertStyle.textColor} !important;
                    border: none;
                    border-radius: 8px;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                    word-wrap: break-word;
                    overflow-wrap: break-word;
                    line-height: 1.5;
                    animation: slideInRight 0.3s ease-out;"
             role="alert">
            <i class="fas fa-${alertStyle.icon}" style="font-size: 1.25rem; margin-top: 0.25rem;"></i>
            <div style="flex-grow: 1; overflow: hidden; padding-right: 1.5rem;">
                ${message}
            </div>
            <button type="button" class="close" onclick="document.getElementById('${alertId}').remove()"
                    style="position: absolute;
                           right: 0.5rem;
                           top: 0.5rem;
                           color: ${alertStyle.textColor};
                           opacity: 0.8;
                           border: none;
                           background: transparent;
                           font-size: 1.5rem;
                           line-height: 1;
                           cursor: pointer;
                           padding: 0.25rem;">
                <span>&times;</span>
            </button>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', alertHtml);

    // Auto-remove after 5 seconds
    setTimeout(() => {
        const alertEl = document.getElementById(alertId);
        if (alertEl) {
            alertEl.style.transition = 'opacity 0.3s, transform 0.3s';
            alertEl.style.opacity = '0';
            alertEl.style.transform = 'translateX(20px)';
            setTimeout(() => alertEl.remove(), 300);
        }
    }, 5000);
}
