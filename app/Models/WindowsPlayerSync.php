<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WindowsPlayerSync extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = "windows_player_sync";
    protected $fillable = ["course_windows_player","product_id"];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
