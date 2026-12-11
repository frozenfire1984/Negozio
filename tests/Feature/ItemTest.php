<?php

namespace Tests\Feature;

use App\Models\ShoppingList;
use App\Models\User;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\TestDox;
use Tests\TestCase;

class ItemTest extends TestCase
{
    use RefreshDatabase;

    #[TestDox('User create list and item in them, and see this item in items list page')]
    public function test_user_create_list_and_item_in_them_and_see_this_item_in_items_list_page(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        Item::factory()->create([
            'shopping_list_id' => $list->id,
            'name' => 'Milk',
        ]);

        $response = $this->actingAs($user)->get(route('items.index', $list->id));
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Lidl shop');
        $response->assertSee('Milk');
    }

    #[TestDox('User create list and item in them, and see this item in own page')]
    public function test_user_create_list_and_item_in_them_and_see_this_item_in_own_page(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $item = Item::factory()->create([
            'shopping_list_id' => $list->id,
            'name' => 'Milk',
            'note' => 'See expiration date'
        ]);

        $response = $this->actingAs($user)->get(route('items.show', $item->id));
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Lidl shop');
        $response->assertSee('Milk');
        $response->assertSee('See expiration date');
    }

    #[TestDox('User create list and item in them, and see this item in DB')]
    public function test_user_create_list_and_item_in_them_and_see_this_item_in_db(): void
    {
        $user = User::factory()->create();

        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $this->actingAs($user)->post(route('items.store', $list->id),
            [
                'shopping_list_id' => $list->id,
                'name' => 'Milk',
                'note' => 'See expiration date'
            ]);

        $this->assertDatabaseHas('items', [
            'shopping_list_id' => $list->id,
            'name' => 'Milk',
            'note' => 'See expiration date'
        ]);
    }

    #[TestDox('User create item and edit him')]
    public function test_user_create_item_and_edit_him(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $item = Item::factory()->create([
            'shopping_list_id' => $list->id,
            'name' => 'Milk',
            'note' => 'See expiration date'
        ]);

        $response = $this->actingAs($user)->get(route('items.show', $item->id));
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Lidl shop');
        $response->assertSee('Milk');
        $response->assertSee('See expiration date');


        $item->update([
            'name' => 'Eggs',
            'note' => 'Check cracks'
        ]);

        $response = $this->actingAs($user)->get(route('items.show', $item->id));
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Lidl shop');
        $response->assertSee('Eggs');
        $response->assertSee('Check cracks');
    }

    #[TestDox('User create item and edit him, and check him id DB')]
    public function test_user_create_item_and_edit_him_and_check_him_id_db(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $item = Item::factory()->create([
            'shopping_list_id' => $list->id,
            'name' => 'Milk',
            'note' => 'See expiration date'
        ]);

        $response = $this->actingAs($user)->get(route('items.show', $item->id));
        $response->assertStatus(200);
        $response->assertSee('Milk');

        $response = $this->actingAs($user)->put(route('items.update', $item->id),
            [
                'name' => 'Eggs',
                'note' => 'Check cracks'
            ]);

        $this->assertDatabaseHas('items', [
            'shopping_list_id' => $list->id,
            'name' => 'Eggs',
            'note' => 'Check cracks'
        ]);

        $response->assertRedirect(route('items.index', $list->id));
    }

    #[TestDox('User create item transfer him to another list')]
    public function test_user_create_item_and_transfer_him_to_another_list(): void
    {
        $user = User::factory()->create();
        $list_1 = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $list_2 = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Maxi shop',
        ]);

        $item = Item::factory()->create([
            'shopping_list_id' => $list_1->id,
            'name' => 'Milk',
            'note' => 'See expiration date'
        ]);

        $response = $this->actingAs($user)->get(route('items.show', $item->id));
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Lidl shop');
        $response->assertSee('Milk');

        $response = $this->actingAs($user)->put(route('items.transfer_update', $item->id),
            [
                'new_shopping_list_id' => $list_2->id,
            ]);

        $this->assertDatabaseHas('items', [
            'shopping_list_id' => $list_2->id,
            'name' => 'Milk',
            'note' => 'See expiration date'
        ]);

        $response = $this->actingAs($user)->get(route('items.show', $item->id));
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Maxi shop');
        $response->assertSee('Milk');
    }
}
