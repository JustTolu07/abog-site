<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite(); // no built assets needed in tests
    }

    private function admin(): User
    {
        $user = new User();
        $user->forceFill(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password12345', 'is_admin' => true])->save();

        return $user;
    }

    private function category(array $overrides = []): Category
    {
        return Category::create($overrides + ['name' => 'Living Room', 'slug' => 'living-room', 'active' => true, 'display_order' => 1]);
    }

    private function product(Category $category, array $overrides = []): Product
    {
        return Product::create($overrides + [
            'name' => 'Oak Chair', 'slug' => 'oak-chair', 'category_id' => $category->id,
            'description' => 'A sturdy chair.', 'published' => true, 'display_order' => 1,
        ]);
    }

    public function test_guests_are_sent_to_the_admin_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_users_cannot_enter_the_admin_area(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_non_admin_credentials_get_the_same_error_as_a_wrong_password(): void
    {
        User::factory()->create(['email' => 'user@example.com', 'password' => 'password12345']);

        $this->post('/admin/login', ['email' => 'user@example.com', 'password' => 'password12345'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_sign_in_and_see_the_dashboard(): void
    {
        $this->admin();

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'password12345'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/dashboard')->assertOk()->assertSee('Dashboard');
    }

    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'nobody@example.com', 'password' => 'wrong-password']);
        }

        $this->post('/admin/login', ['email' => 'nobody@example.com', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many', session('errors')->first('email'));
    }

    public function test_quote_request_is_validated_and_saved(): void
    {
        $this->postJson('/quote', ['name' => 'Ada'])->assertStatus(422);

        $this->postJson('/quote', ['name' => 'Ada', 'phone' => '0803 123 4567', 'product_name' => 'Oak Chair', 'message' => 'Need 6'])
            ->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('quote_requests', ['name' => 'Ada', 'product_name' => 'Oak Chair', 'status' => 'NEW']);
    }

    public function test_honeypot_submissions_are_dropped(): void
    {
        $this->postJson('/quote', ['name' => 'Bot', 'email' => 'bot@example.com', 'website' => 'http://spam.test'])->assertOk();

        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_unpublished_products_are_not_public(): void
    {
        $category = $this->category();
        $this->product($category, ['published' => false]);

        $this->get('/collections/living-room/oak-chair')->assertNotFound();

        Product::where('slug', 'oak-chair')->update(['published' => true]);
        $this->get('/collections/living-room/oak-chair')->assertOk()->assertSee('Oak Chair');
    }

    public function test_product_must_belong_to_the_category_in_the_url(): void
    {
        $this->product($this->category());
        $this->category(['name' => 'Office', 'slug' => 'office']);

        $this->get('/collections/office/oak-chair')->assertNotFound();
    }

    public function test_collections_page_is_driven_by_the_database(): void
    {
        $this->product($this->category());

        $this->get('/collections')->assertOk()->assertSee('Oak Chair')->assertSee('Living Room');
    }

    public function test_admin_can_manage_categories_and_products(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/categories', ['name' => 'Dining', 'display_order' => 2, 'active' => 1])
            ->assertRedirect(route('admin.categories.index'));
        $category = Category::where('slug', 'dining')->firstOrFail();

        $this->post('/admin/products', [
            'name' => 'Dining Table', 'category_id' => $category->id, 'description' => 'Solid wood.', 'published' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', ['slug' => 'dining-table', 'published' => true]);

        // Same name again gets its own unique address instead of crashing
        $this->post('/admin/products', ['name' => 'Dining Table', 'category_id' => $category->id, 'description' => 'Another.']);
        $this->assertDatabaseHas('products', ['slug' => 'dining-table-2', 'published' => false]);
    }

    public function test_a_category_with_products_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin());
        $category = $this->category();
        $this->product($category);

        $this->delete("/admin/categories/{$category->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_update_quote_status(): void
    {
        $this->actingAs($this->admin());
        $quote = QuoteRequest::create(['name' => 'Ada', 'phone' => '08031234567', 'status' => 'NEW']);

        $this->put("/admin/quotes/{$quote->id}", ['status' => 'CONTACTED'])->assertSessionHasNoErrors();
        $this->assertSame('CONTACTED', $quote->fresh()->status);

        $this->put("/admin/quotes/{$quote->id}", ['status' => 'HACKED'])->assertSessionHasErrors('status');
    }

    public function test_sitemap_and_robots(): void
    {
        $this->product($this->category());

        $this->get('/sitemap.xml')->assertOk()->assertSee('/collections/living-room/oak-chair', false);
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin');
    }
}
