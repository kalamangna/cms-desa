<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\VillageIndex;
use Illuminate\Auth\Access\HandlesAuthorization;

class VillageIndexPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:VillageIndex');
    }

    public function view(AuthUser $authUser, VillageIndex $villageIndex): bool
    {
        return $authUser->can('View:VillageIndex');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:VillageIndex');
    }

    public function update(AuthUser $authUser, VillageIndex $villageIndex): bool
    {
        return $authUser->can('Update:VillageIndex');
    }

    public function delete(AuthUser $authUser, VillageIndex $villageIndex): bool
    {
        return $authUser->can('Delete:VillageIndex');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:VillageIndex');
    }

    public function restore(AuthUser $authUser, VillageIndex $villageIndex): bool
    {
        return $authUser->can('Restore:VillageIndex');
    }

    public function forceDelete(AuthUser $authUser, VillageIndex $villageIndex): bool
    {
        return $authUser->can('ForceDelete:VillageIndex');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:VillageIndex');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:VillageIndex');
    }

    public function replicate(AuthUser $authUser, VillageIndex $villageIndex): bool
    {
        return $authUser->can('Replicate:VillageIndex');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:VillageIndex');
    }

}