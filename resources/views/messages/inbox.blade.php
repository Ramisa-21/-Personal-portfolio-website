@extends('layouts.app')

@section('title', 'My Inbox')

@section('content')
<style>
    body { background:#000; font-family:Arial,sans-serif; color:#fff; }
    .inbox-page {
        min-height: 100vh;
        padding: 40px 20px;
        max-width: 900px;
        margin: 0 auto;
    }
    .inbox-title {
        text-align: center;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 20px;
    }
    .message-card {
        background:#111;
        border:1px solid #333;
        border-radius:10px;
        padding:16px;
        margin-bottom:14px;
        box-shadow:0 4px 8px rgba(0,0,0,.4);
    }
    .message-header {
        font-weight:600;
        margin-bottom:6px;
        color:#6c48ff;
    }
    .message-meta {
        font-size: 13px;
        color:#aaa;
        margin-bottom:8px;
    }
    .message-body {
        font-size:14px;
        line-height:1.4;
        color:#ddd;
    }
</style>

<div class="inbox-page">
    <h1 class="inbox-title">My Inbox</h1>

    @if($messages->isEmpty())
        <p style="text-align:center;color:#aaa;">You have no messages yet.</p>
    @else
        @foreach($messages as $msg)
            <div class="message-card">
                <div class="message-header">{{ $msg->subject ?? 'No Subject' }}</div>
                <div class="message-meta">
                    From: {{ $msg->name }} ({{ $msg->email }}) |
                    {{ $msg->created_at->diffForHumans() }}
                </div>
                <div class="message-body">
                    {{ $msg->message }}
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection
