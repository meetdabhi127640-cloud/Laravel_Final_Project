@extends('layouts.app')

@section('title', 'User Accounts Management')
@section('page_title', 'System User Accounts')
@section('breadcrumb', 'Administration / User Accounts')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Registered System Accounts</h4>
    <p class="text-muted small mb-0">Manage security credentials, roles, and active/inactive access statuses for all system users</p>
</div>

<!-- Search & Role Filter -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by user name, email, phone..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="doctor" {{ request('role') === 'doctor' ? 'selected' : '' }}>Doctor</option>
                    <option value="patient" {{ request('role') === 'patient' ? 'selected' : '' }}>Patient</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1 justify-content-center">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card card-custom">
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>User Name</th>
                        <th>Email & Phone</th>
                        <th>Role</th>
                        <th>Account Status</th>
                        <th>Registered Date</th>
                        <th class="text-end">Access Control</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td>
                                <div class="fw-bold">{{ $user->name }}</div>
                                @if($user->isDoctor() && $user->doctor)
                                    <small class="text-muted">{{ $user->doctor->specialization }}</small>
                                @elseif($user->isPatient() && $user->patient)
                                    <small class="text-muted">{{ $user->patient->patient_reference }}</small>
                                @endif
                            </td>
                            <td>
                                <div><i class="bi bi-envelope me-1 text-muted small"></i>{{ $user->email }}</div>
                                <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $user->phone ?? 'N/A' }}</small>
                            </td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger"><i class="bi bi-shield-lock me-1"></i>Admin</span>
                                @elseif($user->role === 'doctor')
                                    <span class="badge bg-teal-custom text-white"><i class="bi bi-hospital me-1"></i>Doctor</span>
                                @else
                                    <span class="badge bg-primary"><i class="bi bi-person me-1"></i>Patient</span>
                                @endif
                            </td>
                            <td>
                                @if($user->status === 'active')
                                    <span class="badge bg-success-light text-success border border-success-subtle"><i class="bi bi-check-circle me-1"></i>Active</span>
                                @elseif($user->status === 'pending')
                                    <span class="badge bg-warning-light text-warning border border-warning-subtle"><i class="bi bi-clock me-1"></i>Pending</span>
                                @else
                                    <span class="badge bg-danger-light text-danger border border-danger-subtle"><i class="bi bi-slash-circle me-1"></i>Inactive</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggleStatus', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $user->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }} py-1 px-2" title="{{ $user->status === 'active' ? 'Suspend Account' : 'Activate Account' }}">
                                            <i class="bi {{ $user->status === 'active' ? 'bi-lock me-1' : 'bi-unlock me-1' }}"></i>
                                            {{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="badge bg-light text-muted border">Current User</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No user accounts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top text-muted small">
            Showing all {{ $users->count() }} {{ Str::plural('account', $users->count()) }}
        </div>
    </div>
</div>
@endsection
