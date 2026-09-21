<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kalnoy\Nestedset\NodeTrait;
use Morilog\Jalali\Jalalian;

class Navbar extends Model
{
    use HasFactory, SoftDeletes , NodeTrait;

    protected $fillable = [
        "title",
        "icon",
        "slug",
        "parent_id",
        "href",
        "class_name",
        'priority'
    ];

    protected $hidden = [
        "deleted_at",
        '_lft',
        '_rgt',
        "created_at",
    ];

    public function getCreatedAtAttribute($value): string
    {
        return Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($value))
            ->timezone('Asia/Tehran')
        )->toString();
    }

}
