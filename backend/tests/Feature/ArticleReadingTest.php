<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ArticleReadingTest extends TestCase
{
    use RefreshDatabase;

    private function article(string $slug): Article
    {
        $article = new Article([
            'type' => 'tutorial', 'slug' => $slug, 'title' => ['en' => ucfirst($slug)], 'body' => ['en' => 'Some **text**.'],
        ]);
        $article->author()->associate(User::factory()->create());
        $article->save();
        $article->publish();

        return $article;
    }

    public function test_one_view_per_visitor_and_popular_order(): void
    {
        $first = $this->article('first');
        $this->article('second');
        $updated = $first->fresh()->updated_at;

        $this->travel(5)->minutes();
        $this->postJson('/api/v1/articles/first/view')->assertNoContent();
        $this->postJson('/api/v1/articles/first/view')->assertNoContent();

        $this->assertSame(1, (int) $first->fresh()->views);
        $this->assertEquals($updated, $first->fresh()->updated_at);
        $this->getJson('/api/v1/articles?sort=popular&limit=5')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.slug', 'first');
    }

    public function test_summary_is_asked_once_and_then_cached(): void
    {
        config(['services.gemini.key' => 'test-key']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [['text' => "- One\n- Two"]]]]],
        ])]);
        $this->article('first');

        $this->getJson('/api/v1/articles/first')->assertJsonPath('data.ai_summary', true);
        $this->postJson('/api/v1/articles/first/summary')->assertOk()->assertJsonPath('data.summary', "- One\n- Two");
        $this->postJson('/api/v1/articles/first/summary')->assertOk();

        Http::assertSentCount(1);
    }

    public function test_summary_without_a_key_or_when_gemini_fails(): void
    {
        $this->article('first');
        config(['services.gemini.key' => null]);
        $this->postJson('/api/v1/articles/first/summary')->assertStatus(503);

        config(['services.gemini.key' => 'test-key']);
        Http::fake(['*' => Http::response(['error' => 'quota'], 429)]);
        $this->postJson('/api/v1/articles/first/summary')->assertStatus(502);
        $this->postJson('/api/v1/articles/missing/summary')->assertNotFound();
    }
}
