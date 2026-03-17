@extends('layouts.admin')
@section('title', 'Projects')
@section('page-title', 'Manage Projects')

@section('content')
<div class="admin-card">
    <div class="card-header">
        <h3><i class="fas fa-code-branch"></i> All Projects</h3>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add Project
        </a>
    </div>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Project</th>
                    <th>Category</th>
                    <th>Featured</th>
                    <th>Tech Stack</th>
                    <th>Links</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    <td>{{ $project->id }}</td>
                    <td>
                        <div class="table-project">
                            <span class="table-project-title">{{ $project->title }}</span>
                            <span class="table-project-desc">{{ Str::limit($project->description, 50) }}</span>
                        </div>
                    </td>
                    <td><span class="badge-cat {{ $project->category }}">{{ ucfirst($project->category) }}</span></td>
                    <td>
                        @if($project->is_featured)
                            <span class="badge-yes"><i class="fas fa-star"></i> Yes</span>
                        @else
                            <span class="badge-no">No</span>
                        @endif
                    </td>
                    <td>
                        <div class="tech-tags-mini">
                            @foreach(array_slice($project->tech_stack ?? [], 0, 3) as $tech)
                                <span>{{ $tech }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <div class="link-icons">
                            @if($project->demo_url)
                                <a href="{{ $project->demo_url }}" target="_blank" title="Demo"><i class="fas fa-external-link-alt"></i></a>
                            @endif
                            @if($project->github_url)
                                <a href="{{ $project->github_url }}" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                            @endif
                        </div>
                    </td>
                    <td>{{ $project->sort_order }}</td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="btn-icon btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
                                  onsubmit="return confirm('Hapus project ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon btn-delete" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fas fa-code-branch"></i>
                            <p>No projects yet. <a href="{{ route('admin.projects.create') }}">Add one now!</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
