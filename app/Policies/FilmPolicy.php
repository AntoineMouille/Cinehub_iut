<?php

namespace App\Policies;

use App\Models\Film;
use App\Models\User;

class FilmPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(User $user, Film $film): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    public function update(User $user, Film $film): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    public function delete(User $user, Film $film): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }
}
