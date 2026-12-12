<?php

namespace App\Policies;

/**
 * Enrollment: staff operasional; customer boleh melihat di portal (read-only, ter-scope ScopedToCustomer).
 */
class CourseEnrollmentPolicy extends RolePolicy
{
    protected const VIEW_ROLES = [
        'super_admin', 'director', 'finance', 'sales',
        'product_admin', 'project_manager', 'academy_admin', 'developer', 'customer',
    ];
}
