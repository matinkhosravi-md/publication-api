<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebinarUsers extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'webinar_has_users';

    protected $fillable = ['name', 'email'];

    protected $hidden = ['deleted_at'];

    public function webinar()
    {
        return $this->belongsTo(Webinar::class);
    }

}
