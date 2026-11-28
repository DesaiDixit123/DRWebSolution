<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompletedProject extends Model
{
    use HasFactory;

    protected $table = 'completedProjects';
    protected $fillable = [
        'title',
        'slug',
        'service_id',
        'sub_service_id',
        'client_id',
        'project_url',
        'github_url',
        'image',
        'gallery_images',
        'apps_data',
        'video',
        'short_description',
        'description',
        'technologies',
        'status',
    ];

    protected $casts = [
        'technologies' => 'array',
        'gallery_images' => 'array',
        'apps_data' => 'array',
    ];

    public function service()
    {
        return $this->belongsTo(Services::class);
    }

    public function subService()
    {
        return $this->belongsTo(SubService::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

}
