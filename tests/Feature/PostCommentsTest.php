<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostCommentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_authentication_actions_and_can_read_comments_on_news(): void
    {
        $post = $this->createPost('novosti');
        $user = User::factory()->create(['name' => 'Имя автора']);
        $comment = $post->comments()->make(['body' => '<b>Текст комментария</b>']);
        $comment->user()->associate($user);
        $comment->save();

        $this->get(route('posts.single', $post->slug))
            ->assertOk()
            ->assertSeeText('Чтобы оставить комментарий, войдите в аккаунт или зарегистрируйтесь.')
            ->assertSee('href="'.route('login.create').'"', false)
            ->assertSee('href="'.route('register.create').'"', false)
            ->assertSeeText('Имя автора')
            ->assertSee('<b>Текст комментария</b>')
            ->assertDontSee('<b>Текст комментария</b>', false)
            ->assertDontSee('name="body"', false);
    }

    public function test_guest_cannot_submit_a_comment_directly(): void
    {
        $post = $this->createPost('novosti');

        $this->post(route('posts.comments.store', $post->slug), ['body' => 'Комментарий гостя'])
            ->assertRedirect(route('login.create'));

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_signed_in_user_can_submit_a_comment_on_news(): void
    {
        $post = $this->createPost('novosti');
        $user = User::factory()->create();
        $article = route('posts.single', $post->slug);
        $action = route('posts.comments.store', $post->slug);

        $this->actingAs($user)->get($article)
            ->assertOk()
            ->assertSee('action="'.$action.'"', false)
            ->assertSee('name="body"', false)
            ->assertDontSeeText('Чтобы оставить комментарий, войдите в аккаунт или зарегистрируйтесь.');

        $this->post($action, ['body' => 'Комментарий к новости', 'user_id' => $user->id + 1])
            ->assertRedirect($article.'#comments');

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'body' => 'Комментарий к новости',
        ]);
    }

    public function test_comments_are_disabled_on_other_posts_even_for_signed_in_users(): void
    {
        $post = $this->createPost('dela');
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('posts.single', $post->slug))
            ->assertOk()
            ->assertDontSee('id="comments"', false);
        $this->post(route('posts.comments.store', $post->slug), ['body' => 'Комментарий к делу'])
            ->assertNotFound();

        $this->assertDatabaseCount('comments', 0);
    }

    private function createPost(string $categorySlug): Post
    {
        $category = Category::forceCreate([
            'title' => $categorySlug === 'novosti' ? 'Новости' : 'Дела',
            'slug' => $categorySlug,
        ]);

        return $category->posts()->create([
            'title' => 'Публикация',
            'description' => 'Краткое описание',
            'content' => '<p>Текст публикации</p>',
        ]);
    }
}
