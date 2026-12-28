<?php

namespace Tests\Feature\Policies;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_admin_can_view_products(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $product = Product::factory()->create();

        $this->assertTrue($admin->can('view', $product));
    }

    public function test_manager_can_create_products(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');

        $this->assertTrue($manager->can('create', Product::class));
    }

    public function test_support_cannot_create_products(): void
    {
        $support = User::factory()->create();
        $support->assignRole('support');

        $this->assertFalse($support->can('create', Product::class));
    }

    public function test_customer_cannot_manage_products(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');
        $product = Product::factory()->create();

        $this->assertFalse($customer->can('view', $product));
        $this->assertFalse($customer->can('create', Product::class));
        $this->assertFalse($customer->can('update', $product));
        $this->assertFalse($customer->can('delete', $product));
    }

    public function test_admin_can_delete_products(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $product = Product::factory()->create();

        $this->assertTrue($admin->can('delete', $product));
    }

    public function test_manager_cannot_delete_products_without_permission(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');
        $product = Product::factory()->create();

        // Manager role doesn't have delete.products by default
        $this->assertFalse($manager->can('delete', $product));
    }

    public function test_policy_manage_inventory_checks_permission(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $product = Product::factory()->create();

        $this->assertTrue($admin->can('manageInventory', $product));

        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->assertFalse($customer->can('manageInventory', $product));
    }
}
