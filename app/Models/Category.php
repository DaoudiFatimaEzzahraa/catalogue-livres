<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Category extends Model
{
    protected $fillable = [
        'name',
    ];
    // Relation : une catégorie possède plusieurs livres (via la table pivot)
    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class);
    }
}
