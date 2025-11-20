@extends('layouts.app')
@section('content')
    <div class="card">
        <h2>My Bookings</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($bookings->count() > 0)
            <table style="width:100%; border-collapse: collapse; margin-top:1rem;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="padding:0.75rem; text-align:left; border-bottom:2px solid #ddd;">Customer</th>
                        <th style="padding:0.75rem; text-align:left; border-bottom:2px solid #ddd;">Email</th>
                        <th style="padding:0.75rem; text-align:left; border-bottom:2px solid #ddd;">Date</th>
                        <th style="padding:0.75rem; text-align:left; border-bottom:2px solid #ddd;">Type</th>
                        <th style="padding:0.75rem; text-align:left; border-bottom:2px solid #ddd;">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td style="padding:0.75rem; border-bottom:1px solid #ddd;">{{ $booking->customer_name }}</td>
                            <td style="padding:0.75rem; border-bottom:1px solid #ddd;">{{ $booking->customer_email }}</td>
                            <td style="padding:0.75rem; border-bottom:1px solid #ddd;">{{ $booking->booking_date->format('d M Y') }}</td>
                            <td style="padding:0.75rem; border-bottom:1px solid #ddd;">{{ ucfirst(str_replace('_', ' ', $booking->booking_type)) }}</td>
                            <td style="padding:0.75rem; border-bottom:1px solid #ddd;">
                                @if($booking->booking_type === 'half_day')
                                    {{ ucfirst(str_replace('_', ' ', $booking->booking_slot)) }}
                                @elseif($booking->booking_type === 'custom')
                                    {{ date('g:i A', strtotime($booking->booking_from)) }} - {{ date('g:i A', strtotime($booking->booking_to)) }}
                                @else
                                    Full Day
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top:1rem;">{{ $bookings->links() }}</div>
        @else
            <p style="text-align:center; padding:2rem; color:#666;">No bookings yet.</p>
        @endif
    </div>
@endsection