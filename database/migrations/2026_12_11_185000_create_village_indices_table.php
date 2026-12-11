<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('village_indices', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year')->unique();
            $table->string('idm_status', 50)->nullable();
            $table->decimal('idm_score', 6, 4)->nullable();
            $table->decimal('idm_iks', 6, 4)->nullable();
            $table->decimal('idm_ike', 6, 4)->nullable();
            $table->decimal('idm_ikl', 6, 4)->nullable();
            $table->decimal('sdgs_score', 5, 2)->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('permissions') && Schema::hasTable('roles')) {
            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            $actions = ['ViewAny', 'View', 'Create', 'Update', 'Delete', 'DeleteAny'];
            $permissions = [];

            foreach ($actions as $action) {
                $permissions[] = Permission::firstOrCreate([
                    'name' => "{$action}:VillageIndex",
                    'guard_name' => 'web',
                ]);
            }

            foreach (['super_admin', 'admin_desa'] as $roleName) {
                $role = Role::where('name', $roleName)->first();
                if ($role) {
                    $role->givePermissionTo($permissions);
                }
            }

            app()[PermissionRegistrar::class]->forgetCachedPermissions();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('village_indices');
    }
};
