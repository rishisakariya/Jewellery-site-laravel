{{-- Intro Animation Overlay --}}
<div id="intro-animation" class="intro-overlay">
    <div class="intro-content">
        <!-- Logo/Brand Animation -->
        <div class="intro-logo-wrapper">
            <div class="diamond-icon">
                <i class="fas fa-gem"></i>
            </div>
            <h1 class="brand-name">JK Silver</h1>
            <div class="brand-tagline">Crafting Elegance Since Excellence</div>
            <div class="loading-bar">
                <div class="loading-progress"></div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Intro Animation Overlay */
    .intro-overlay {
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
        z-index: 99999;
        transition: opacity 0.8s ease, visibility 0.8s ease;
    }

    .intro-overlay.fade-out {
        opacity: 0;
        visibility: hidden;
    }

    .intro-content {
        text-align: center;
        animation: fadeInScale 1.2s ease-out;
    }

    .intro-logo-wrapper {
        position: relative;
    }

    /* Diamond Icon Animation */
    .diamond-icon {
        font-size: 5rem;
        color: #01ffd5;
        margin-bottom: 2rem;
        animation: diamondPulse 2s ease-in-out infinite;
        display: inline-block;
        filter: drop-shadow(0 0 20px rgba(1, 255, 213, 0.5));
    }

    /* Brand Name */
    .brand-name {
        font-size: 3.5rem;
        font-weight: 700;
        color: #fff;
        letter-spacing: 0.2em;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, #fff 0%, #01ffd5 50%, #00b3ff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: shimmer 3s ease-in-out infinite;
        text-shadow: 0 0 30px rgba(1, 255, 213, 0.3);
    }

    /* Tagline */
    .brand-tagline {
        font-size: 1.2rem;
        color: #cbd5e1;
        letter-spacing: 0.15em;
        font-weight: 300;
        margin-bottom: 3rem;
        opacity: 0;
        animation: fadeInUp 1s ease-out 0.5s forwards;
    }

    /* Loading Bar */
    .loading-bar {
        width: 300px;
        height: 3px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        margin: 0 auto;
        overflow: hidden;
        opacity: 0;
        animation: fadeIn 0.5s ease-out 1s forwards;
    }

    .loading-progress {
        height: 100%;
        background: linear-gradient(90deg, #01ffd5 0%, #00b3ff 100%);
        border-radius: 10px;
        animation: loadingProgress 2.5s ease-in-out forwards;
        box-shadow: 0 0 10px rgba(1, 255, 213, 0.5);
    }

    /* Animations */
    @keyframes fadeInScale {
        0% {
            opacity: 0;
            transform: scale(0.8);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes diamondPulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.3);
        }
    }

    @keyframes shimmer {
        0%, 100% {
            background-position: 0% 50%;
        }
        50% {
            background-position: 100% 50%;
        }
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }

    @keyframes loadingProgress {
        0% {
            width: 0%;
        }
        100% {
            width: 100%;
        }
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .diamond-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
        }

        .brand-name {
            font-size: 2.5rem;
            letter-spacing: 0.15em;
        }

        .brand-tagline {
            font-size: 1rem;
            margin-bottom: 2rem;
        }

        .loading-bar {
            width: 250px;
        }
    }

    @media (max-width: 480px) {
        .diamond-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .brand-name {
            font-size: 2rem;
            letter-spacing: 0.1em;
        }

        .brand-tagline {
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .loading-bar {
            width: 200px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const introAnimation = document.getElementById('intro-animation');
        
        // Check if intro has been shown in this session
        const introShown = sessionStorage.getItem('introShown');
        
        if (introShown === 'true') {
            // If already shown, hide immediately
            introAnimation.style.display = 'none';
        } else {
            // Show animation and hide after 3.5 seconds
            setTimeout(function() {
                introAnimation.classList.add('fade-out');
                
                // Mark intro as shown
                sessionStorage.setItem('introShown', 'true');
                
                // Remove from DOM after fade out
                setTimeout(function() {
                    introAnimation.remove();
                }, 800);
            }, 3500); // Total animation duration: 3.5 seconds
        }
    });
</script>
