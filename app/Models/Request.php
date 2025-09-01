<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    protected $fillable = ['user_id', 'type', 'title', 'description', 'start_date', 'end_date', 'status', 'workflow_id'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workflow()
    {
        return $this->belongsTo(Workflow::class);
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class);
    }
}
