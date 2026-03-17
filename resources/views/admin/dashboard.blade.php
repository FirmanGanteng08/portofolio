@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card" data-icon-color="#00d4ff">
        <div class="stat-icon"><i class="fas fa-code-branch"></i></div>
        <div class="stat-data">
            <span class="stat-num">{{ $stats['projects'] }}</span>
            <span class="stat-lbl">Total Projects</span>
        </div>
    </div>
    <div class="stat-card" data-icon-color="#7b2fff">
        <div class="stat-icon"><i class="fas fa-envelope"></i></div>
        <div class="stat-data">
            <span class="stat-num">{{ $stats['messages'] }}</span>
            <span class="stat-lbl">Total Messages</span>
        </div>
    </div>
    <div class="stat-card" data-icon-color="#ff6b6b">
        <div class="stat-icon"><i class="fas fa-bell"></i></div>
        <div class="stat-data">
            <span class="stat-num">{{ $stats['unread_messages'] }}</span>
            <span class="stat-lbl">Unread Messages</span>
        </div>
    </div>
    <div class="stat-card" data-icon-color="#43e97b">
        <div class="stat-icon"><i class="fas fa-tools"></i></div>
        <div class="stat-data">
            <span class="stat-num">{{ $stats['skills'] }}</span>
            <span class="stat-lbl">Skills Listed</span>
        </div>
    </div>
</div>

<div class="admin-grid-2">
    <!-- Recent Messages -->
    <div class="admin-card">
        <div class="card-header">
            <h3><i class="fas fa-inbox"></i> Recent Messages</h3>
            <a href="{{ route('admin.messages.index') }}" class="card-link">View All</a>
        </div>
        <div class="messages-list">
            @forelse($recentMessages as $msg)
            <a href="{{ route('admin.messages.show', $msg) }}" class="message-item {{ !$msg->is_read ? 'unread' : '' }}">
                <div class="msg-avatar">{{ strtoupper(substr($msg->name, 0, 1)) }}</div>
                <div class="msg-info">
                    <span class="msg-name">{{ $msg->name }}</span>
                    <span class="msg-preview">{{ Str::limit($msg->message, 60) }}</span>
                </div>
                <div class="msg-meta">
                    <span class="msg-time">{{ $msg->created_at->diffForHumans() }}</span>
                    @if(!$msg->is_read)<span class="unread-dot"></span>@endif
                </div>
            </a>
            @empty
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No messages yet</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="admin-card">
        <div class="card-header">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
        </div>
        <div class="quick-actions">
            <a href="{{ route('admin.projects.create') }}" class="quick-action-btn">
                <i class="fas fa-plus-circle"></i>
                <span>Add New Project</span>
            </a>
            <a href="{{ route('admin.projects.index') }}" class="quick-action-btn">
                <i class="fas fa-list"></i>
                <span>Manage Projects</span>
            </a>
            <a href="{{ route('admin.messages.index') }}" class="quick-action-btn">
                <i class="fas fa-envelope-open"></i>
                <span>View Messages</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="quick-action-btn">
                <i class="fas fa-external-link-alt"></i>
                <span>View Portfolio</span>
            </a>
        </div>

        <!-- Projects Overview -->
        <div class="card-header" style="margin-top:1.5rem">
            <h3><i class="fas fa-chart-bar"></i> Projects</h3>
            <a href="{{ route('admin.projects.index') }}" class="card-link">Manage</a>
        </div>
        <div class="projects-mini-list">
            @foreach($projects->take(5) as $project)
            <div class="mini-project">
                <span class="mini-project-name">{{ $project->title }}</span>
                <span class="mini-project-category {{ $project->category }}">{{ ucfirst($project->category) }}</span>
                <div class="mini-project-actions">
                    <a href="{{ route('admin.projects.edit', $project) }}" title="Edit"><i class="fas fa-edit"></i></a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
