<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id','author_name','author_email','rating','title','body','status','is_spam'
    ];

    protected $casts = [
        'is_spam' => 'boolean'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public static function statuses()
    {
        return ['pending','approved','rejected','spam'];
    }
}
