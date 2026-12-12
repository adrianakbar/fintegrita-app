<?php

namespace App\Policies;

/** Periode fiskal & tutup buku: hanya role keuangan. Hapus: super_admin/direktur. */
class FiscalPeriodPolicy extends RolePolicy
{
    protected const VIEW_ROLES = ['super_admin', 'director', 'finance'];

    protected const WRITE_ROLES = ['super_admin', 'director', 'finance'];

    protected const DELETE_ROLES = ['super_admin', 'director'];
}
