<?php

namespace App\Policies;

/**
 * Lisensi: staff operasional; customer boleh melihat di portal (read-only, ter-scope ScopedToCustomer).
 */
class LicensePolicy extends RolePolicy
{
    protected const VIEW_ROLES = [
        'super_admin', 'director', 'finance', 'sales',
        'product_admin', 'project_manager', 'academy_admin', 'developer', 'customer',
    ];
}
