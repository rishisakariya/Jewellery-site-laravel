@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-8" data-aos="fade-up" data-aos-duration="800">
            <h1 class="h3 mb-3">Contact Us</h1>
            <p class="text-muted">Have questions? Send us a message and we’ll get back to you.</p>
            <form class="card p-3" method="post" action="#" onsubmit="return false;">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Name</label>
                        <input class="form-control" type="text" placeholder="Your name" />
                    </div>
                    <div class="form-group col-md-6">
                        <label>Email</label>
                        <input class="form-control" type="email" placeholder="you@example.com" />
                    </div>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea class="form-control" rows="5" placeholder="How can we help?"></textarea>
                </div>
                <button class="btn btn-dark" type="button" disabled>Send (coming soon)</button>
            </form>
        </div>
    </div>
@endsection


