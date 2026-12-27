<?php

namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestDox;
use Tests\TestCase;
use App\Models\User;
use App\Models\ShoppingList;
use App\Models\Shop;

class ShoppingListTest extends TestCase
{
    use RefreshDatabase;

    #[TestDox('Unauthorized user try to get shopping lists, but get redirect to login page')]
    public function test_unauthorized_user_redirect_to_login(): void
    {
        $response = $this->get('/shopping-lists');
        $response->assertRedirect(route('login'));
    }

    #[TestDox('Create list with empty name and get error')]
    public function test_create_list_with_empty_name_and_get_error(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('shopping-lists.store'),['name' => '',]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('shopping_lists', 0);
    }

    #[TestDox('Create list and see it in page')]
    public function test_create_list_and_see_it_in_page(): void
    {
        $user = User::factory()->create();
        ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $response = $this->actingAs($user)->get('/shopping-lists');
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Lidl shop');
    }

    #[TestDox('Create list by post and check it in DB')]
    public function test_create_list_by_post_and_check_it_in_db(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('shopping-lists.store'),
            [
                'name' => 'Shopping list for Lidl shop',
                'notes' => 'Don\'t forget take discount card'
            ]);

        $this->assertDatabaseHas('shopping_lists', [
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
            'notes' => 'Don\'t forget take discount card'
        ]);

