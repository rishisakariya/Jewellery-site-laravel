{{-- Loading Screen Overlay --}}
<div id="site-loader" class="site-loader">
    <div class="loader-content">
        <!-- Animated Loader -->
        <div class="loader-spinner">
            <div class="spinner-ring"></div>
            <div class="spinner-ring"></div>
            <div class="spinner-ring"></div>
            <div class="loader-icon">
                <i class="fas fa-gem"></i>
            </div>
        </div>
        <div class="loader-text">Loading...</div>
    </div>
</div>

<style>
    /* Loading Screen Overlay */
    .site-loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        /* background: linear-gradient(135deg, #0b0d12 0%, #1a1d29 50%, #0b0d12 100%); */
        background: black;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 999999;
        transition: opacity 0.5s ease, visibility 0.5s ease;
    }

    .site-loader.loaded {
        opacity: 0;
        visibility: hidden;
    }

    .loader-content {
        text-align: center;
    }

    /* Spinner Container */
    .loader-spinner {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto 2rem;
    }

    /* Animated Rings */
    .spinner-ring {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100%;
        height: 100%;
        border: 3px solid transparent;
        border-top-color: #01ffd5;
        border-radius: 50%;
        animation: spin 1.5s linear infinite;
    }

    .spinner-ring:nth-child(2) {
        width: 80%;
        height: 80%;
        border-top-color: #00b3ff;
        animation-duration: 1.2s;
        animation-direction: reverse;
    }

    .spinner-ring:nth-child(3) {
        width: 60%;
        height: 60%;
        border-top-color: #01ffd5;
        animation-duration: 0.9s;
    }

    /* Center Icon */
    .loader-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 2.5rem;
        color: #01ffd5;
        animation: iconPulse 1.5s ease-in-out infinite;
        filter: drop-shadow(0 0 15px rgba(1, 255, 213, 0.6));
    }

    /* Loading Text */
    .loader-text {
        font-size: 1.2rem;
        font-weight: 500;
        color: #cbd5e1;
        letter-spacing: 0.15em;
        animation: textFade 1.5s ease-in-out infinite;
    }

    /* Animations */
    @keyframes spin {
        0% {
            transform: translate(-50%, -50%) rotate(0deg);
        }
        100% {
            transform: translate(-50%, -50%) rotate(360deg);
        }
    }

    @keyframes iconPulse {
        0%, 100% {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
        }
        50% {
            transform: translate(-50%, -50%) scale(1.2);
            opacity: 0.8;
        }
    }

    @keyframes textFade {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .loader-spinner {
            width: 100px;
            height: 100px;
            margin-bottom: 1.5rem;
        }

        .loader-icon {
            font-size: 2rem;
        }

        .loader-text {
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .loader-spinner {
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
        }

        .loader-icon {
            font-size: 1.5rem;
        }

        .loader-text {
            font-size: 0.9rem;
        }
    }
</style>

<script>
    // Loading screen management
    (function() {
        const loader = document.getElementById('site-loader');
        
        // Check if intro animation will be shown (on non-auth pages and first visit)
        const introShown = sessionStorage.getItem('introShown');
        const isAuthPage = document.body.classList.contains('auth-page');
        
        // If intro animation will show (not auth page and first visit), hide loading screen immediately
        if (!isAuthPage && introShown !== 'true') {
            loader.style.display = 'none';
            return;
        }
        
        // Otherwise, show loading screen normally
        window.addEventListener('load', function() {
            // Minimum loading time to prevent flash (500ms)
            setTimeout(function() {
                loader.classList.add('loaded');
                
                // Remove from DOM after transition
                setTimeout(function() {
                    loader.remove();
                }, 200);
            }, 200);
        });

        // Fallback: Hide loader after maximum 5 seconds even if page hasn't fully loaded
        setTimeout(function() {
            if (loader && !loader.classList.contains('loaded')) {
                loader.classList.add('loaded');
                setTimeout(function() {
                    loader.remove();
                }, 500);
            }
        }, 5000);
    })();
</script>
