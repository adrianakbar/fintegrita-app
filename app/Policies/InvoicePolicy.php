<?php

namespace App\Policies;

/**
 * Invoice: staff & customer (portal, ter-scope) boleh melihat.
 * Tulis: keuangan + sales. Hapus: super_admin/direktur/keuangan.
 */
class InvoicePolicy extends RolePolicy
{
    protected const VIEW_ROLES = [
        'super_admin', 'director', 'finance', 'sales',
        'product_admin', 'project_manager', 'academy_admin', 'developer', 'customer',
    ];

    protected const WRITE_ROLES = ['super_admin', 'director', 'finance', 'sales'];

    protected const DELETE_ROLES = ['super_admin', 'director', 'finance'];
}
