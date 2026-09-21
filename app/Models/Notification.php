<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = ['user_id' , 'title' , 'message' , 'destination','args','image','priority'];

    protected $hidden=["deleted_at","updated_at"];

    public function users()
    {
        return $this->belongsToMany(User::class,'user_has_notifications');
    }
}
