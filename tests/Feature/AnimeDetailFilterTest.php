<?php

namespace Tests\Feature;

use App\Models\AnimeAvailability;
use App\Models\AnimeTitle;
use App\Models\StreamingService;
use App\Models\User;
use App\Models\UserSubscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnimeDetailFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_filters_logos_by_category_and_hides_outside_for_guests(): void
    {
        $user = User::factory()->create();
        $anime = AnimeTitle::factory()->create();
        $notice = '※1話のみ・数話のみ無料の作品も含みます';

        // 結果を名前で見比べるため、サービスに名前を付けて作る
        $names = ['FOD', 'U-NEXT', 'Hulu', 'Prime Video'];
        $services = collect($names)->mapWithKeys(fn ($name) => [
            $name => StreamingService::factory()->create(['name' => $name]),
        ]);

        // FOD と U-NEXT だけ契約し、Hulu と Prime Video は契約しない
        UserSubscription::factory()->for($user)->for($services['FOD'])->create();
        UserSubscription::factory()->for($user)->for($services['U-NEXT'])->create();

        // FOD は3形態、U-NEXT はレンタル、Hulu は見放題、Prime はレンタルと購入
        $rows = [
            ['FOD', 'flatrate'], ['FOD', 'free'], ['FOD', 'rent'],
            ['U-NEXT', 'rent'],
            ['Hulu', 'flatrate'],
            ['Prime Video', 'rent'], ['Prime Video', 'buy'],
        ];
        foreach ($rows as [$name, $status]) {
            AnimeAvailability::factory()->for($anime)->for($services[$name])->create([
                'availability_status' => $status,
            ]);
        }

        // 未ログインを先に確かめる（actingAs は後のリクエストにも残るため）
        // outside を指定しても「すべて」になり、契約外のボタンは出ない
        $response = $this->get(route('anime.show', [$anime, 'filter' => 'outside']));
        $response->assertOk();
        $this->assertEqualsCanonicalizing($names, $response->viewData('shownLogos')->pluck('service.name')->all());
        foreach ($names as $name) {
            $response->assertSee('alt="'.$name.'"', false);
        }
        $response->assertDontSee('契約外');
        $response->assertDontSee('filter=outside');
        $response->assertDontSee($notice, false);

        // 未ログインでも、無料を選ぶと注意書きが出る
        $response = $this->get(route('anime.show', [$anime, 'filter' => 'free']));
        $response->assertOk();
        $response->assertSee($notice, false);

        // [filter の値, 出るロゴ]。null は「すべて」、不正な値も「すべて」
        $cases = [
            [null, $names],
            ['subscription', ['FOD', 'Hulu']],
            ['free', ['FOD']],
            ['rental', ['FOD', 'U-NEXT', 'Prime Video']],
            ['outside', ['Hulu', 'Prime Video']],
            ['xyz', $names],
            [['subscription'], $names],
        ];
        foreach ($cases as [$filter, $expected]) {
            $label = json_encode($filter);
            // null のときだけ filter を付けない URL にする
            $url = $filter === null
                ? route('anime.show', $anime)
                : route('anime.show', [$anime, 'filter' => $filter]);

            $response = $this->actingAs($user)->get($url);
            $response->assertOk();
            $this->assertEqualsCanonicalizing($expected, $response->viewData('shownLogos')->pluck('service.name')->all(), $label);

            // 画面の HTML でも、出るロゴだけが出ていることを確かめる
            foreach ($names as $name) {
                if (in_array($name, $expected, true)) {
                    $response->assertSee('alt="'.$name.'"', false);
                } else {
                    $response->assertDontSee('alt="'.$name.'"', false);
                }
            }

            // 注意書きは無料を選んだときだけ出る
            if ($filter === 'free') {
                $response->assertSee($notice, false);
            } else {
                $response->assertDontSee($notice, false);
            }
        }
    }
}
