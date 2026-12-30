<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Author extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont assignables en masse (renseignés par le formulaire).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'biography',
    ];

    // Relation : un auteur possède plusieurs livres
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
