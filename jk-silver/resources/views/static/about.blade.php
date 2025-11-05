@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="py-5" style="background-color: #0b0d12;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-up" data-aos-duration="800">
                    <h1 class="display-4 mb-4">Our Story</h1>
                    <p class="lead text-muted mb-4">Crafting timeless silver jewelry with passion and precision since 2010.</p>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                    <img src="{{ asset('storage/about/about-hero.jpg') }}" alt="Handcrafted Silver Jewelry" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-5" style="background-color: #0f1219;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center" data-aos="fade-up" data-aos-duration="800">
                    <h2 class="h3 mb-4">The JK Silver Journey</h2>
                    <p class="text-muted mb-5">What began as a small family workshop has grown into a beloved brand known for quality craftsmanship and innovative designs. Each piece in our collection is a testament to our dedication to excellence in silver jewelry making.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="text-center p-4 h-100">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background-color: rgba(255, 255, 255, 0.05);">
                            <i class="fas fa-gem fa-2x text-primary"></i>
                        </div>
                        <h3 class="h5 mb-3">Premium Quality</h3>
                        <p class="text-muted mb-0">We use only 925 sterling silver, ensuring durability and lasting beauty in every piece.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="text-center p-4 h-100">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background-color: rgba(255, 255, 255, 0.05);">
                            <i class="fas fa-hand-holding-heart fa-2x text-primary"></i>
                        </div>
                        <h3 class="h5 mb-3">Handcrafted</h3>
                        <p class="text-muted mb-0">Each piece is meticulously crafted by our skilled artisans with attention to detail.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="text-center p-4 h-100">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background-color: rgba(255, 255, 255, 0.05);">
                            <i class="fas fa-award fa-2x text-primary"></i>
                        </div>
                        <h3 class="h5 mb-3">Ethical Sourcing</h3>
                        <p class="text-muted mb-0">We're committed to responsible sourcing and ethical business practices.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Meet the Team -->
    <section class="py-5" >
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
                <h2 class="h3">Meet Our Artisans</h2>
                <p class="text-muted">The talented individuals behind our beautiful creations</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4" data-aos="flip-left" data-aos-delay="100">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('storage/about/team-1.jpg') }}" class="card-img-top" alt="Master Jeweler">
                        <div class="card-body text-center">
                            <h5 class="card-title mb-1">Rishi Sakariya</h5>
                            <p class="text-muted small mb-3">Master Jeweler</p>
                            <p class="card-text small text-muted">With over 20 years of experience, Rajesh brings traditional techniques to modern designs.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="flip-left" data-aos-delay="200">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('storage/about/team-2.jpg') }}" class="card-img-top" alt="Design Director">
                        <div class="card-body text-center">
                            <h5 class="card-title mb-1">Rishi Sakariya</h5>
                            <p class="text-muted small mb-3">Design Director</p>
                            <p class="card-text small text-muted">Priya's innovative designs blend contemporary trends with timeless elegance.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="flip-left" data-aos-delay="300">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('storage/about/team-3.jpg') }}" class="card-img-top" alt="Quality Control">
                        <div class="card-body text-center">
                            <h5 class="card-title mb-1">Rishi Sakariya</h5>
                            <p class="text-muted small mb-3">Quality Control</p>
                            <p class="card-text small text-muted">Amit ensures every piece meets our high standards of quality and craftsmanship.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5" style="background-color: #0f1219;">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
                <h2 class="h3">What Our Customers Say</h2>
                <p class="text-muted">Hear from our valued customers</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="mb-3 text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="card-text text-muted mb-4">"The quality of the silver is exceptional. I've been wearing my necklace every day for months and it still looks brand new!"</p>
                            <div class="d-flex align-items-center">
                                {{-- <div class="rounded-circle bg-light me-3" style="width: 50px; height: 50px;"></div> --}}
                                <div>
                                    <h6 class="mb-0">Anjali Mehta</h6>
                                    <small class="text-muted">Mumbai</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="mb-3 text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                            <p class="card-text text-muted mb-4">"Beautiful craftsmanship and excellent customer service. The earrings I ordered were even more stunning in person than in the photos."</p>
                            <div class="d-flex align-items-center">
                                {{-- <div class="rounded-circle bg-light me-3" style="width: 50px; height: 50px;"></div> --}}
                                <div>
                                    <h6 class="mb-0">Rahul Verma</h6>
                                    <small class="text-muted">Delhi</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="mb-3 text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <p class="card-text text-muted mb-4">"I'm so impressed with the attention to detail in every piece. The bracelet was a perfect gift for my wife's anniversary."</p>
                            <div class="d-flex align-items-center">
                                {{-- <div class="rounded-circle bg-light me-3" style="width: 50px; height: 50px;"></div> --}}
                                <div>
                                    <h6 class="mb-0">Vikram Singh</h6>
                                    <small class="text-muted">Bangalore</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 text-white">
        <div class="container text-center" data-aos="zoom-in" data-aos-duration="800">
            <h2 class="h3 mb-4">Ready to Find Your Perfect Piece?</h2>
            <p class="lead mb-4">Explore our collection of handcrafted silver jewelry today.</p>
            <a href="{{ route('products.index') }}" class="btn btn-light btn-lg px-4">Shop Now</a>
        </div>
    </section>
@endsection

@push('styles')
<style>
    body {
        background-color: #0b0d12;
        color: #e2e8f0;
    }
    .card {
        transition: transform 0.3s ease;
        background-color: #1a1d23;
        border: 1px solid #2d3748;
        color: #e2e8f0;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.3);
    }
    .bg-primary {
        background-color: #0b0d12 !important;
    }
    .btn-light {
        background-color: #2d3748;
        border-color: #4a5568;
        color: #fff;
        transition: all 0.3s ease;
    }
    .btn-light:hover {
        background-color: #4a5568;
        border-color: #5f6c80;
        color: #fff;
    }
    .text-muted {
        color: #a0aec0 !important;
    }
    h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
        color: #fff;
    }
</style>
@endpush

