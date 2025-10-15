<!-- Footer -->
<style>
    @media (max-width: 768px) {
        footer.footer-mobile {
            padding: 2rem 0 !important;
        }
        footer.footer-mobile h5 {
            font-size: 1rem !important;
            margin-bottom: 0.75rem !important;
        }
        footer.footer-mobile p,
        footer.footer-mobile li {
            font-size: 0.85rem !important;
        }
        footer.footer-mobile .col-md-4,
        footer.footer-mobile .col-md-2,
        footer.footer-mobile .col-md-3,
        footer.footer-mobile .col-6 {
            margin-bottom: 1.5rem !important;
        }
        footer.footer-mobile .social-icon {
            font-size: 1.2rem !important;
        }
        footer.footer-mobile .btn {
            font-size: 0.85rem !important;
            padding: 0.4rem 1rem !important;
        }
        footer.footer-mobile hr {
            margin: 1.5rem 0 !important;
        }
        footer.footer-mobile .payment-icons i {
            font-size: 1.5rem !important;
        }
        footer.footer-mobile .payment-text {
            font-size: 0.85rem !important;
        }
    }
</style>
<footer class="text-white py-5 footer-mobile" style="background-color: #0b0d12 !important;">  
    <div class="container">
        <div class="row">
            <!-- About Section -->
            <div class="col-md-4 mb-4 mb-md-0"> 
                <h5 class="text-uppercase mb-4">JK Silver</h5>
                <p>Your premier destination for exquisite silver jewelry. We offer handcrafted pieces that blend traditional craftsmanship with contemporary designs.</p>
                
            </div>

            <!-- Quick Links -->
            <div class="col-6 col-md-2 mb-4 mb-md-0">
                <h5 class="text-uppercase mb-4">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="{{ route('categories.index') }}" class="text-white text-decoration-none">Shop</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}" class="text-white text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-6 col-md-3 mb-4 mb-md-0">
                <h5 class="text-uppercase mb-4">About Us</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 123 Jewelry St, City, Country</li>
                    <li class="mb-2"><i class="fas fa-phone me-2"></i> +1 234 567 890</li>
                    <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@jksilver.com</li>
                </ul>
            </div>

            <!-- Social Links - Mobile: Left side (col-6), Desktop: Full width (col-md-3) -->
            <div class="col-6 col-md-3 mb-4 mb-md-0">
                <h5 class="text-uppercase mb-4">Connect With Us</h5>
                <div class="social-links d-flex flex-wrap">
                    <a href="#" class="social-icon me-3" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-icon me-3" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-icon me-3" title="Pinterest">
                        <i class="fab fa-pinterest-p"></i>
                    </a>
                    <a href="#" class="social-icon me-3" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Contact Button - Mobile: Right side (col-6), Desktop: Hidden in this column -->
            <div class="col-6 d-md-none mb-4">
                {{-- <h5 class="text-uppercase mb-4 opacity-0">Button</h5> --}}
                <a href="{{ route('contact') }}" class="btn btn-outline-dark d-inline-flex align-items-center mt-4" 
                   style="border-width: 2px; padding: 0.4rem 1rem; transition: all 0.3s ease; font-size: 0.85rem;">
                    <i class="fas fa-envelope me-2"></i> Contact Us
                </a>
            </div>

            <!-- Contact Button - Desktop only -->
            <div class="col-md-3 d-none d-md-block mb-4 mb-md-0">
                {{-- <h5 class="text-uppercase mb-4 opacity-0">Action</h5> --}}
                <a href="{{ route('contact') }}" class="btn btn-outline-dark d-inline-flex align-items-center px-4" 
                   style="border-width: 2px; padding: 0.5rem 1.5rem; transition: all 0.3s ease;">
                    <i class="fas fa-envelope me-2"></i> Contact Us
                </a>
            </div>
        </div>
        
        <hr class="my-4 border-secondary">
        
        <!-- Footer Bottom - Copyright & Payment Methods -->
        <div class="row align-items-center">
            <div class="col-12 col-md-6 text-center text-md-start mb-3 mb-md-0">
                <p class="mb-0" style="font-size: 0.9rem;">
                    &copy; {{ date('Y') }} <strong>JK Silver</strong>. All rights reserved.
                </p>
            </div>
            <div class="col-12 col-md-6 text-center text-md-end">
                <div class="d-flex align-items-center justify-content-center justify-content-md-end flex-wrap payment-icons">
                    <span class="me-3 payment-text" style="font-size: 0.9rem;">We Accept:</span>
                    <i class="fab fa-cc-visa fa-2x text-white-50 mx-2"></i>
                    <i class="fab fa-cc-mastercard fa-2x text-white-50 mx-2"></i>
                    <i class="fab fa-cc-amex fa-2x text-white-50 mx-2"></i>
                    <i class="fab fa-cc-paypal fa-2x text-white-50 mx-2"></i>
                </div>
            </div>
        </div>
    </div>
</footer>
