@extends('layouts.app')

@section('title', 'Edit Category - ' . $category->name)
@section('page_title', 'Edit Medical Category')
@section('breadcrumb', 'Medical Categories / Edit')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <h5><i class="bi bi-pencil-square text-primary"></i> Edit Category: {{ $category->name }}</h5>
                <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Back to Details
                </a>
            </div>
            <div class="card-body-custom">
                <div class="alert alert-info border small mb-4">
                    <i class="bi bi-info-circle me-1"></i> Updating the category name or department will automatically synchronize all linked doctors so their specializations remain consistent across portals.
                </div>

                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Category / Specialization Name *</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="department" class="form-label">Clinical Department *</label>
                            <input type="text" name="department" id="department" class="form-control" value="{{ old('department', $category->department) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="icon" class="form-label">Display Icon</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-teal">
                                    <i class="bi {{ old('icon', $category->icon) }}" id="iconPreview"></i>
                                </span>
                                <select name="icon" id="icon" class="form-select">
                                    @foreach($iconOptions as $iconClass => $label)
                                        <option value="{{ $iconClass }}" {{ old('icon', $category->icon) === $iconClass ? 'selected' : '' }}>
                                            {{ $label }} ({{ $iconClass }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="is_active">Active (Available in Doctor &amp; Patient Portals)</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Clinical Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-outline-custom">Cancel</a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-save me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('icon')?.addEventListener('change', function () {
    const preview = document.getElementById('iconPreview');
    if (preview) {
        preview.className = 'bi ' + this.value;
    }
});
</script>
@endpush
