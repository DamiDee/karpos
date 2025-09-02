<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Group extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'group_type',
    ];
    public function events(): BelongsToMany
{
    return $this->belongsToMany(Event::class); // By default, Laravel assumes event_group pivot
}

    /**
     * The members that belong to the group.
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'group_members');
    }
}