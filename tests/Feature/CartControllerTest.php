<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cant_add_to_cart()
    {
        $book = Book::factory()->create();
        $response = $this->post(route('cart.add', $book), ['quantity' => 1]);
        $response->assertRedirect('/login');
    }

    public function test_auth_user_can_add_to_cart()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        $response = $this->actingAs($user)->post(route('cart.add', $book), ['quantity' => 1]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
        ]);
    }

    public function test_auth_user_can_update_cart()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();
        $this->actingAs($user)->post(route('cart.add', $book), ['quantity' => 1]);

        $response = $this->actingAs($user)->patch(route('cart.update', $book), ['quantity' => 2]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
        ]);
    }

    public function test_auth_user_can_remove_from_cart()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();
        $this->actingAs($user)->post(route('cart.add', $book), ['quantity' => 1]);

        $response = $this->actingAs($user)->delete(route('cart.remove', $book));

        $response->assertStatus(302);
    }
}
