<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class AdvertisementBanner extends Model
{
    use HasFactory,SoftDeletes;

    /**
     * @var string[]
     */
    protected $fillable=[
        'page','advertisement_id','field_id','file','priority'
    ];

    /**
     * @var string[]
     */
    protected $hidden=[
      "updated_at",
      'deleted_at'
    ];

    /**
     * @return BelongsTo
     */
    public function advertisement() : BelongsTo
    {
        return $this->belongsTo(Advertisement::class);
    }

    /**
     * @return BelongsTo
     */
    public function field() : BelongsTo
    {
        return  $this->belongsTo(Field::class);
    }

    /**
     * @param $value
     * @return string
     */
    public function getCreatedAtAttribute($value) : string
    {
        return Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($value))
            ->timezone('Asia/Tehran')
        )->toString();
    }
}
