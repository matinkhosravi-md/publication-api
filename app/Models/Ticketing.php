<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kalnoy\Nestedset\NodeTrait;
use Morilog\Jalali\Jalalian;

class Ticketing extends Model
{
    use HasFactory, SoftDeletes, NodeTrait;

    protected $fillable = [
        "user_id_from",
        'parent_id',
        'title',
        'text',
        'user_id_to',
        'department_id',
        'subject',
        'file'
    ];

    /**
     * @inheritDoc
     */
    protected $hidden = [
        '_lft',
        '_rgt',
        'updated_at',
        'deleted_at'
    ];

    protected $appends=["sender"];

    public function userTo()
    {
        return $this->belongsTo(User::class, 'user_id_to');
    }

    public function userFrom()
    {
        return $this->belongsTo(User::class, 'user_id_from');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * @inheritDoc
     */
    public function toArray()
    {
        $attributes = $this->attributesToArray();
        $attributes = array_merge($attributes, $this->relationsToArray());

        if (empty($attributes['children'])) {
            unset($attributes['children']);
        }

        unset($attributes['pivot']);

        return $attributes;
    }

    /**
     * @param $value
     * @return string
     */
    public function getCreatedAtAttribute($value)
    {
        return Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($value))
            ->timezone('Asia/Tehran')
        )->toString();
    }

    public function getSenderAttribute()
    {
       if ($this->userFrom()->first()->role=='admin')
       {
           return 'support';
       }
       return 'publisher';
    }
}
