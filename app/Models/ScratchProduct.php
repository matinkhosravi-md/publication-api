<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScratchProduct extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        "code",
        "image",
        'product_id',
        'package_id',
        'windows_player',
        'expiration',
        'quantity'
    ];

    protected $hidden = [
        "deleted_at",
        "updated_at",
        "expiration"
    ];

    /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * @return BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_use_scratches')->withPivot('is_used_scratches');
    }
}
