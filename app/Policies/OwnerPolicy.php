<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Aturan dasar: hanya pemilik data (user_id sama dengan akun aktif)
 * yang boleh melihat, mengubah, atau menghapus record.
 */
abstract class OwnerPolicy
{
    public function view(User $user, Model $model): bool
    {
        return $user->id === $model->user_id;
    }

    public function update(User $user, Model $model): bool
    {
        return $user->id === $model->user_id;
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->id === $model->user_id;
    }
}
