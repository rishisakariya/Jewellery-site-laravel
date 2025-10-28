@extends('layouts.app')

@section('content')
    <div class="row justify-content-center mb-4">
        <div class="col-lg-8" data-aos="fade-up" data-aos-duration="800">
            <!-- Section Header -->
            <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
                <h2 class="display-5 fw-bold mb-3">Contact Us</h2>
                <p class="lead text-muted">Have questions? Send us a message and we'll get back to you.</p>
                <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;">
                </div>
            </div>
            <form class="card p-3" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Name</label>
                        <input class="form-control" type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Your name" required />
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label>Email</label>
                        <input class="form-control" type="email" name="email" value="{{ auth()->user()->email ?? '' }}" placeholder="you@example.com" style="background-color: #000000;" disabled />
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input class="form-control" type="tel" name="phone" value="{{ old('phone') }}" placeholder="Your phone number (10 digits)" pattern="[0-9]{10}" maxlength="10" minlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required />
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea class="form-control" rows="5" name="message" placeholder="How can we help?" required>{{ old('message') }}</textarea>
                    @error('message')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <button class="btn btn-outline-dark" type="submit">Send Message</button>
            </form>
        </div>
    </div>
@endsection


