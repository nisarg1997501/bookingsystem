<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $casts = [
        'booking_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Simple overlap check
    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'booking_date',
        'booking_type',
        'booking_slot',
        'booking_from',
        'booking_to',
    ];


    public static function checkOverlap($date, $type, $slot = null, $from = null, $to = null)
    {
        $fullDayExists = self::where('booking_date', $date)
            ->where('booking_type', 'full_day')
            ->exists();

        if ($type === 'full_day') {
            return self::where('booking_date', $date)->exists();
        }

        if ($fullDayExists) {
            return true;
        }

        if ($type === 'half_day') {
            $sameSlot = self::where('booking_date', $date)
                ->where('booking_type', 'half_day')
                ->where('booking_slot', $slot)
                ->exists();

            if ($sameSlot) {
                return true;
            }

            $slotFrom = ($slot === 'first_half') ? '09:00:00' : '13:00:00';
            $slotTo = ($slot === 'first_half') ? '13:00:00' : '18:00:00';

            $customOverlap = self::where('booking_date', $date)
                ->where('booking_type', 'custom')
                ->where('booking_from', '<', $slotTo)
                ->where('booking_to', '>', $slotFrom)
                ->exists();

            return $customOverlap;
        }

        if ($type === 'custom') {
            $customOverlap = self::where('booking_date', $date)
                ->where('booking_type', 'custom')
                ->where('booking_from', '<', $to)
                ->where('booking_to', '>', $from)
                ->exists();

            if ($customOverlap) {
                return true;
            }

            $firstHalf = self::where('booking_date', $date)
                ->where('booking_type', 'half_day')
                ->where('booking_slot', 'first_half')
                ->exists();

            if ($firstHalf) {
                if ($from < '13:00:00' && $to > '09:00:00') {
                    return true;
                }
            }

            $secondHalf = self::where('booking_date', $date)
                ->where('booking_type', 'half_day')
                ->where('booking_slot', 'second_half')
                ->exists();

            if ($secondHalf) {
                if ($from < '18:00:00' && $to > '13:00:00') {
                    return true;
                }
            }
        }
        return false;
    }
}
