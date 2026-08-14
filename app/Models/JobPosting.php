<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    use HasFactory;
    protected $table="jobposting";
    public $timestmaps=false;
    protected $fillable=['title', 'description', 'required_skills', 'salary','company_id'];

    public function applications() // use plural form for hasMany relationship
    {
        return $this->hasMany(Application::class, 'jobposting_id'); // 'jobposting_id' is the foreign key in 'applications' table
    }
    function company(){
    return $this->belongsTo(Company::class,'company_id');
}


}
