<?php

namespace App\Policies;

/** Pengeluaran: semua staff boleh melihat; tulis hanya keuangan; hapus super_admin/direktur. */
class ExpensePolicy extends RolePolicy
{
    protected const WRITE_ROLES = ['super_admin', 'director', 'finance'];

    protected const DELETE_ROLES = ['super_admin', 'director'];
}
