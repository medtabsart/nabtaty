<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    protected $fillable = [
        'job_listing_id',
        'employee_id',
        'cover_letter',
        'status',
    ];

    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_listing_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
