<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;
use Illuminate\Support\Str;

class Profile extends Model
{
    use SoftDeletes;
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->uuid) {
                $model->uuid = Str::uuid()->toString();
            }
        });
    }

    protected $dates = ['deleted_at'];
    protected $fillable = [
        'title',
        'firstname',
        'lastname',
        'email',
        'type',
        'organisation',
        'position',
        'contactnumber',
        'tracking_code',
        'project_id',
        'approval',
        'location',
        'temp_profile_id',
    ];

    public static function removeDuplicates()
    {
        $duplicates = self::select('id', 'title', 'firstname', 'lastname', 'email', 'type', 'organisation', 'position', 'contactnumber', 'location')
            ->groupBy('title', 'firstname', 'lastname', 'email', 'type', 'organisation', 'position', 'contactnumber', 'location')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            self::where('id', '!=', $duplicate->id)
                ->where('title', $duplicate->title)
                ->where('firstname', $duplicate->firstname)
                ->where('lastname', $duplicate->lastname)
                ->where('email', $duplicate->email)
                ->where('type', $duplicate->type)
                ->where('organisation', $duplicate->organisation)
                ->where('position', $duplicate->position)
                ->where('contactnumber', $duplicate->contactnumber)
                ->where('location', $duplicate->location)
                ->where('badge_count', 0) // Add condition to check badge_count
                ->delete();
        }
    }
}
