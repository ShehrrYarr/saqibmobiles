<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'occurred_at'   => 'datetime',
        'is_backfilled' => 'boolean',
    ];

    public function mobile()
    {
        return $this->belongsTo(Mobile::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record an event for a mobile, performed by the logged-in user.
     */
    public static function record(Mobile $mobile, string $event, array $data = [])
    {
        $user = auth()->user();

        return static::create(array_merge([
            'mobile_id'         => $mobile->id,
            'event'             => $event,
            'user_id'           => $user ? $user->id : null,
            'performed_by_name' => $user ? $user->name : null,
            'cost_price'        => $mobile->cost_price,
            'selling_price'     => $mobile->selling_price,
            'availability'      => $mobile->availability,
            'occurred_at'       => now(),
        ], $data));
    }

    public function performerName()
    {
        return optional($this->user)->name ?? $this->performed_by_name ?? 'Unknown';
    }
}
