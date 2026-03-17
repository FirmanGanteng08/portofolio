@extends('layouts.admin')
@section('title', 'Message from ' . $message->name)
@section('page-title', 'View Message')

@section('content')
<div class="admin-card">
    <div class="card-header">
        <h3><i class="fas fa-envelope-open"></i> Message Detail</h3>
        <div class="header-actions">
            <a href="{{ route('admin.messages.index') }}" class="btn btn-ghost btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST"
                  onsubmit="return confirm('Hapus pesan ini?')" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <div class="message-detail">
        <div class="message-sender">
            <div class="sender-avatar">{{ strtoupper(substr($message->name, 0, 1)) }}</div>
            <div class="sender-info">
                <h3 class="sender-name">{{ $message->name }}</h3>
                <a href="mailto:{{ $message->email }}" class="sender-email">{{ $message->email }}</a>
            </div>
            <div class="message-timestamp">{{ $message->created_at->format('d M Y, H:i') }}</div>
        </div>

        @if($message->subject)
        <div class="message-subject-line">
            <span class="subject-label">Subject:</span>
            <strong>{{ $message->subject }}</strong>
        </div>
        @endif

        <div class="message-body">
            {!! nl2br(e($message->message)) !!}
        </div>

        <div class="message-reply">
            <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject ?? 'Your message' }}"
               class="btn btn-primary">
                <i class="fas fa-reply"></i> Reply via Email
            </a>
        </div>
    </div>
</div>
@endsection
