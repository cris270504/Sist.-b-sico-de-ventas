<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','description','price','stock','active','category_id'];

    protected $casts = [
        'price' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function saleItems() {
        return $this->hasMany(Sale_Item::class);
    }
}
