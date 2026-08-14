<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    protected $table="companies";
    public $timestmaps=false;
    protected $fillable=['user_id','name', 'email', 'address', 'industry'];
   
    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class, 'company_id');
    }
}
