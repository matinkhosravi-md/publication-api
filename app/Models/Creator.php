<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Creator extends Model
{
    use SoftDeletes, HasFactory;

    protected $table="creators";
    protected $fillable = [
    	"name",
    	"meta_name",
    	"file",
    	"skill",
    	"priority",
    	"image",
    	"academic_rank",
    	"field_of_study",
    	"teaching_university",
    	"extra_fields"
    ];
	protected $casts = [
    		'extra_fields' => 'array',
	];


    /**
     * @return BelongsToMany
     */
    public function products() :BelongsToMany
    {
        return $this->belongsToMany(Product::class,'product_has_creators');
    }
    /**
     * @param $value
     * @return string
     */
    public function getCreatedAtAttribute($value) :string
    {
        return Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($value))
            ->timezone('Asia/Tehran')
        )->toString();
    }

    /**
     * @return BelongsToMany
     */
    public function users() :BelongsToMany
    {
        return $this->belongsToMany(User::class,'user_is_creator')->withTimestamps();
    }
}
