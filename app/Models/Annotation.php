<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Annotation extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'annotations';
    protected $fillable = ["note", 'episode_id', 'type', 'start_position', 'end_position','user_id'];

    public function episode()
    {
        return $this->belongsTo(Episode::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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
