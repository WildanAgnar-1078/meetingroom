@extends('layouts.app')
@section('title', 'Dashboard Manager')
@section('page-title', 'Dashboard Manager')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-stat bg-warning text-white">
            <div class="card-body">
                <h4>{{ $stats['pending_bookings'] }}</h4>
                <p class="mb-0">Menunggu Persetujuan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat bg-info text-white">
            <div class="card-body">
                <h4>{{ $stats['today_bookings'] }}</h4>
                <p class="mb-0">Hari Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat bg-danger text-white">
            <div class="card-body">
                <h4>{{ $stats['high_priority'] }}</h4>
                <p class="mb-0">Prioritas Tinggi</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat bg-success text-white">
            <div class="card-body">
                <h4>{{ $stats['total_rooms'] }}</h4>
                <p class="mb-0">Total Ruangan</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Booking Menunggu Persetujuan</h5>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Ruangan</th>
                    <th>Judul</th>
                    <th>Waktu</th>
                    <th>Prioritas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent_bookings as $booking)
                <tr>
                    <td>{{ $booking->user->name }}</td>
                    <td>{{ $booking->room->name }}</td>
                    <td>{{ $booking->title }}</td>
                    <td>{{ $booking->start_time->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="badge bg-{{ $booking->priority == 'high' ? 'danger' : 'primary' }}">
                            {{ $booking->priority }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('manager.bookings.approve', $booking->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setuju?')">
                                <i class="bi bi-check-circle"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection