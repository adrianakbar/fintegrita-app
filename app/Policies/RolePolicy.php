<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Base policy berbasis role untuk resource panel admin Filament.
 *
 * Setiap policy model cukup meng-override konstanta role sesuai sensitivitasnya:
 *  - VIEW_ROLES   : boleh melihat daftar & detail
 *  - WRITE_ROLES  : boleh create/update
 *  - DELETE_ROLES : boleh delete (termasuk bulk delete)
 *
 * Catatan portal: model yang juga punya Portal resource (Order, Invoice,
 * License, Project, CourseEnrollment) menambahkan 'customer' ke VIEW_ROLES.
 * Isolasi data customer tetap ditegakkan ScopedToCustomer (query selalu
 * dibatasi customer_id milik user), dan WRITE/DELETE tidak pernah mencakup
 * customer — jadi portal tetap read-only.
 */
abstract class RolePolicy
{
    /** @var string[] Semua role staff yang lolos canAccessPanel('admin'). */
    protected const VIEW_ROLES = [
        'super_admin', 'director', 'finance', 'sales',
        'product_admin', 'project_manager', 'academy_admin', 'developer',
    ];

    /** @var string[] */
    protected const WRITE_ROLES = [
        'super_admin', 'director', 'finance', 'sales',
        'product_admin', 'project_manager', 'academy_admin', 'developer',
    ];

    /** @var string[] */
    protected const DELETE_ROLES = ['super_admin', 'director', 'finance'];

    public function viewAny(User $user): bool
    {
        return $this->hasRole($user, static::VIEW_ROLES);
    }

    public function view(User $user, Model $model): bool
    {
        return $this->hasRole($user, static::VIEW_ROLES);
    }

    public function create(User $user): bool
    {
        return $this->hasRole($user, static::WRITE_ROLES);
    }

    public function update(User $user, Model $model): bool
    {
        return $this->hasRole($user, static::WRITE_ROLES);
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->hasRole($user, static::DELETE_ROLES);
    }

    public function deleteAny(User $user): bool
    {
        return $this->hasRole($user, static::DELETE_ROLES);
    }

    public function restore(User $user, Model $model): bool
    {
        return $this->hasRole($user, static::DELETE_ROLES);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $this->hasRole($user, static::DELETE_ROLES);
    }

    /** @param  string[]  $roles */
    protected function hasRole(User $user, array $roles): bool
    {
        return in_array($user->role, $roles, true);
    }
}
