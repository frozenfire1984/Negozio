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

    #[TestDox('Create item and see it in list page')]
    public function test_create_item_and_see_it_in_list_page(): void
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

    #[TestDox('Create item and see it in details page')]
    public function test_create_item_and_see_it_in_details_page(): void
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

    #[TestDox('Create item and check it in DB')]
    public function test_create_item_and_check_it_in_DB(): void
    {
        $user = User::factory()->create();

        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $response = $this->actingAs($user)->post(route('items.store', $list->id),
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

        $response->assertRedirect(route('items.index', $list->id));
    }

    #[TestDox('Edit item and see it in details page')]
    public function test_edit_item_and_see_it_in_details_page(): void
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

    #[TestDox('Edit item and see it in DB')]
    public function test_edit_item_and_see_it_in_DB(): void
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
            'id' => $item->id,
            'shopping_list_id' => $list->id,
            'name' => 'Eggs',
            'note' => 'Check cracks'
        ]);

        $response->assertRedirect(route('items.index', $list->id));
    }

    #[TestDox('User create item and transfer him to another list')]
    public function test_create_item_and_transfer_it_to_another_list(): void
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
            'id' => $item->id,
            'shopping_list_id' => $list_2->id,
            'name' => 'Milk',
            'note' => 'See expiration date'
        ]);

        $response->assertRedirect(route('items.show', $item->id));

        $response = $this->actingAs($user)->get(route('items.index', $list_2->id));
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Maxi shop');
        $response->assertSee('Milk');
    }

    #[TestDox('Create item and remove it')]
    public function test_create_item_and_remove_it(): void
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

        $response = $this->actingAs($user)->delete(route('items.destroy', $item->id));
        $response->assertRedirect(route('items.index', $list->id));

        $this->assertDatabaseMissing('items', [
            'id' => $item->id,
        ]);

        $this->app['session']->forget('success');

        $response = $this->actingAs($user)->get(route('items.index', $list->id));

        $response->assertViewHas('items', function ($items) use ($item) {
            return ! $items->contains('id', $item->id);
        });

        $response->assertStatus(200);
        $response->assertDontSee('Milk');
    }


    #[TestDox('Attacker dont see alien items list and dont see his create page')]
    public function test_attacker_dont_see_alien_items_list_and_dont_see_his_create_page(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $userAttacker = User::factory()->create();
        $response = $this->actingAs($userAttacker)->get(route('items.index', $list->id));
        $response->assertStatus(403);
        $response->assertDontSee('Shopping list for Lidl shop');

        $response = $this->actingAs($userAttacker)->get(route('items.create', $list->id));
        $response->assertStatus(403);
        $response->assertDontSee('Shopping list for Lidl shop');
    }

    #[TestDox('Attacker dont see alien item and dont get edit and delete page')]
    public function test_attacker_dont_see_alien_item_and_dont_get_edit_and_delete_page(): void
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

        $userAttacker = User::factory()->create();
        $response = $this->actingAs($userAttacker)->get(route('items.show', $item->id));
        $response->assertStatus(403);
        $response->assertDontSee('Shopping list for Lidl shop');

        $response = $this->actingAs($userAttacker)->get(route('items.edit', $item->id));
        $response->assertStatus(403);
        $response->assertDontSee('Shopping list for Lidl shop');

        $response = $this->actingAs($userAttacker)->get(route('items.delete', $item->id));
        $response->assertStatus(403);
        $response->assertDontSee('Shopping list for Lidl shop');
    }

    #[TestDox('Attacker dont create item in alien list')]
    public function test_attacker_dont_create_item_in_alien_list(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $userAttacker = User::factory()->create();

        /*$listOfAttacker = ShoppingList::factory()->create([
            'user_id' => $userAttacker->id,
            'name' => 'Shopping list of attacker',
        ]);*/

        $response = $this->actingAs($userAttacker)->post(route('items.store', $list->id),
            [
                'name' => 'Item of attacker',
                //'shopping_list_id' => $list->id,
            ]);

        //$response->assertSessionHasErrors('shopping_list_id');
        $response->assertStatus(403);
        $this->assertDatabaseCount('items', 0);
    }


    #[TestDox('Attacker dont edit alien item')]
    public function test_attacker_dont_edit_alien_item(): void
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

        $userAttacker = User::factory()->create();

        $response = $this->actingAs($userAttacker)->put(route('items.update', $item->id),
            [
                'name' => 'Item of attacker',
                'note' => 'This item was stolen'
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'shopping_list_id' => $list->id,
            'name' => 'Milk',
            'note' => 'See expiration date'
        ]);
    }

    #[TestDox('Attacker dont remove alien item')]
    public function test_attacker_dont_remove_alien_item(): void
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

        $userAttacker = User::factory()->create();

        $response = $this->actingAs($userAttacker)->delete(route('items.destroy', $item->id));

        $response->assertStatus(403);

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'shopping_list_id' => $list->id,
            'name' => 'Milk',
            'note' => 'See expiration date'
        ]);
    }
}
