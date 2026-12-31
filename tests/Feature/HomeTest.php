<?php

namespace Tests\Feature;

use App\Models\AnimeTitle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_popular_titles_link_to_detail_page(): void
    {
        // ポスターが無い作品（灰色の枠）もリンクになることを確かめる
        $withPoster = AnimeTitle::factory()->create();
        $withoutPoster = AnimeTitle::factory()->create(['poster_image_url' => null]);

        // 未ログインを先に確かめる（actingAs は後のリクエストにも残るため）
        $response = $this->get(route('home'));
        $response->assertOk();
        $response->assertSee('href="'.route('anime.show', $withPoster).'"', false);
        $response->assertSee('href="'.route('anime.show', $withoutPoster).'"', false);

        // ログイン中でも同じリンクが出る
        $response = $this->actingAs(User::factory()->create())->get(route('home'));
        $response->assertOk();
        $response->assertSee('href="'.route('anime.show', $withPoster).'"', false);
        $response->assertSee('href="'.route('anime.show', $withoutPoster).'"', false);
    }
}
