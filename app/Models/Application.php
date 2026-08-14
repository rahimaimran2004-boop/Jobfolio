<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;
    protected $table = 'applications';

    // Define which attributes can be mass-assigned
    protected $fillable = [
        'jobposting_id', 
        'name', 
        'email', 
        'cover_letter'
    ];

    // Define the relationship with the job posting
    public function jobposting()
    {
        return $this->belongsTo(JobPosting::class, 'jobposting_id'); // 'jobposting_id' is the foreign key
    }
    // In Application.php Model
public function seeker()
{
    return $this->belongsTo(Seeker::class, 'email', 'email'); // Match on email
}

public function job()
{
    return $this->belongsTo(JobPosting::class, 'jobposting_id');
}
}
