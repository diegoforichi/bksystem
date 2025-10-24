<?php

namespace App\Policies;

use App\Models\BackupConfig;
use App\Models\User;

class BackupConfigPolicy
{
    public function before(?User $user): bool
    {
        return true;
    }

    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, BackupConfig $backupConfig): bool
    {
        return true;
    }

    public function create(?User $user): bool
    {
        return true;
    }

    public function update(?User $user, BackupConfig $backupConfig): bool
    {
        return true;
    }

    public function delete(?User $user, BackupConfig $backupConfig): bool
    {
        return true;
    }

    public function restore(?User $user, BackupConfig $backupConfig): bool
    {
        return false;
    }

    public function forceDelete(?User $user, BackupConfig $backupConfig): bool
    {
        return false;
    }
}
