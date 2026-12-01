<?php

namespace App\Policies;

use App\Models\PruebaUsabilidad;
use App\Models\User;

class PruebaUsabilidadPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, PruebaUsabilidad $prueba): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, PruebaUsabilidad $prueba): bool
    {
        return true;
    }

    public function delete(User $user, PruebaUsabilidad $prueba): bool
    {
        return true;
    }
}
