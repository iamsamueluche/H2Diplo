<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SponsorLanding extends Model
{
    protected $table = 'sponsor_landing';

    protected $fillable = [
        'image', 'title', 'link', 'placement'
    ];
}
