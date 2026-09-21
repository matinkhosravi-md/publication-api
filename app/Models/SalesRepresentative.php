<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesRepresentative extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable=[
        "name",
        "slug",
        "file",
        "address",
        "city",
        "state",
        "phone"
    ];

    protected $hidden = [
        "deleted_at",
        'updated_at'
    ];
}
