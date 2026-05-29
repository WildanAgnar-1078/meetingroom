@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard User')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-stat bg-primary text-white">
            <div class="card-body">
                <h4>{{ $stats['total_bookings'] }}</h4>
                <p class="mb-0">Total Booking</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat bg-warning text-white">
            <div class="card-body">
                <h4>{{ $stats['pending_bookings'] }}</h4>
                <p class="mb-0">Menunggu</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat bg-success text-white">
            <div class="card-body">
                <h4>{{ $stats['approved_bookings'] }}</h4>
                <p class="mb-0">Disetujui</p>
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
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Booking Mendatang</h5>
            </div>
            <div class="card-body">
                @forelse($upcoming_bookings as $booking)
                    <div class="border-bottom py-2">
                        <strong>{{ $booking->title }}</strong>
                        <br><small>{{ $booking->room->name }} | {{ $booking->start_time->format('d/m/Y H:i') }}</small>
                        <span class="badge bg-{{ $booking->status == 'approved' ? 'success' : 'warning' }}">{{ $booking->status }}</span>
                    </div>
                @empty
                    <p class="text-muted">Tidak ada booking mendatang</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Riwayat Booking</h5>
            </div>
            <div class="card-body">
                @forelse($recent_bookings as $booking)
                    <div class="border-bottom py-2">
                        <strong>{{ $booking->title }}</strong>
                        <br><small>{{ $booking->room->name }} | {{ $booking->start_time->format('d/m/Y H:i') }}</small>
                    </div>
                @empty
                    <p class="text-muted">Belum ada booking</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection