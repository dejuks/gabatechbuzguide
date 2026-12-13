<?php

namespace Tests\Feature;

use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Shops\Pages\ListShops;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Article;
use App\Models\Shop;
use App\Models\User;
use Database\Seeders\DemoUsersSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->seed(DemoUsersSeeder::class);
    }

    private function user(string $handle): User
    {
        return User::where('email', "{$handle}@gabacloud.test")->firstOrFail();
    }

    private function article(array $extra = []): Article
    {
        $article = new Article($extra + [
            'type' => 'news', 'slug' => 'first', 'title' => ['en' => 'First News'],
            'body' => ['en' => "## Hello\n\n<script>alert(1)</script>\n\n[bad](javascript:alert(1))"],
        ]);
        $article->author()->associate($this->user('writer'));
        $article->save();

        return $article;
    }

    public function test_only_published_articles_are_public_and_html_is_safe(): void
    {
        $article = $this->article();
        $this->getJson('/api/v1/articles')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/v1/articles/first')->assertNotFound();

        $article->publish();
        $this->getJson('/api/v1/articles?type=news&q=first')->assertJsonCount(1, 'data')->assertJsonMissingPath('data.0.html');
        $html = $this->getJson('/api/v1/articles/first')->assertOk()->json('data.html');
        $this->assertStringContainsString('<h2>Hello</h2>', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->getJson('/api/v1/articles?type=tutorial')->assertJsonCount(0, 'data');
    }

    public function test_footer_pages_start_as_drafts_and_stay_out_of_article_lists(): void
    {
        $this->getJson('/api/v1/pages/about')->assertNotFound();
        Article::where('slug', 'about')->firstOrFail()->publish();
        $this->getJson('/api/v1/pages/about')->assertOk()->assertJsonPath('data.title', 'About Us');
        $this->getJson('/api/v1/articles')->assertJsonCount(0, 'data');
        $this->getJson('/api/v1/articles/about')->assertNotFound();
    }

    public function test_every_admin_screen_opens_for_an_admin(): void
    {
        $this->actingAs($this->user('admin'));
        $article = $this->article();

        foreach ([ListArticles::class, ListShops::class, ListProducts::class, ListCategories::class, ListUsers::class, CreateArticle::class, CreateCategory::class] as $page) {
            Livewire::test($page)->assertOk();
        }
        Livewire::test(EditArticle::class, ['record' => $article->getKey()])->assertOk();
        $this->get('/admin')->assertRedirect();
        $this->get('/admin/articles')->assertOk();
    }

    public function test_writer_writes_and_editor_publishes(): void
    {
        $this->actingAs($this->user('writer'));
        $this->get('/admin/articles')->assertOk();
        $this->get('/admin/shops')->assertForbidden();
        $this->get('/admin/products')->assertForbidden();
        $this->get('/admin/categories')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->assertArrayNotHasKey('page', ArticleResource::typeOptions());

        Livewire::test(CreateArticle::class)
            ->fillForm(['type' => 'tutorial', 'title' => ['en' => 'Learn Laravel'], 'body' => ['en' => 'Step one.']])
            ->call('create')
            ->assertHasNoFormErrors();

        $article = Article::where('slug', 'learn-laravel')->firstOrFail();
        $this->assertSame($this->user('writer')->id, $article->author_id);

        Livewire::test(ListArticles::class)
            ->assertCanSeeTableRecords([$article])
            ->assertActionHidden(TestAction::make('publish')->table($article))
            ->callAction(TestAction::make('submit')->table($article));
        $this->assertSame('pending', $article->fresh()->status);
        $this->assertFalse(ArticleResource::canEdit($article->fresh()));

        $this->actingAs($this->user('editor'));
        Livewire::test(ListArticles::class)->callAction(TestAction::make('publish')->table($article));
        $this->assertSame('published', $article->fresh()->status);
    }

    public function test_editors_cannot_manage_users(): void
    {
        $this->actingAs($this->user('editor'));
        $this->get('/admin/users')->assertForbidden();
    }

    public function test_admin_approves_and_rejects_from_the_tables(): void
    {
        $this->actingAs($this->user('admin'));
        $shop = Shop::firstOrFail();
        $shop->forceFill(['status' => 'pending'])->save();

        Livewire::test(ListShops::class)->callAction(TestAction::make('approve')->table($shop));
        $this->assertSame('approved', $shop->fresh()->status);

        Livewire::test(ListShops::class)->callAction(TestAction::make('suspend')->table($shop), ['reason' => 'Complaint']);
        $this->assertSame('suspended', $shop->fresh()->status);
        $this->assertSame('Complaint', $shop->fresh()->rejection_reason);
    }

    public function test_customers_cannot_open_the_admin(): void
    {
        $this->actingAs($this->user('customer'));
        $this->get('/admin/articles')->assertForbidden();
    }
}
