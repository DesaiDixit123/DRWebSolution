<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Services;
class Subservice extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'subservice_name',
        'image',
        'description',
        'status',
    ];

    // Relation: Subservice belongs to a Service
     public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }

}
