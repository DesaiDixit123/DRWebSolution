<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectPayment extends Model
{
    protected $fillable = ['project_id','payment_date','amount','mode','reference','note'];
    public function project(){ return $this->belongsTo(Project::class, 'project_id'); }
}

