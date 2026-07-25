@extends('admin.layouts.admin')

@section('title', 'Chi tiết Liên hệ')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 text-gray-800">Chi tiết Liên hệ #{{ $contact->id }}</h2>
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold text-primary">Thông tin người gửi</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Họ tên</th>
                            <td>{{ $contact->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $contact->email }}</td>
                        </tr>
                        <tr>
                            <th>Tài khoản</th>
                            <td>
                                @if($contact->customer_id)
                                    <span class="badge bg-success">Đã đăng ký (ID: {{ $contact->customer_id }})</span>
                                @else
                                    <span class="badge bg-secondary">Khách vãng lai</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Ngày gửi</th>
                            <td>{{ $contact->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Tiêu đề</th>
                            <td class="fw-bold">{{ $contact->subject }}</td>
                        </tr>
                    </table>
                    <div class="mt-3">
                        <label class="fw-bold">Nội dung liên hệ:</label>
                        <div class="p-3 bg-light border rounded mt-2">
                            {!! nl2br(e($contact->message)) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow mb-4 border-left-{{ $contact->status == 1 ? 'success' : 'warning' }}">
                <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Phản hồi của Admin</h6>
                    @if($contact->status == 1)
                        <span class="badge bg-success">Đã phản hồi lúc {{ \Carbon\Carbon::parse($contact->replied_at)->format('H:i d/m/Y') }}</span>
                    @else
                        <span class="badge bg-warning text-dark">Chưa phản hồi</span>
                    @endif
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($contact->status == 1)
                        <div class="p-3 bg-success text-white rounded mb-3">
                            {!! nl2br(e($contact->reply)) !!}
                        </div>
                        <hr>
                        <p class="text-muted small mb-1">Cập nhật lại phản hồi (nếu cần):</p>
                    @endif

                    <form action="{{ route('admin.contacts.reply', $contact->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="reply" rows="6" class="form-control @error('reply') is-invalid @enderror" placeholder="Nhập nội dung trả lời khách hàng..." required>{{ old('reply', $contact->reply) }}</textarea>
                            @error('reply')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> {{ $contact->status == 1 ? 'Cập nhật phản hồi' : 'Gửi phản hồi' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