        $response->assertRedirect(route('shopping-lists.index'));
    }

    #[TestDox('Edit list and see it in page')]
    public function test_edit_list_and_see_it_in_page(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $response = $this->actingAs($user)->get('/shopping-lists');
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Lidl shop');

        $response = $this->actingAs($user)->get(route('shopping-lists.edit', $list->id));
        $response->assertSee('<button class="btn" type="submit">Сохранить</button>', false);

        $list->update([
            'name' => 'Shopping list for Maxi shop',
        ]);

        $response = $this->actingAs($user)->get('/shopping-lists');
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Maxi shop');
    }

    #[TestDox('Edit list by put and check it in DB')]
    public function test_edit_list_by_put_and_check_it_id_db(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $response = $this->actingAs($user)->get('/shopping-lists');
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Lidl shop');

        $response = $this->actingAs($user)->put(route('shopping-lists.update', $list->id),
            [
                'name' => 'Shopping list for Maxi shop',
                'notes' => 'Don\'t forget take package bag'
            ]);

        $this->assertDatabaseHas('shopping_lists', [
            'id' => $list->id,
            'user_id' => $user->id,
            'name' => 'Shopping list for Maxi shop',
            'notes' => 'Don\'t forget take package bag'
        ]);

        $response->assertRedirect(route('shopping-lists.show', $list->id));
    }

    #[TestDox('Remove list')]
    public function test_remove_list(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $response = $this->actingAs($user)->get('/shopping-lists');
        $response->assertStatus(200);
        $response->assertSee('Shopping list for Lidl shop');

        $response = $this->actingAs($user)->get(route('shopping-lists.delete', $list->id));
        $this->assertMatchesRegularExpression(
            '/<button class="btn" type="submit"\s*>Удалить<\/button>/',
            $response->getContent()
        );

        $response = $this->actingAs($user)->delete(route('shopping-lists.destroy', $list->id));
        $response->assertRedirect(route('shopping-lists.index'));

        $this->assertDatabaseMissing('shopping_lists', [
            'id' => $list->id,
        ]);

        $this->app['session']->forget('success');

        $response = $this->actingAs($user)->get('/shopping-lists');

        $response->assertViewHas('lists', function ($lists) use ($list) {
            return ! $lists->contains('id', $list->id);
        });

        $response->assertStatus(200);
        $response->assertDontSee('Shopping list for Lidl shop');
    }

    #[TestDox('User cannot delete a list that contains items')]
    public function test_user_cannot_delete_a_list_that_contains_items(): void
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

        $response = $this->actingAs($user)->get(route('shopping-lists.delete', $list->id));
        $response->assertStatus(200);
        $response->assertSee('Milk');
        $response->assertSee('В этом списке находятся товары.');
        $response->assertSee('<button class="btn" type="submit" disabled>Удалить</button>', false);

        $response = $this->actingAs($user)->delete(route('shopping-lists.destroy', $list->id));
        $response->assertRedirect(route('shopping-lists.delete', $list->id));
        $response->assertSessionHas('warning');

        $this->assertDatabaseHas('shopping_lists', [
            'user_id' => $user->id,
            'id' => $list->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'shopping_list_id' => $list->id,
            'name' => 'Milk',
            'note' => 'See expiration date'
        ]);
    }

    #[TestDox('Attacker don\'t see alien shopping list')]
    public function test_attacker_dont_see_alien_shopping_list(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $userAttacker = User::factory()->create();
        $response = $this->actingAs($userAttacker)->get(route('shopping-lists.show', $list->id));
        $response->assertStatus(403);
        $response->assertDontSee('Shopping list for Lidl shop');
    }


    #[TestDox('Attacker don\'t see edit page of alien shopping list')]
    public function test_attacker_dont_see_edit_page_of_alien_shopping_list(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $userAttacker = User::factory()->create();
        $response = $this->actingAs($userAttacker)->get(route('shopping-lists.edit', $list->id));
        $response->assertStatus(403);
        $response->assertDontSee('Shopping list for Lidl shop');
    }

    #[TestDox('Attacker don\'t see confirm delete page of alien shopping list')]
    public function test_attacker_dont_see_confirm_delete_page_of_alien_shopping_list(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
        ]);

        $userAttacker = User::factory()->create();
        $response = $this->actingAs($userAttacker)->get(route('shopping-lists.delete', $list->id));
        $response->assertStatus(403);
        $response->assertDontSee('Shopping list for Lidl shop');
    }

    #[TestDox('Attacker don\'t edit alien shopping list')]
    public function test_attacker_dont_edit_alien_shopping_list(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
            'notes' => 'Don\'t forget take discount card'
        ]);

        $body = [
            'name' => 'Hacked!',
            'notes' => 'Hacked',
        ];

        $userAttacker = User::factory()->create();
        $response = $this->actingAs($userAttacker)
            ->put(route('shopping-lists.update', $list->id), $body);

        $response->assertStatus(403);

        $this->actingAs($userAttacker)->get(route('shopping-lists.index'))->assertDontSee('Hacked!');
        $this->actingAs($userAttacker)->get(route('shopping-lists.index'))->assertDontSee('Shopping list for Lidl shop');

        $this->assertDatabaseHas('shopping_lists', [
            'id' => $list->id,
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
            'notes' => 'Don\'t forget take discount card'
        ]);
        $this->actingAs($user)->get(route('shopping-lists.index'))->assertSee('Shopping list for Lidl shop');
    }


    #[TestDox('Attacker don\'t delete alien shopping list')]
    public function test_attacker_dont_delete_alien_shopping_list(): void
    {
        $user = User::factory()->create();
        $list = ShoppingList::factory()->create([
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
            'notes' => 'Don\'t forget take discount card'
        ]);

        $userAttacker = User::factory()->create();
        $response = $this->actingAs($userAttacker)
            ->delete(route('shopping-lists.destroy', $list->id));

        $response->assertStatus(403);

        $this->assertDatabaseHas('shopping_lists', [
            'id' => $list->id,
            'user_id' => $user->id,
            'name' => 'Shopping list for Lidl shop',
            'notes' => 'Don\'t forget take discount card'
        ]);
        $this->actingAs($user)->get(route('shopping-lists.index'))->assertSee('Shopping list for Lidl shop');
    }

    #[TestDox('Attacker don\'t assign alien shop while create shopping list')]
    public function test_attacker_dont_assign_alien_shop_while_create_shopping_list(): void
    {
        $user = User::factory()->create();
        $userShop = Shop::factory()->create([
            'user_id' => $user->id,
            'name' => 'Lidl',
        ]);

        $userAttacker = User::factory()->create();

        $response = $this->actingAs($userAttacker)->post(route('shopping-lists.store'),
            [
                'name' => 'Shopping list of attacker',
                'shop_id' => $userShop->id,
            ]);
        $response->assertSessionHasErrors('shop_id');
        $this->assertDatabaseCount('shopping_lists', 0);
    }

    #[TestDox('Attacker don\'t assign alien shop while edit shopping list')]
    public function test_attacker_dont_assign_alien_shop_while_edit_shopping_list(): void
    {
        $user = User::factory()->create();
        $userShop = Shop::factory()->create([
            'user_id' => $user->id,
            'name' => 'Lidl',
        ]);

        $userAttacker = User::factory()->create();

        $listOfAttacker = ShoppingList::factory()->create([
            'user_id' => $userAttacker->id,
            'name' => 'Shopping list of attacker',
            'notes' => null,
        ]);

        $this->assertDatabaseHas('shopping_lists', [
            'id' => $listOfAttacker->id,
            'user_id' => $userAttacker->id,
            'name' => 'Shopping list of attacker',
            'notes' => null,
        ]);

        $response = $this->actingAs($userAttacker)->put(route('shopping-lists.update', $listOfAttacker->id),
            [
                'name' => 'Shopping list of attacker [changed]',
                'shop_id' => $userShop->id,
                'notes' => 'this list have alien shop!'
            ]);

        $response->assertSessionHasErrors('shop_id');

        $this->assertDatabaseHas('shopping_lists', [
            'id' => $listOfAttacker->id,
            'user_id' => $userAttacker->id,
            'name' => 'Shopping list of attacker',
            'shop_id' => null,
            'notes' => null,
        ]);
    }
}
