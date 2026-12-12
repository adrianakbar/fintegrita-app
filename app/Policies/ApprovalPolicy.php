<?php

namespace App\Policies;

/** Approval: semua staff boleh melihat & memproses; hapus hanya super_admin/direktur/keuangan (default RolePolicy). */
class ApprovalPolicy extends RolePolicy
{
}
