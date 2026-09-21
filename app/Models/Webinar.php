<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Webinar extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'description', 'image', 'start_at', 'expired', 'url'];

    protected $hidden = ['deleted_at'];

    public function user()
    {
        return $this->hasMany(WebinarUser::class);
    }

}
