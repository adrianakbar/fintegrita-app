<?php

namespace App\Policies;

/** Manajemen user & role: lihat hanya super_admin/direktur; ubah/hapus hanya super_admin. */
class UserPolicy extends RolePolicy
{
    protected const VIEW_ROLES = ['super_admin', 'director'];

    protected const WRITE_ROLES = ['super_admin'];

    protected const DELETE_ROLES = ['super_admin'];
}
