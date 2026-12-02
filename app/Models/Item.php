<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category',
        'total_stock',
        'available_stock',
        'condition',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'total_stock' => 'integer',
            'available_stock' => 'integer',
        ];
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function isBorrowable(): bool
    {
        return in_array(
            $this->condition,
            ['baik', 'rusak_ringan'],
            true
        ) && $this->available_stock > 0;
    }
}