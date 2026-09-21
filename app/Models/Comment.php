<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kalnoy\Nestedset\NodeTrait;
use Morilog\Jalali\Jalalian;

class Comment extends Model
{
    use SoftDeletes, HasFactory, NodeTrait;

    /**
     * @inheritDoc
     */
    protected $fillable = [
        'product_id',
        'status',
        'message',
        'user_id',
        'reply',
        'parent_id'
    ];

    protected $hidden = [
        '_lft',
        '_rgt',
        'parent_id',
        'updated_at',
        'deleted_at'
    ];
    /**
     * @return BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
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
}
