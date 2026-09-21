<?php

namespace App\Models;

use App\Enums\ProductTypeEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Course extends Model
{
    use SoftDeletes;

    protected $table = "courses";
    protected $fillable = [
        "product_id",
        "title",
        "description",
        "views",
        "episode_count",
    ];

    protected $hidden = [
        "deleted_at",
        'updated_at'
    ];
    protected $appends = ["episode_time", "type"];

    /**
     * @return BelongsToMany
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'products_has_courses');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function episodes()
    {
        return $this->hasMany(Episode::class);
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

    public function getEpisodeTimeAttribute()
    {
        // جلوگیری از N+1 تا حد ممکن
        $this->loadMissing([
            'products',
            'episodes',
            'episodes.video',
            'episodes.sound',
            'episodes.book',
        ]);

        $product = $this->products->first();
        if (!$product) {
            return 'نامشخص';
        }

        $type = $product->type;

        $getSingleRelation = function ($episode, $relationName) {
            // اگر eager load شده باشد
            if (method_exists($episode, 'relationLoaded') && $episode->relationLoaded($relationName)) {
                $rel = $episode->{$relationName};

                // hasOne => Model | null
                if ($rel instanceof \Illuminate\Database\Eloquent\Model || $rel === null) {
                    return $rel;
                }

                // hasMany => Collection
                if ($rel instanceof \Illuminate\Support\Collection) {
                    return $rel->first();
                }
            }

            // fallback (query)
            return $episode->{$relationName}()->first();
        };

        $durationToMinutes = function ($duration) {
            if ($duration === null) return null;

            $duration = trim((string) $duration);
            if ($duration === '') return null;

            // HH:MM:SS
            if (preg_match('/^\d{1,2}:\d{2}:\d{2}$/', $duration)) {
                $parts  = explode(':', $duration);
                $hour   = isset($parts[0]) ? (int) $parts[0] : 0;
                $minute = isset($parts[1]) ? (int) $parts[1] : 0;
                $second = isset($parts[2]) ? (int) $parts[2] : 0;

                // اگر دقیقه/ثانیه غیرمنطقی بود، بی‌خیال
                if ($minute < 0 || $minute > 59 || $second < 0 || $second > 59) {
                    return null;
                }

                return ($hour * 60) + $minute + ($second / 60);
            }

            // اگر جایی duration به ثانیه ذخیره شده بود (اختیاری)
            if (is_numeric($duration)) {
                return ((int) $duration) / 60;
            }

            return null;
        };

        switch ($type) {
            case ProductTypeEnum::VIDEO()->value:
                $totalMinutes = 0.0;

                foreach ($this->episodes as $episode) {
                    $video = $getSingleRelation($episode, 'video');
                    if (!$video) continue;

                    $m = $durationToMinutes($video->duration ?? null);
                    if ($m !== null) $totalMinutes += $m;
                }

                return (int) round($totalMinutes);

            case ProductTypeEnum::Sound()->value:
                $totalMinutes = 0.0;

                foreach ($this->episodes as $episode) {
                    $sound = $getSingleRelation($episode, 'sound');
                    if (!$sound) continue;

                    $m = $durationToMinutes($sound->duration ?? null);
                    if ($m !== null) $totalMinutes += $m;
                }

                return (int) round($totalMinutes);

            case ProductTypeEnum::BOOK()->value:
            case ProductTypeEnum::Article()->value:
                $pages = 0;

                foreach ($this->episodes as $episode) {
                    $book = $getSingleRelation($episode, 'book');
                    if (!$book) continue;

                    $pages += (int) ($book->pages_number ?? 0);
                }

                return (int) $pages;

            default:
                return 'نامشخص';
        }
    }

    public function getTypeAttribute()
    {
        if ($this->products()->first() != null)
            return $this->products()->first()->type;
        return null;
    }

}
