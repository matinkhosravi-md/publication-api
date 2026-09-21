<?php

namespace App\Models;

use App\Enums\ProductStatusEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kalnoy\Nestedset\NodeTrait;
use Morilog\Jalali\Jalalian;

class Category extends Model
{
    use NodeTrait, SoftDeletes;

    /**
     * @inheritDoc
     */
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'order'
    ];


    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_has_categories')->where('status', '=', ProductStatusEnum::ENABLE()->value);
    }

    public function fields(){
        return $this->belongsToMany(Field::class,'field_has_categories');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function banners()
    {
        return $this->hasMany(Banner::class);
    }


    /**
     * @inheritDoc
     */
    protected $hidden = [
        '_lft',
        '_rgt',
        'parent_id',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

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
