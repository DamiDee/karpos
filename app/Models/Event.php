<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Event extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'type',
        'start_date', // <--- Renamed from 'date'
        'description',
        'duration', // <--- Added duration
        'recurrence_type', // <--- Added recurrence type
        'recurrence_interval', // <--- Added recurrence interval
        'recurrence_days', // <--- Added recurrence days
        'recurrence_until', // <--- Added recurrence until
    ];


     /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'start_date' => 'datetime', // <--- Cast start_date as datetime
        'recurrence_days' => 'json', // <--- Cast recurrence_days as json (will return array/object)
        'recurrence_until' => 'date', // <--- Cast recurrence_until as date
    ];

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class); // By default, Laravel assumes event_group pivot
    }

    public function members(): BelongsToMany 
    {
        return $this->belongsToMany(Member::class, 'event_member', 'event_id', 'member_id')
        ->withPivot('rsvp_status', 'rsvp_at', 'rsvp_notes');
    }


    /**
     * Get the attendance records for the event.
     */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    /**
     * Get the members who attended this event.
     */
    public function attendees(): HasManyThrough
    {
        return $this->hasManyThrough(Member::class, AttendanceRecord::class);
    }
}