<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
