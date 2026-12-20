<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_products_page(): void
    {
        $response = $this->get('/products');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_add_product_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/add-product');

        $response->assertStatus(200);
    }
}
