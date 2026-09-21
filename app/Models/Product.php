<?php

namespace App\Models;

use App\Enums\CommentStatusEnum;
use App\Enums\ProductStatusEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Morilog\Jalali\Jalalian;

class Product extends Model
{
    const GrayScale = '30000';
    use SoftDeletes, HasFactory;

    /**
     * @inheritDoc
     */
    protected $fillable = [
        'views',
        'user_id',
        'publisher_id',
        'title',
        'type',
        'status',
        'discount_type',
        'discount',
        'book_format',
        'parent_id',
        'description',
        'price',
        'windows_player',
        'price_after_discount',
        'price_after_windows_player',
        'is_free',
        "isbn",
        "isbn13",
        "printing_number",
        "vip_product"
    ];

    /**
     * @inheritDoc
     */
    protected $hidden = [
        'user_id',
        'publisher_id',
        'creator_id',
        'deleted_at',
        'child_id',
    ];

    /**
     * @inheritDoc
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $appends = ['price_after_discount', 'price_after_windows_player', 'duration', 'license', 'user_has_this_product', 'gray_scale', 'book_format'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    /**
     * @return BelongsToMany
     */
    public function creators()
    {
        return $this->belongsToMany(Creator::class, 'product_has_creators')->withPivot('role');
    }

    /**
     * @return BelongsToMany
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_has_categories');
    }

    /**
     * @return BelongsToMany
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'product_has_tags');
    }

    /**
     * @return BelongsToMany
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'products_has_courses');
    }

    /**
     * @return HasMany
     */
    public function comments()
    {
        return $this->hasMany(Comment::class)->where('status', CommentStatusEnum::APPROVED()->value);
    }

