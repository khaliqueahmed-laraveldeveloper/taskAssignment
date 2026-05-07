<?php

namespace App\Models;

use App\Models\Project;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


#[Fillable(['project_id', 'name', 'priority'])]
class Task extends Model
{
    protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
    ];
    
    //Create one task belong to one project simple:
    public function project() :BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
