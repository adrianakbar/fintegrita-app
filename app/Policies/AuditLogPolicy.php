<?php

namespace App\Policies;

/** Audit log: hanya role keuangan yang boleh melihat. Hapus: super_admin/direktur. */
class AuditLogPolicy extends RolePolicy
{
    protected const VIEW_ROLES = ['super_admin', 'director', 'finance'];

    protected const WRITE_ROLES = ['super_admin', 'director', 'finance'];

    protected const DELETE_ROLES = ['super_admin', 'director'];
}
