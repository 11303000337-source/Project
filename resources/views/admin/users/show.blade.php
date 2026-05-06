@extends('layouts.admin')

@section('title', 'View User - Admin')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h3>User Details</h3>
                    <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-secondary">Back to Users</a>
                </div>
            </div>
        </div>

        @if($message = session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($message = session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $user->first_name }} {{ $user->last_name }}</h5>
                @php
                    $idColumn = ['customer' => 'customer_id', 'seller' => 'seller_id', 'delivery_staff' => 'delivery_staff_id', 'admin' => 'admin_id'][$role];
                    $userId = $user->$idColumn;
                @endphp
                <a href="{{ route('admin.users.edit', ['role' => $role, 'id' => $userId]) }}" class="btn btn-sm btn-primary">Edit User</a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Role</label>
                            <p class="form-control-plaintext">{{ ucfirst($role === 'delivery_staff' ? 'Delivery Staff' : $role) }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">First Name</label>
                            <p class="form-control-plaintext">{{ $user->first_name }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Last Name</label>
                            <p class="form-control-plaintext">{{ $user->last_name }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <p class="form-control-plaintext">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Phone</label>
                            <p class="form-control-plaintext">{{ $user->phone ?? '-' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Address</label>
                            <p class="form-control-plaintext text-wrap">{{ $user->address ?? '-' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <p class="form-control-plaintext">
                                @if($user->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-warning">Inactive</span>
                                @endif
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Registered Date</label>
                            <p class="form-control-plaintext">{{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                @if(!empty($user->flagged))
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="alert alert-danger">
                                <strong>Flagged Status:</strong> This user is flagged
                                @if($user->flag_reason)
                                    <br><strong>Reason:</strong> {{ $user->flag_reason }}
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
