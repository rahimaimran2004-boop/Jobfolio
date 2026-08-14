<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seeker extends Model
{
    use HasFactory;
    protected $table="seekers";
    public $timestamps=false;
    protected $fillable=[ 'user_id','name','email','phone','education','resume_path','location','skills','address','desired_job'];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
    


}




