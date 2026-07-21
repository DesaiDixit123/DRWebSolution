<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name','email','phone','address','city','state','country','pincode',
        'status','created_by','updated_by','client_photo', 'notes', 'company_name'
    ];

    // Relationships
    public function projects()
    {
        return $this->hasMany(Project::class);
    }


}
