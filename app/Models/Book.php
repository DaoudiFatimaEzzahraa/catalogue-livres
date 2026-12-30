<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Book extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'author_id',
        'price',
        'available',
    ];
    protected function casts(): array
    {
        return [
            'available' => 'boolean',
            'price' => 'decimal:2',
        ];
    }
}
