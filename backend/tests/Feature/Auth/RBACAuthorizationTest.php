<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class RBACAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_admin_has_all_permissions(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->assertTrue($admin->hasRole('admin'));
        $this->assertTrue($admin->can('view.dashboard'));
        $this->assertTrue($admin->can('create.products'));
        $this->assertTrue($admin->can('delete.customers'));
        $this->assertTrue($admin->can('edit.settings'));
    }

    public function test_manager_has_limited_permissions(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');

        $this->assertTrue($manager->hasRole('manager'));
        $this->assertTrue($manager->can('view.dashboard'));
        $this->assertTrue($manager->can('create.products'));
        $this->assertTrue($manager->can('view.orders'));

        // Manager should NOT have these permissions
        $this->assertFalse($manager->can('delete.categories'));
        $this->assertFalse($manager->can('delete.customers'));
        $this->assertFalse($manager->can('edit.settings'));
    }

    public function test_support_has_customer_service_permissions(): void
    {
        $support = User::factory()->create();
        $support->assignRole('support');

        $this->assertTrue($support->hasRole('support'));
        $this->assertTrue($support->can('view.orders'));
        $this->assertTrue($support->can('moderate.reviews'));

        // Support should NOT have product management
        $this->assertFalse($support->can('create.products'));
        $this->assertFalse($support->can('delete.products'));
        $this->assertFalse($support->can('view.payments'));
    }

    public function test_customer_has_no_admin_permissions(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->assertTrue($customer->hasRole('customer'));
        $this->assertFalse($customer->can('view.dashboard'));
        $this->assertFalse($customer->can('view.products'));
        $this->assertFalse($customer->can('view.customers'));
    }

    public function test_user_can_have_direct_permissions(): void
    {
        $user = User::factory()->create();
        $user->assignRole('customer');

        // Grant direct permission
        $user->givePermissionTo('view.reports');

        $this->assertTrue($user->can('view.reports'));
        $this->assertFalse($user->can('edit.settings'));
    }

    public function test_permission_cache_invalidates_on_role_change(): void
    {
        $user = User::factory()->create();
        $user->assignRole('customer');

        $this->assertFalse($user->can('view.dashboard'));

        // Upgrade to manager
        $user->syncRoles(['manager']);

        // Clear any potential cache
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->assertTrue($user->fresh()->can('view.dashboard'));
    }

    public function test_multiple_roles_combine_permissions(): void
    {
        $user = User::factory()->create();
        $user->assignRole(['support', 'manager']);

        // Should have permissions from both roles
        $this->assertTrue($user->can('view.orders'));       // support
        $this->assertTrue($user->can('moderate.reviews'));  // support
        $this->assertTrue($user->can('create.products'));   // manager
        $this->assertTrue($user->can('view.payments'));     // manager
    }

    public function test_permission_middleware_blocks_unauthorized_access(): void
    {
        $user = User::factory()->create();
        $user->assignRole('customer');

        $response = $this->actingAs($user, 'web')
            ->getJson('/api/v1/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_permission_middleware_allows_authorized_access(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin, 'web')
            ->getJson('/api/v1/admin/dashboard');

        $response->assertStatus(200);
    }

    public function test_revoked_permission_denies_access(): void
    {
        $user = User::factory()->create();
        $user->assignRole('customer');
        $user->givePermissionTo('delete.products');

        $this->assertTrue($user->can('delete.products'));

        // Revoke direct permission and clear Spatie permission cache
        $user->revokePermissionTo('delete.products');
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->assertFalse($user->fresh()->can('delete.products'));
    }

    public function test_manager_gets_403_on_delete_products(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');

        $response = $this->actingAs($manager, 'web')
            ->deleteJson('/api/v1/admin/products/1');

        $response->assertStatus(403);
    }

    public function test_support_can_view_orders_but_not_edit_products(): void
    {
        $support = User::factory()->create();
        $support->assignRole('support');

        $this->actingAs($support, 'web')
            ->getJson('/api/v1/admin/orders')
            ->assertStatus(200);

        $this->actingAs($support, 'web')
            ->putJson('/api/v1/admin/products/1', ['name' => 'Updated'])
            ->assertStatus(403);
    }

    public function test_customer_is_blocked_from_admin_routes(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer, 'web')
            ->getJson('/api/v1/admin/dashboard')
            ->assertStatus(403);

        $this->actingAs($customer, 'web')
            ->getJson('/api/v1/admin/products')
            ->assertStatus(403);

        $this->actingAs($customer, 'web')
            ->getJson('/api/v1/admin/orders')
            ->assertStatus(403);
    }

    public function test_forbidden_response_does_not_invalidate_session(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer, 'web')
            ->getJson('/api/v1/admin/dashboard')
            ->assertStatus(403);

        $this->actingAs($customer, 'web')
            ->getJson('/api/v1/me')
            ->assertStatus(200)
            ->assertJson(['data' => ['id' => $customer->id]]);
    }
}
