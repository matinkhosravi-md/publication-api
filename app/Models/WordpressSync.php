<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WordpressSync extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable=["wordpress_id","product_id",'type'];

    public function products()
    {
        return $this->belongsTo(Product::class);
    }
}
