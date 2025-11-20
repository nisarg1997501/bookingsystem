@extends('layouts.app')
@section('content')
    <div class="card">
        <h2>Create Booking</h2>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('bookings.store') }}">
            @csrf
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>Customer Name *</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required>
                </div>
                <div class="form-group">
                    <label>Customer Email *</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" required>
                </div>
                <div class="form-group">
                    <label>Booking Date *</label>
                    <input type="date" name="booking_date" value="{{ old('booking_date') }}" min="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Booking Type *</label>
                    <select name="booking_type" id="booking_type" required>
                        <option value="">Select Type</option>
                        <option value="full_day" {{ old('booking_type') == 'full_day' ? 'selected' : '' }}>Full Day</option>
                        <option value="half_day" {{ old('booking_type') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                        <option value="custom" {{ old('booking_type') == 'custom' ? 'selected' : '' }}>Custom</option>
                    </select>
                </div>
                <div class="form-group" id="slot_field" style="display:none;">
                    <label>Booking Slot *</label>
                    <select name="booking_slot" id="booking_slot">
                        <option value="">Select Slot</option>
                        <option value="first_half" {{ old('booking_slot') == 'first_half' ? 'selected' : '' }}>First Half (9 AM - 1 PM)</option>
                        <option value="second_half" {{ old('booking_slot') == 'second_half' ? 'selected' : '' }}>Second Half (1 PM - 6 PM)</option>
                    </select>
                </div>
                <div class="form-group" id="from_field" style="display:none;">
                    <label>From Time *</label>
                    <input type="time" name="booking_from" id="booking_from" value="{{ old('booking_from') }}">
                </div>
                <div class="form-group" id="to_field" style="display:none;">
                    <label>To Time *</label>
                    <input type="time" name="booking_to" id="booking_to" value="{{ old('booking_to') }}">
                </div>
            </div>
            <button type="submit" class="btn">Create Booking</button>
        </form>
    </div>

    <style>
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        .form-group input, .form-group select { 
            width: 100%; 
            padding: 0.75rem; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
        }
    </style>

    <script>
        const typeField = document.getElementById('booking_type');
        const slotField = document.getElementById('slot_field');
        const fromField = document.getElementById('from_field');
        const toField = document.getElementById('to_field');

        typeField.addEventListener('change', function() {
            slotField.style.display = 'none';
            fromField.style.display = 'none';
            toField.style.display = 'none';

            document.getElementById('booking_slot').removeAttribute('required');
            document.getElementById('booking_from').removeAttribute('required');
            document.getElementById('booking_to').removeAttribute('required');

            if (this.value === 'half_day') {
                slotField.style.display = 'block';
                document.getElementById('booking_slot').setAttribute('required', 'required');
            } else if (this.value === 'custom') {
                fromField.style.display = 'block';
                toField.style.display = 'block';
                document.getElementById('booking_from').setAttribute('required', 'required');
                document.getElementById('booking_to').setAttribute('required', 'required');
            }
        });

        // Trigger on load
        if (typeField.value) {
            typeField.dispatchEvent(new Event('change'));
        }
    </script>
@endsection