    /**
     * @return BelongsTo
     */
    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }

    /**
     * @return BelongsTo
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * @return BelongsTo
     */
    public function sound(): BelongsTo
    {
        return $this->belongsTo(Sound::class);
    }

    /**
     * @return BelongsToMany
     */
    public function package(): BelongsToMany
    {
        return $this->belongsToMany(Package::class, 'package_has_products');
    }

    /**
     * @return HasMany
     */
    public function baskets(): HasMany
    {
        return $this->hasMany(Basket::class);
    }

    /**
     * @return BelongsToMany
     */
    public function userHasProducts(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_has_products')->withPivot('license')->where('user_id', request()->user()->id)->withTimestamps();
    }

    /**
     * @return HasMany
     */
    public function windowsPlayer(): HasMany
    {
        return $this->hasMany(WindowsPlayerSync::class);
    }

    /**
     * @return BelongsToMany
     */
    public function banners(): BelongsToMany
    {
        return $this->belongsToMany(Banner::class);
    }

    /**
     * @return BelongsToMany
     */
    public function images(): BelongsToMany
    {
        return $this->belongsToMany(Image::class, 'product_has_images')->withTimestamps();
    }

    /**
     * @return HasMany
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function userHasWatchlist(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_has_watchlist')->withTimestamps();
    }

    public function productHasCreditCode(): BelongsToMany
    {
        return $this->belongsToMany(CreditCode::class, 'product_has_credit_codes')->withTimestamps();
    }

    /**
     * @return BelongsToMany
     */
    public function advertisementVideos(): BelongsToMany
    {
        return $this->belongsToMany(AdvertisementVideo::class, 'advertisement_videos_has_products');
    }

    /**
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(Product::class, 'parent_id');
    }

    /**
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'parent_id');
    }

    /**
     * @param Builder $query
     * @param         $value
     */
    public function filterByCategories(Builder $query, $value)
    {
        $query->whereHas('categories', function ($subQuery) use ($value) {
            $subQuery->where('category_id', $value);
        });
    }

    public function scopeStatus($query)
    {
        return $query->where('status', '=', ProductStatusEnum::ENABLE()->value);
    }

    public function scopeParent($query)
    {
        // Catalog roots now include independently purchasable physical editions.
        return $query->where(function ($q) {
            $q->whereNull('parent_id')->orWhere('type', 'book');
        });
    }

    public function getBookFormatAttribute($value)
    {
        if (!in_array($this->type, ['book', 'e-book'], true)) return null;
        return $value ?: ($this->type === 'book' && $this->parent_id !== null ? 'physical' : 'electronic');
    }

    public function isPhysicalBook(): bool
    {
        return $this->type === 'book' && $this->book_format === 'physical';
    }

    public function scopePhysicalBook($query)
    {
        return $query->where('type', 'book')->where(function ($q) {
            $q->where('book_format', 'physical')->orWhere(function ($legacy) {
                $legacy->whereNull('book_format')->whereNotNull('parent_id');
            });
        });
    }

    public function scopeElectronicBook($query)
    {
        return $query->whereIn('type', ['book', 'e-book'])->where(function ($q) {
            $q->where('book_format', 'electronic')->orWhere(function ($legacy) {
                $legacy->whereNull('book_format')->whereNull('parent_id');
            });
        });
    }

    public function scopeCatalogType($query, $type)
    {
        if ($type === 'physical_book') return $query->physicalBook();
        if (in_array($type, ['book', 'e-book', 'electronic_book'], true)) return $query->electronicBook();
        return $query->where('type', $type);
    }

    public function relatedBook(bool $publishedOnly = true): ?Product
    {
        if ($this->isPhysicalBook()) {
            $query = $this->parent()->electronicBook();
        } elseif ($this->book_format === 'electronic') {
            $query = $this->children()->physicalBook()->orderBy('id');
        } else {
            return null;
        }
        if ($publishedOnly) $query->status();
        return $query->with('images')->first();
    }

    public function sampleProduct(): ?Product
    {
        return $this->isPhysicalBook() ? $this->relatedBook() : $this;
    }

    /**
     * @param Builder $query
     * @param         $value
     */
    public function filterByPublisher(Builder $query, $value)
    {
        $query->whereHas('publisher', function ($subQuery) use ($value) {
            $subQuery->where('publishers.name', $value);
        });
    }

    /**
     * @param Builder $query
     * @param         $value
     */
    public function filterByCreators(Builder $query, $value)
    {
        $query->whereHas('creators', function ($subQuery) use ($value) {
            $subQuery->where('creators.name', $value);
        });
    }

    /**
     * @param Builder $query
     * @param         $value
     */
    public function filterByTags(Builder $query, $value)
    {
        $query->whereHas('tags', function ($subQuery) use ($value) {
            $subQuery->where('tags.name', $value);
        });
    }

    /**
     * @param Builder $query
     *
     * @return \Closure
     */
    public function includeFilteredComments(Builder $query): \Closure
    {
        return function ($query) {
            $query->where('status', 'approved');
        };
    }

    /**
     * Get the product's price after discount.
     *
     * @return string
     */
    public function getPriceAfterDiscountAttribute(): float|int|string|null
    {
        if ($this->discount > 0) {
            if ($this->discount_type == 'percent') {
                if ($this->isPhysicalBook() && request()->user() && request()->user()->subscription_time >= 0) {
                    return (int)(($this->price * (100 - ($this->discount + request()->user()->subscription_discount))) / 100);
                } else {
                    return (int)(($this->price * (100 - $this->discount)) / 100);
                }
            }
            if ($this->isPhysicalBook() && request()->user() && request()->user()->subscription_time >= 0) {
                $price = $this->price - $this->discount;
                return (int)($price * (100 - request()->user()->discount) / 100);
            } else {
                return $this->price - $this->discount;
            }
        } elseif ($this->discount == 0 && $this->isPhysicalBook() && request()->user() && request()->user()->subscription_time >= 0) {
            return (int)(($this->price * (100 - request()->user()->subscription_discount)) / 100);
        }
        return $this->price;
    }

    /**
     * @return float|int|string|null
     */
    public function getPriceAfterWindowsPlayerAttribute()
    {
        if ($this->windows_player != 0) {
            return ($this->getPriceAfterDiscountAttribute() + config('constants.windowsPlayerPrice'));
        }
        return $this->getPriceAfterDiscountAttribute();
    }

    /**
     * @param $value
     * @return string
     */
    public function getCreatedAtAttribute($value): string
    {
        return Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($value))
            ->timezone('Asia/Tehran')
        )->toString();
    }

    public function getDurationAttribute(): string
    {
        if ($this->courses()->first() != null) {
            return $this->courses()->first()->episode_time;
        }
        return $this->isPhysicalBook() ? '0' : 'نامشخص';
    }

    public function getLicenseAttribute()
    {
        $license = $this->userHasProducts()->first();
        return $license != null ? $license->pivot->license : null;
    }

    public function bookmark(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function getUserHasThisProductAttribute(): bool
    {
        return !!$this->userHasProducts()->first();
    }

    /**
     * @return float|int|string|null
     */
    public function getGrayScaleAttribute(): float|int|string|null
    {
        if ($this->isPhysicalBook() && $this->status == ProductStatusEnum::ENABLE()->value) {
            return $this->getPriceAfterDiscountAttribute() - self::GrayScale;
        }
        return null;
    }
}
