@extends('layouts.app')
@section('title', 'Kelola Booking')
@section('page-title', 'Kelola Booking')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Semua Booking</h5>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Ruangan</th>
                    <th>User</th>
                    <th>Judul</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->room->name }}</td>
                    <td>{{ $booking->user->name }}</td>
                    <td>{{ $booking->title }}</td>
                    <td>{{ $booking->start_time->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="badge bg-{{ $booking->status == 'approved' ? 'success' : ($booking->status == 'pending' ? 'warning' : ($booking->status == 'rejected' ? 'danger' : 'secondary')) }}">
                            {{ $booking->status }}
                        </span>
                    </td>
                    <td>
                        @if($booking->status == 'pending')
                        <form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setuju?')">
                                <i class="bi bi-check-circle"></i>
                            </button>
                        </form>
                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $booking->id }}">
                            <i class="bi bi-x-circle"></i>
                        </button>
                        
                        <div class="modal fade" id="rejectModal{{ $booking->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.bookings.reject', $booking->id) }}">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Tolak Booking</h5>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Alasan Penolakan</label>
                                                <textarea name="notes" class="form-control" rows="3" required></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-danger">Tolak</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $bookings->links() }}
    </div>
</div>
@endsection