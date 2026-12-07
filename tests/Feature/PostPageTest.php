<?php

namespace Tests\Feature;

use App\Enums\Reliability;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_shows_its_reliability_sources_and_colored_tag_links(): void
    {
        $post = $this->createPost(['reliability' => Reliability::Document]);
        $post->sources()->create([
            'type' => 'document',
            'title' => 'Судебное решение',
            'url' => 'https://example.com/decision',
            'quote' => 'Цитата из решения',
        ]);
        $courtTag = Tag::create(['title' => 'Суд', 'color' => '#f0d477']);
        $newsTag = Tag::create(['title' => 'Новости', 'color' => '#283544']);
        $post->tags()->attach([$courtTag->id, $newsTag->id]);

        $response = $this->get(route('posts.single', $post->slug));

        $response->assertOk()
            ->assertSeeTextInOrder([
                'Судебные дела',
                'Подтверждено документом',
                'Текст публикации',
                'Источники',
                'Подтверждено документом',
                'Судебное решение',
                'Открыть источник',
                'Цитата из решения',
                'Теги',
            ])
            ->assertSee('href="https://example.com/decision"', false)
            ->assertDontSeeText('https://example.com/decision')
            ->assertSeeInOrder([
                'href="'.route('tags.single', $courtTag->slug).'"',
                'background-color: #f0d477; color: #212529;',
            ], false)
            ->assertSeeInOrder([
                'href="'.route('tags.single', $newsTag->slug).'"',
                'background-color: #283544; color: #ffffff;',
            ], false);
    }

    public function test_post_without_metadata_does_not_show_empty_blocks(): void
    {
        $post = $this->createPost();

        $response = $this->get(route('posts.single', $post->slug));

        $response->assertOk()
            ->assertSeeText('Текст публикации')
            ->assertDontSeeText('Источники')
            ->assertDontSeeText('Теги')
            ->assertDontSee('class="badge post-badge"', false);
    }

    private function createPost(array $attributes = []): Post
    {
        $category = Category::create(['title' => 'Судебные дела']);

        return $category->posts()->create($attributes + [
            'title' => 'Публикация о деле',
            'description' => 'Краткое описание',
            'content' => '<p>Текст публикации</p>',
        ]);
    }
}
