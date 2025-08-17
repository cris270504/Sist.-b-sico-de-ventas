<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class customer extends Model
{
    protected $fillable = ['name','phone', 'document_type', 'document_number'];
    protected $casts = [
        'active' => 'boolean',
    ];
    public function sales() {
        return $this->hasMany(Sale::class);
    }
}
