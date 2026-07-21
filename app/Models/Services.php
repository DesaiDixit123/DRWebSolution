<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected $fillable = [
        'service_name',
        'description',
        'image',
        'status',
    ];

      public function subservices()
    {
        return $this->hasMany(Subservice::class, 'service_id');
    }

}
