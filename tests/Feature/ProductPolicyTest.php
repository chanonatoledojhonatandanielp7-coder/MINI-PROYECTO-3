<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class ProductPolicyTest extends TestCase
{
    public function test_all_roles_can_consult_products(): void
    {
        foreach (['administrador', 'gerente', 'cliente'] as $role) {
            $user = new User(['role' => $role]);

            $this->assertTrue(Gate::forUser($user)->allows('viewAny', Product::class));
        }
    }

    public function test_admin_and_manager_can_manage_any_product(): void
    {
        $product = new Product(['seller_id' => 10, 'active' => false, 'stock' => 0]);

        foreach (['administrador', 'gerente'] as $role) {
            $user = new User(['role' => $role]);
            $gate = Gate::forUser($user);

            $this->assertTrue($gate->allows('create', Product::class));
            $this->assertTrue($gate->allows('view', $product));
            $this->assertTrue($gate->allows('update', $product));
            $this->assertTrue($gate->allows('delete', $product));
        }
    }

    public function test_client_can_view_visible_products_but_cannot_manage_them(): void
    {
        $client = new User(['role' => 'cliente']);
        $client->id = 5;
        $gate = Gate::forUser($client);
        $activeProduct = new Product(['seller_id' => 10, 'active' => true, 'stock' => 3]);
        $ownInactiveProduct = new Product(['seller_id' => 5, 'active' => false, 'stock' => 0]);
        $otherInactiveProduct = new Product(['seller_id' => 10, 'active' => false, 'stock' => 0]);

        $this->assertTrue($gate->allows('viewAny', Product::class));
        $this->assertTrue($gate->allows('view', $activeProduct));
        $this->assertTrue($gate->allows('view', $ownInactiveProduct));
        $this->assertFalse($gate->allows('view', $otherInactiveProduct));
        $this->assertFalse($gate->allows('create', Product::class));
        $this->assertFalse($gate->allows('update', $activeProduct));
        $this->assertFalse($gate->allows('delete', $activeProduct));
    }

    public function test_only_clients_can_purchase_available_products_from_others(): void
    {
        $client = new User(['role' => 'cliente']);
        $client->id = 5;
        $product = new Product(['seller_id' => 10, 'active' => true, 'stock' => 2]);

        $this->assertTrue(Gate::forUser($client)->allows('purchase', $product));
        $this->assertFalse(Gate::forUser(new User(['role' => 'administrador']))->allows('purchase', $product));
        $this->assertFalse(Gate::forUser(new User(['role' => 'gerente']))->allows('purchase', $product));
        $this->assertFalse(Gate::forUser($client)->allows('purchase', new Product([
            'seller_id' => 5, 'active' => true, 'stock' => 2,
        ])));
        $this->assertFalse(Gate::forUser($client)->allows('purchase', new Product([
            'seller_id' => 10, 'active' => false, 'stock' => 2,
        ])));
        $this->assertFalse(Gate::forUser($client)->allows('purchase', new Product([
            'seller_id' => 10, 'active' => true, 'stock' => 0,
        ])));
    }

    public function test_client_gets_forbidden_when_posting_directly_to_product_creation(): void
    {
        $client = new User(['role' => 'cliente']);

        $this->actingAs($client)
            ->postJson('/catalogo/productos', [])
            ->assertForbidden();
    }

    public function test_catalog_hides_product_administration_from_clients(): void
    {
        $client = new User(['role' => 'cliente']);

        $this->actingAs($client)
            ->get('/catalogo')
            ->assertOk()
            ->assertDontSee('+ Agregar producto')
            ->assertDontSee('id="productModal"', false);
    }

    public function test_catalog_shows_product_administration_to_admin_and_manager(): void
    {
        foreach (['administrador', 'gerente'] as $role) {
            $user = new User(['role' => $role]);

            $this->actingAs($user)
                ->get('/catalogo')
                ->assertOk()
                ->assertSee('+ Agregar producto')
                ->assertSee('id="productModal"', false);
        }
    }
}
