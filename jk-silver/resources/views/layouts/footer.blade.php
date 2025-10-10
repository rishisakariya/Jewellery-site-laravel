<!-- Footer -->
<footer class="text-white py-5" style="background-color: #0b0d12 !important;">  
    <div class="container">
        <div class="row">
            <!-- About Section -->
            <div class="col-md-4 mb-4 mb-md-0"> 
                <h5 class="text-uppercase mb-4">JK Silver</h5>
                <p>Your premier destination for exquisite silver jewelry. We offer handcrafted pieces that blend traditional craftsmanship with contemporary designs.</p>
                
            </div>

            <!-- Quick Links -->
            <div class="col-md-2 mb-4 mb-md-0">
                <h5 class="text-uppercase mb-4">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="{{ route('categories.index') }}" class="text-white text-decoration-none">Shop</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}" class="text-white text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-md-3 mb-4 mb-md-0">
                <h5 class="text-uppercase mb-4">About Us</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 123 Jewelry St, City, Country</li>
                    <li class="mb-2"><i class="fas fa-phone me-2"></i> +1 234 567 890</li>
                    <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@jksilver.com</li>
                </ul>
            </div>

            <div class="col-md-3">
                <h5 class="text-uppercase mb-4">Connect With Us</h5>
                <div class="social-links mb-4">
                    <a href="#" class="social-icon me-3" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-icon me-3" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-icon me-3" title="Pinterest">
                        <i class="fab fa-pinterest-p"></i>
                    </a>
                    <a href="#" class="social-icon" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
                <a href="{{ route('contact') }}" class="btn btn-outline-dark d-inline-flex align-items-center" 
                   style="border-width: 2px; padding: 0.5rem 1.5rem; transition: all 0.3s ease;">
                    <i class="fas fa-envelope me-4"></i> Contact Us
                </a>
                
            </div>
        </div>
        <hr class="my-4">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0">&copy; {{ date('Y') }} JK Silver. All rights reserved.</p>
            </div>
            {{-- <div class="col-md-6 text-center text-md-end">
                <img src="{{ asset('images/payment-methods.png') }}" alt="Payment Methods" class="img-fluid" style="max-height: 30px;">
            </div> --}}
        </div>
    </div>
</footer>
