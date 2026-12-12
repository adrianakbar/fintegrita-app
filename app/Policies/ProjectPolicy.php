<?php

namespace App\Policies;

/**
 * Proyek klien: staff operasional; customer boleh melihat di portal (read-only, ter-scope ScopedToCustomer).
 */
class ProjectPolicy extends RolePolicy
{
    protected const VIEW_ROLES = [
        'super_admin', 'director', 'finance', 'sales',
        'product_admin', 'project_manager', 'academy_admin', 'developer', 'customer',
    ];
}
