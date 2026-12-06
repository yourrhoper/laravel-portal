<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostVideoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_a_video_to_the_post_editor(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $disk = Storage::fake();
        $video = UploadedFile::fake()->create('hearing.mp4', 100, 'video/mp4');

        $response = $this->actingAs($admin)->postJson(route('posts.upload-video'), ['video' => $video]);

        $path = 'posts/content/'.$video->hashName();
        $response->assertOk()->assertJsonPath('url', asset('uploads/'.$path));
        $disk->assertExists($path);
    }

    public function test_the_post_editor_rejects_an_image_as_a_video(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $image = UploadedFile::fake()->create('cover.jpg', 10, 'image/jpeg');

        $response = $this->actingAs($admin)->postJson(route('posts.upload-video'), ['video' => $image]);

        $response->assertUnprocessable()->assertJsonValidationErrors('video');
    }
}
