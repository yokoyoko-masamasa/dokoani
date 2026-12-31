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

    public function test_home_shows_top_12_popular_titles_in_order(): void
    {
        // 人気度の低い順に13件登録する（登録順のままでは通らない）
        foreach (range(13, 1) as $rank) {
            AnimeTitle::factory()->create([
                'title' => sprintf('作品%02d', $rank),
                'popularity' => 100 - $rank,
            ]);
        }

        // 期待する並び。作品01（人気度が最高）から作品12まで
        $expected = array_map(fn (int $rank) => sprintf('作品%02d', $rank), range(1, 12));

        $response = $this->get(route('home'));
        $response->assertOk();
        $this->assertSame($expected, $response->viewData('popularTitles')->pluck('title')->all());

        // 画面にも同じ順で出て、13件目は出ない
        $response->assertSeeInOrder($expected);
        $response->assertDontSee('作品13');
    }
}
