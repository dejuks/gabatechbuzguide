<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        $this->seed();
    }

    private function staff(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        return $user;
    }

    private function applyForShop(User $seller): Shop
    {
        Sanctum::actingAs($seller);
        $this->postJson('/api/v1/shop', ['name' => 'Abba Gada Designs', 'phone' => '0911000000', 'account_number' => '1000123'])
            ->assertCreated()
            ->assertJsonPath('shop.status', 'pending')
            ->assertJsonMissingPath('shop.account_number');

        return $seller->shop()->firstOrFail();
    }

    private function payload(): array
    {
        return [
            'category_id' => Category::where('slug', 'templates')->value('id'),
            'title' => ['en' => 'Invoice Pack', 'om' => 'Kuusaa Nagahee'],
            'description' => ['en' => 'Editable invoices'],
            'price' => 250,
            'file' => UploadedFile::fake()->create('pack.zip', 20, 'application/zip'),
        ];
    }

    public function test_register_and_login(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Lensa', 'email' => 'lensa@example.test',
            'password' => 'secret-pass-1', 'password_confirmation' => 'secret-pass-1',
            'role' => 'admin',
        ])->assertCreated()->assertJsonPath('user.role', 'customer')->assertJsonStructure(['token']);

        $this->postJson('/api/v1/auth/login', ['email' => 'lensa@example.test', 'password' => 'secret-pass-1'])->assertOk();
        $this->postJson('/api/v1/auth/login', ['email' => 'lensa@example.test', 'password' => 'wrong'])->assertStatus(422);
    }

    public function test_full_approval_flow(): void
    {
        $seller = User::factory()->create();
        $shop = $this->applyForShop($seller);

        // Not allowed to add products before the shop is approved.
        $this->postJson('/api/v1/seller/products', $this->payload())->assertForbidden();

        $admin = $this->staff();
        $shop->approve($admin);
        Sanctum::actingAs($seller->fresh());

        $id = $this->postJson('/api/v1/seller/products', $this->payload())->assertCreated()->json('data.id');
        $this->getJson('/api/v1/products')->assertOk()->assertJsonCount(0, 'data');

        $this->postJson("/api/v1/seller/products/{$id}/submit")->assertOk()->assertJsonPath('data.status', 'pending');
        $this->postJson("/api/v1/seller/products/{$id}", ['price' => 1])->assertStatus(409);

        $product = Product::findOrFail($id);
        $product->approve($admin);

        $this->getJson('/api/v1/products?lang=om')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Kuusaa Nagahee')
            ->assertJsonPath('data.0.description', 'Editable invoices') // falls back to English
            ->assertJsonMissingPath('data.0.file_path')
            ->assertHeader('Content-Language', 'om');

        $this->getJson('/api/v1/products?q=INVOICE')->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/products?q=nagahee&lang=om')->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/products?q=zzz')->assertJsonCount(0, 'data');
        $this->getJson("/api/v1/seller/products/{$id}")->assertOk()->assertJsonPath('data.status', 'approved');

        // Suspending the shop hides its products.
        $shop->suspend($admin, 'Complaint');
        $this->getJson('/api/v1/products')->assertJsonCount(0, 'data');
        $this->getJson("/api/v1/products/{$product->slug}")->assertNotFound();
        $shop->approve($admin);

        // Editing a live product sends it back for review.
        Sanctum::actingAs($seller->fresh());
        $this->postJson("/api/v1/seller/products/{$id}", ['price' => 300])->assertOk()->assertJsonPath('data.status', 'draft');
        $this->getJson('/api/v1/products')->assertJsonCount(0, 'data');
    }

    public function test_sellers_cannot_touch_each_others_products(): void
    {
        $admin = $this->staff();
        $first = User::factory()->create();
        $this->applyForShop($first)->approve($admin);
        Sanctum::actingAs($first->fresh());
        $id = $this->postJson('/api/v1/seller/products', $this->payload())->json('data.id');

        $second = User::factory()->create();
        $this->applyForShop($second)->approve($admin);
        Sanctum::actingAs($second->fresh());
        $this->postJson("/api/v1/seller/products/{$id}", ['price' => 1])->assertNotFound();
        $this->postJson("/api/v1/seller/products/{$id}/submit")->assertNotFound();
    }

    public function test_changing_payout_details_needs_review_again(): void
    {
        $seller = User::factory()->create();
        $shop = $this->applyForShop($seller);
        $shop->approve($this->staff());
        Sanctum::actingAs($seller->fresh());

        $this->patchJson('/api/v1/shop', ['phone' => '0922000000'])->assertJsonPath('shop.status', 'approved');
        $this->patchJson('/api/v1/shop', ['account_number' => '1000123'])->assertJsonPath('shop.status', 'approved');
        $this->patchJson('/api/v1/shop', ['account_number' => '2000456'])->assertJsonPath('shop.status', 'pending');
    }

    public function test_disabled_user_is_blocked(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_active' => false])->save();
        Sanctum::actingAs($user);
        $this->getJson('/api/v1/auth/me')->assertForbidden();
    }
}
