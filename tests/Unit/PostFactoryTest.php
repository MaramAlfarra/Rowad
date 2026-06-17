<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PostFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_factory_creates_post()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
        ]);
    }
}
