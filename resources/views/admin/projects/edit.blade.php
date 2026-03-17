@extends('layouts.admin')
@section('title', 'Edit Project')
@section('page-title', 'Edit Project')

@section('content')
<div class="admin-card">
    <div class="card-header">
        <h3><i class="fas fa-edit"></i> Edit: {{ $project->title }}</h3>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf @method('PUT')

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Project Title <span class="required">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $project->title) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Category <span class="required">*</span></label>
                <select name="category" class="form-control" required>
                    @foreach(['web','mobile','desktop','other'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $project->category) == $cat ? 'selected' : '' }}>
                            {{ ucfirst($cat) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Short Description <span class="required">*</span></label>
            <textarea name="description" class="form-control" rows="3" required>{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Full Description</label>
            <textarea name="long_description" class="form-control" rows="5">{{ old('long_description', $project->long_description) }}</textarea>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Demo URL</label>
                <input type="url" name="demo_url" class="form-control" value="{{ old('demo_url', $project->demo_url) }}">
            </div>
            <div class="form-group">
                <label class="form-label">GitHub URL</label>
                <input type="url" name="github_url" class="form-control" value="{{ old('github_url', $project->github_url) }}">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Tech Stack <span class="form-hint">(comma separated)</span></label>
            <input type="text" name="tech_stack" class="form-control"
                   value="{{ old('tech_stack', implode(', ', $project->tech_stack ?? [])) }}">
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Project Image</label>
                @if($project->image)
                    <div class="current-image">
                        <img src="{{ asset('storage/' . $project->image) }}" alt="Current" style="max-height:120px; border-radius:8px; margin-bottom:0.5rem">
                        <small class="text-muted">Upload new image to replace</small>
                    </div>
                @endif
                <div class="file-upload-wrapper">
                    <input type="file" name="image" id="imageUpload" accept="image/*" class="file-input"
                           onchange="previewImage(this)">
                    <label for="imageUpload" class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>{{ $project->image ? 'Replace image' : 'Upload image' }}</span>
                        <small>JPG, PNG, WebP — max 4MB</small>
                    </label>
                    <img id="imagePreview" src="" alt="Preview" style="display:none; margin-top:1rem; border-radius:8px; max-height:150px;">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $project->sort_order) }}" min="0">
                <div class="form-group" style="margin-top:1rem">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}>
                        <span class="checkbox-custom"></span>
                        Mark as Featured Project
                    </label>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Project
            </button>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost">Cancel</a>
            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:inline"
                  onsubmit="return confirm('Hapus project ini secara permanen?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i> Delete
                </button>
            </form>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('imagePreview');
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
