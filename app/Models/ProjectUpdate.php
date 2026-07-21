<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectUpdate extends Model
{
    protected $fillable = ['project_id','status','progress_percent','expected_end_date','comment'];
    public function project(){ return $this->belongsTo(ClientProjectHistory::class, 'project_id'); }
}
