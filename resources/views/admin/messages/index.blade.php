@extends('layouts.admin')
@section('title', 'Messages')
@section('page-title', 'Messages')

@section('content')
<div class="admin-card">
    <div class="card-header">
        <h3><i class="fas fa-inbox"></i> Inbox</h3>
        <span class="inbox-count">{{ $messages->total() }} total</span>
    </div>

    <div class="messages-inbox">
        @forelse($messages as $message)
        <a href="{{ route('admin.messages.show', $message) }}" class="inbox-item {{ !$message->is_read ? 'unread' : '' }}">
            <div class="inbox-avatar">{{ strtoupper(substr($message->name, 0, 1)) }}</div>
            <div class="inbox-content">
                <div class="inbox-header">
                    <span class="inbox-name">{{ $message->name }}</span>
                    <span class="inbox-time">{{ $message->created_at->diffForHumans() }}</span>
                </div>
                <div class="inbox-email">{{ $message->email }}</div>
                @if($message->subject)
                    <div class="inbox-subject">{{ $message->subject }}</div>
                @endif
                <div class="inbox-preview">{{ Str::limit($message->message, 100) }}</div>
            </div>
            @if(!$message->is_read)<span class="unread-indicator"></span>@endif
        </a>
        @empty
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>No messages yet. They'll appear here once someone contacts you.</p>
        </div>
        @endforelse
    </div>

    <div class="pagination-wrapper">
        {{ $messages->links() }}
    </div>
</div>
@endsection
