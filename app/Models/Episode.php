<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Episode extends Model
{
    use SoftDeletes;

    protected $table = "episodes";

    protected $fillable = ["course_id", "episode_number", "type", "title", "description", "disable"];

    protected $appends=["duration"];
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function video()
    {
        return $this->hasOne(Video::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function book()
    {
        return $this->hasOne(Book::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function sound()
    {
        return $this->hasOne(Sound::class);
    }

    public function annotations()
    {
        return $this->hasMany(Annotation::class);
    }

    public function userWatchLastPositions()
    {
        return $this->hasMany(UserWatchLastPosition::class);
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

    public function getDurationAttribute()
    {
        if ($this->type == 'video') {
            $video = $this->video()->first();
            return $video ? $video->duration : '';
        }

        if ($this->type == 'book' || $this->type == 'article') {
            $book = $this->book()->first();
            // اگر کتاب وجود نداشت، مقدار 0 برمی‌گرداند تا خطا ندهد
            return $book ? $book->pages_number : 0;
        }

        if ($this->type == 'sound') {
            $sound = $this->sound()->first();
            return $sound ? $sound->duration : '';
        }

        return 0;
    }
}
