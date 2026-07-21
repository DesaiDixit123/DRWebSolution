<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'status',
        'seo_title',
        'seo_description',
        'created_by'
    ];

    public function author()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function teamMember()
    {
        return $this->belongsTo(Team::class, 'created_by');
    }
}
