@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Contact Submission Details</h1>
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-dark"><i class="fa fa-arrow-left mr-1"></i>Back to List</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="font-weight-bold text-muted small">Name</label>
                    <div class="h5">{{ $contact->name }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="font-weight-bold text-muted small">Email</label>
                    <div class="h5">{{ $contact->email }}</div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="font-weight-bold text-muted small">Phone Number</label>
                    <div class="h5">{{ $contact->phone }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="font-weight-bold text-muted small">Submitted On</label>
                    <div class="h5">{{ $contact->created_at->format('F d, Y') }}</div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 mb-3">
                    <label class="font-weight-bold text-muted small">Message</label>
                    <div class="card">
                        <div class="card-body">
                            <p class="mb-0" style="white-space: pre-wrap; word-wrap: break-word; word-break: break-word; overflow-wrap: break-word;">{{ $contact->message }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
