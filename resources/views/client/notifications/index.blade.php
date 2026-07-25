@extends('client.layouts.app')

@section('title', 'Thông báo của tôi')

@section('content')
    <div class="bg-white p-4 rounded shadow-sm">
        <h2 class="mb-4 text-uppercase border-bottom pb-2">Thông báo của tôi</h2>

        @if ($notifications->isEmpty())
            <div class="alert alert-info text-center">
                Bạn chưa có thông báo nào.
            </div>
        @else
            <div class="mt-3">
                @foreach($notifications as $notification)
                    <div class="alert alert-warning border border-warning shadow-sm mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong><i class="bi bi-chat-square-quote"></i> Phản hồi liên hệ: {{ $notification->subject }}</strong>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($notification->replied_at)->format('d/m/Y H:i') }}</small>
                        </div>
                        <p class="mb-2"><strong>Bạn:</strong> {{ Str::limit($notification->message, 100) }}</p>
                        <hr>
                        <p class="mb-0 text-dark"><strong>Admin:</strong> {!! nl2br(e($notification->reply)) !!}</p>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $notifications->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
