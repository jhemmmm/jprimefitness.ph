<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Permission::findOrCreate('void payrolls');
        Role::findByName('super admin')->givePermissionTo('void payrolls');

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Role::findByName('super admin')->revokePermissionTo('void payrolls');
        Permission::findByName('void payrolls')->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
