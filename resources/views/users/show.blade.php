@extends('layouts.app')
@section('title', 'User Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">{{ $user->name }}</li>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h2>Staff Details</h2>
        <p class="page-subtitle">প্রশাসনিক কর্মকর্তার বিস্তারিত প্রোফাইল</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('users.edit', $user) }}" class="btn btn-czm-primary"><i class="bi bi-pencil me-1"></i>Edit User</a>
        <a href="{{ route('users.index') }}" class="btn btn-czm-outline"><i class="bi bi-arrow-left me-1"></i>Back to Users</a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="glass-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="text-white mb-0"><i class="bi bi-person-badge me-2 text-primary"></i>Profile: {{ $user->name }}</h5>
                <span class="badge-status {{ $user->status }}">{{ ucfirst($user->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Full Name</label>
                        <div class="fs-5 text-white fw-semibold">{{ $user->name }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Email Address</label>
                        <div class="fs-6 text-white">{{ $user->email }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Mobile Number</label>
                        <div class="fs-6 text-white">{{ $user->mobile ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">User Type</label>
                        <div class="fs-6 text-white text-uppercase">{{ $user->user_type }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Assigned Roles</label>
                        <div>
                            @forelse($user->roles as $role)
                                <span class="badge bg-primary text-uppercase">{{ $role->name }}</span>
                            @empty
                                <span class="text-muted small">No roles assigned</span>
                            @endforelse
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Joined Date</label>
                        <div class="fs-6 text-white">{{ $user->created_at->format('Y-m-d H:i') }}</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-secondary">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-czm-primary"><i class="bi bi-pencil me-1"></i>Edit Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
