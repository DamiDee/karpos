<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceRecord extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'member_id',
        'event_id',
        'attended_at',
        'check_in_method',
        'notes',
    ];

     /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'attended_at' => 'datetime', // Cast the attendance time
    ];


    /**
     * Get the member associated with the attendance record.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the event associated with the attendance record.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}