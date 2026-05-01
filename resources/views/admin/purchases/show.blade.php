@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Purchase #{{ $purchase->id }}</h4>
        <div>
            <a href="{{ route('purchases.edit', $purchase) }}" class="btn btn-sm btn-primary">Edit</a>
            <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-secondary">Back</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">Buyer Info</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6"><strong>Name:</strong> {{ $purchase->name }}</div>
                        <div class="col-md-6"><strong>Email:</strong> {{ $purchase->email }}</div>
                        <div class="col-md-6"><strong>Phone:</strong> {{ $purchase->phone }}</div>
                        <div class="col-md-6"><strong>Status:</strong> {{ $purchase->status ?? 'pending' }}</div>
                        <div class="col-md-6"><strong>City:</strong> {{ $purchase->city }}</div>
                        <div class="col-md-6"><strong>Zip:</strong> {{ $purchase->zip_code }}</div>
                        <div class="col-md-12"><strong>Address:</strong> {{ $purchase->street_address }}</div>
                        <div class="col-md-12 mt-2"><strong>Notes:</strong><br>{{ $purchase->notes }}</div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Amounts</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3"><strong>Subtotal:</strong> {{ $purchase->subtotal ?? '-' }}</div>
                        <div class="col-md-3"><strong>Discount:</strong> {{ $purchase->discount ?? '-' }}</div>
                        <div class="col-md-3"><strong>Total:</strong> {{ $purchase->total ?? '-' }}</div>
                        <div class="col-md-3"><strong>Commission:</strong> {{ $purchase->commission ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Meeting</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6"><strong>Meeting Link:</strong> <a href="{{ $purchase->meeting_link }}" target="_blank">{{ $purchase->meeting_link }}</a></div>
                        <div class="col-md-6"><strong>Meeting Time:</strong> {{ $purchase->meeting_time }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">Submission</div>
                <div class="card-body">
                    @if($purchase->submissions)
                        <div><strong>ID:</strong> S#{{ $purchase->submissions->id }}</div>
                        @if($purchase->submissions->user)
                            <div><strong>User:</strong> {{ $purchase->submissions->user->name }} ({{ $purchase->submissions->user->email }})</div>
                        @endif
                    @else
                        <div class="text-muted">No submission linked.</div>
                    @endif
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">Service & RCIC</div>
                <div class="card-body">
                    <div><strong>Service:</strong> {{ optional($purchase->servicess)->title ?? '-' }}</div>
                    <div><strong>RCIC:</strong> {{ optional($purchase->rcic)->name ?? '-' }}</div>
                    <div><strong>Form:</strong> {{ optional($purchase->form)->title ?? '-' }}</div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">Meta</div>
                <div class="card-body">
                    <div><strong>Order ID:</strong> {{ $purchase->order_id ?? '-' }}</div>
                    <div><strong>Created:</strong> {{ $purchase->created_at }}</div>
                    <div><strong>Updated:</strong> {{ $purchase->updated_at }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
