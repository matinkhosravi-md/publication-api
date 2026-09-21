<?php

namespace App\Models;

use App\Enums\ProductStatusEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Publisher extends Model
{
    use SoftDeletes, HasFactory;
    protected $table = "publishers";
    protected $fillable = ["name", "meta_name","user_id","international_id","registry_number","file_upload","address","zip_code","economy_code","is_active","share"];
    protected $hidden=["is_active","deleted_at","updated_at"];

    public function products()
    {
        return $this->hasMany(Product::class)->where('status', '=', ProductStatusEnum::ENABLE()->value);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function images()
    {
        return $this->belongsToMany(Image::class, 'publisher_has_images')->withTimestamps();
    }

    public function fields()
    {
        return $this->belongsToMany(Field::class, 'publisher_has_fields')->withTimestamps();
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

    public function users()
    {
        return $this->belongsTo(User::class);
    }

}
