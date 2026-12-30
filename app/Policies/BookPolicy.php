<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function updatePrice(User $user, Book $book): bool
    {
        return $user->role === 'manager';
    }
}
