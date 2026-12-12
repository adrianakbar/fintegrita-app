<?php

namespace App\Policies;

/** Rekening kas/bank: hanya role keuangan. Hapus: super_admin/direktur. */
class CashAccountPolicy extends RolePolicy
{
    protected const VIEW_ROLES = ['super_admin', 'director', 'finance'];

    protected const WRITE_ROLES = ['super_admin', 'director', 'finance'];

    protected const DELETE_ROLES = ['super_admin', 'director'];
}
