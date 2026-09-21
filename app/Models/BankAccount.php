<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ["user_id", "card_number", "sheba", 'bank_id'];

    protected $appends = ["bank_name"];

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', '=', 1);
    }

    /**
     * @return HigherOrderBuilderProxy|mixed
     */
    public function getBankNameAttribute(): mixed
    {
        return $this->bank()->first()->name;
    }
}
