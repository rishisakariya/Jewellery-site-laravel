@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Contact Submissions</h1>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.contacts.index') }}">
                <div class="row g-3">
                    <!-- Search Field -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="search" class="form-label mb-1">Search</label>
                        <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" 
                               placeholder="Search by name, email, phone">
                    </div>
                    
                    <!-- Date From Filter -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="date_from" class="form-label mb-1">From Date</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                    </div>
                    
                    <!-- Date To Filter -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <label for="date_to" class="form-label mb-1">To Date</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="col-12 col-md-6 col-lg-4 d-flex align-items-end">
                        <div class="d-flex w-100 mt-2" style="gap: 8px;">
                            <button type="submit" class="btn btn-outline-secondary flex-fill d-flex align-items-center justify-content-center" 
                                    style="min-width: 0;">
                                <i class="fas fa-filter me-2 d-none d-sm-inline"></i>
                                <span class="text-nowrap">Filter</span>
                            </button>
                            <a href="{{ route('admin.contacts.index') }}" 
                               class="btn btn-outline-secondary flex-fill d-flex align-items-center justify-content-center" 
                               style="min-width: 0;" 
                               title="Clear filters">
                                <i class="fas fa-times me-1 d-none d-sm-inline"></i>
                                <span class="text-nowrap">Clear</span>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card p-0">
        <!-- Mobile cards -->
        <div class="d-block d-md-none p-2">
            @forelse($contacts as $contact)
                <div class="card mb-2">
                    <div class="p-2">
                        <div class="d-flex align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold">{{ $contact->name }}</div>
                                <div class="text-muted small">{{ $contact->email }}</div>
                                <div class="text-muted small">{{ $contact->phone }}</div>
                                <div class="small mt-1 text-truncate" style="word-break: break-word;">{{ Str::limit($contact->message, 30) }}</div>
                                <div class="text-muted small mt-1">{{ $contact->created_at->format('M d, Y h:i A') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="px-2 pb-2">
                        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.contacts.show', $contact) }}"><i class="fa fa-eye mr-1"></i>View</a>
                    </div>
                </div>
            @empty
                <div class="p-3 text-center text-muted">No contact submissions found.</div>
            @endforelse
        </div>

        <!-- Desktop table -->
        <div class="d-none d-md-block">
        <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th style="width:100px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $contact)
                <tr>
                    <td>{{ $loop->iteration + ($contacts->currentPage() - 1) * $contacts->perPage() }}</td>
                    <td>{{ $contact->name }}</td>
                    <td class="text-muted">{{ $contact->email }}</td>
                    <td>{{ $contact->phone }}</td>
                    <td class="text-truncate" style="max-width: 300px;">{{ Str::limit($contact->message, 60) }}</td>
                    <td class="text-muted small text-nowrap">{{ $contact->created_at->format('M d, Y') }}</td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.contacts.show', $contact) }}" title="View"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No contact submissions found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        </div>
    </div>
    <div class="mt-4">
        @include('partials.pagination', ['paginator' => $contacts])
    </div>
@endsection
