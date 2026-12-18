@extends('layouts.app')

@section('title', 'Admin Settings')
@section('page_title', 'Application & Profile Settings')
@section('breadcrumb', 'System / Settings')

@section('content')
<div class="row g-4">
    <!-- Admin Profile Update Form -->
    <div class="col-lg-6">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-person-gear text-primary"></i> Administrator Profile</h5>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('admin.settings.profile') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name *</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Admin Email Address *</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Contact Phone *</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $admin->phone) }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary-custom mt-2">
                        <i class="bi bi-save me-1"></i> Save Profile Details
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password Form -->
    <div class="col-lg-6">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-shield-lock-fill text-danger"></i> Update Password</h5>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('admin.settings.password') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password *</label>
                        <div class="input-group">
                            <input type="password" name="current_password" id="current_password" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary btn-toggle-password" data-target="current_password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password *</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Minimum 6 characters" required>
                            <button type="button" class="btn btn-outline-secondary btn-toggle-password" data-target="password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm New Password *</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary btn-toggle-password" data-target="password_confirmation">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-danger mt-2 fw-semibold">
                        <i class="bi bi-key me-1"></i> Update Admin Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- System & Theme Settings Information Card -->
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header-custom">
                <h5><i class="bi bi-palette-fill text-teal"></i> System Environment & Theme Configurations</h5>
            </div>
            <div class="card-body-custom">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light">
                            <div class="fw-bold mb-1">System Application Name</div>
                            <div class="text-primary fw-semibold fs-5">{{ config('app.name', 'MedPrescribe') }}</div>
                            <small class="text-muted">Clinical Healthcare SaaS Management Platform</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light">
                            <div class="fw-bold mb-1">Database Engine & Connection</div>
                            <div class="text-teal fw-semibold fs-5">MySQL 8.0 &bull; InnoDB</div>
                            <small class="text-muted">Database: <code>{{ config('database.connections.mysql.database') }}</code></small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light">
                            <div class="fw-bold mb-1">Design System Palette</div>
                            <div class="d-flex gap-2 mt-2">
                                <span class="d-inline-block rounded-circle" style="width: 24px; height: 24px; background: #2563EB;" title="Primary Blue #2563EB"></span>
                                <span class="d-inline-block rounded-circle" style="width: 24px; height: 24px; background: #0EA5A4;" title="Secondary Teal #0EA5A4"></span>
                                <span class="d-inline-block rounded-circle" style="width: 24px; height: 24px; background: #101D35;" title="Sidebar Navy #101D35"></span>
                                <span class="d-inline-block rounded-circle" style="width: 24px; height: 24px; background: #F4F7FB; border: 1px solid #CBD5E1;" title="Main Background #F4F7FB"></span>
                                <span class="d-inline-block rounded-circle" style="width: 24px; height: 24px; background: #16A34A;" title="Success #16A34A"></span>
                            </div>
                            <small class="text-muted mt-1 d-block">Modern Healthcare Material SaaS Theme</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
