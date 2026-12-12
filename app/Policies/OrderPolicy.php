<?php

namespace App\Policies;

/**
 * Order: staff operasional; customer boleh melihat di portal (read-only, ter-scope ScopedToCustomer).
 */
class OrderPolicy extends RolePolicy
{
    protected const VIEW_ROLES = [
        'super_admin', 'director', 'finance', 'sales',
        'product_admin', 'project_manager', 'academy_admin', 'developer', 'customer',
    ];
}
