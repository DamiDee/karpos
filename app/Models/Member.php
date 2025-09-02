<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // Keep for groups
use Illuminate\Database\Eloquent\Relations\HasMany; // For attendance records
use Illuminate\Database\Eloquent\Relations\HasManyThrough; // For events attended
use Illuminate\Database\Eloquent\Relations\BelongsTo; // 
// Temporarily remove Spatie trait
// use Spatie\Permission\Traits\HasRoles;


class Member extends Model
{
    use HasFactory;
    // Temporarily remove HasRoles trait


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'state',
        'country',
        'join_date',
        'status',
        'profile_picture',
        'user_id', // <--- Add user_id to fillable
    ];

     /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'date_of_birth' => 'date', // Cast these date columns
        'join_date' => 'date',
    ];

    /**
     * The groups that the member belongs to.
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_members');
    }

    /**
     * The events that the member is associated with.
     */
    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_member', 'member_id', 'event_id') ->withPivot('rsvp_status', 'rsvp_at', 'rsvp_notes');
    }

    /**
     * Get the attendance records for the member.
     */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }
    
    public function user(): BelongsTo // <--- Define the relationship
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the events the member has attended.
     */
    public function attendedEvents(): HasManyThrough
    {
        return $this->hasManyThrough(Event::class, AttendanceRecord::class);
    }
}