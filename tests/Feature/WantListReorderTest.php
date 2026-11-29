<?php

namespace Tests\Feature;

use App\Enums\ListStatus;
use App\Models\AnimeTitle;
use App\Models\StreamingService;
use App\Models\User;
use App\Models\UserAnimeList;
use App\Models\UserSubscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WantListReorderTest extends TestCase
{
    use RefreshDatabase;

    public function test_reorders_only_own_want_rows(): void
    {
        [$user, $other] = User::factory()->count(2)->create();
        [$x1, $x2, $x3, $w, $y] = AnimeTitle::factory()->count(5)->create();

        // A の want の作品を配信していないサービス S を契約する
        $s = StreamingService::factory()->create();
        UserSubscription::factory()->for($user)->for($s)->create();

        // A: want を3件（優先度1〜3）と watched を1件
        $a1 = UserAnimeList::factory()->for($user)->for($x1)->create(['priority' => 1]);
        $a2 = UserAnimeList::factory()->for($user)->for($x2)->create(['priority' => 2]);
        $a3 = UserAnimeList::factory()->for($user)->for($x3)->create(['priority' => 3]);
        $watched = UserAnimeList::factory()->for($user)->for($w)->watched()->create();

        // B: want を2件。X1 は A と同じ作品
        $bY = UserAnimeList::factory()->for($other)->for($y)->create(['priority' => 1]);
        $bX1 = UserAnimeList::factory()->for($other)->for($x1)->create(['priority' => 5]);

        $expected = [$x1->id, $x2->id, $x3->id];

        // 並び替え画面は優先度順に出る
        $response = $this->actingAs($user)->get(route('mypage.want.sort'));
        $response->assertOk();
        $this->assertSame($expected, $response->viewData('lists')->pluck('anime_title_id')->all());

        // 見たいリストでは S の絞り込みが効いて0件（準備が正しいことの確認）
        $response = $this->actingAs($user)->get(route('mypage.want', ['services' => [$s->id]]));
        $this->assertCount(0, $response->viewData('lists'));

        // 並び替え画面は絞り込みを見ず、3件すべて出る
        $response = $this->actingAs($user)->get(route('mypage.want.sort', ['services' => [$s->id]]));
        $response->assertOk();
        $this->assertSame($expected, $response->viewData('lists')->pluck('anime_title_id')->all());

        // watched の W と他人の Y を混ぜて送る。X2 は送らないので末尾になる
        $response = $this->actingAs($user)
            ->put(route('mypage.want.order'), ['order' => [$x3->id, $w->id, $y->id, $x1->id]]);
        $response->assertRedirect(route('mypage.want'));
        $this->assertSame(1, $a3->fresh()->priority);
        $this->assertSame(2, $a1->fresh()->priority);
        $this->assertSame(3, $a2->fresh()->priority);

        // watched の行と他人の行は変わらない
        $this->assertSame(ListStatus::Watched, $watched->fresh()->status);
        $this->assertNull($watched->fresh()->priority);
        $this->assertSame(1, $bY->fresh()->priority);
        $this->assertSame(5, $bX1->fresh()->priority);

        // 配列でない値は、何も変えずに見たいリストへ戻す
        $response = $this->actingAs($user)->put(route('mypage.want.order'), ['order' => 'x']);
        $response->assertRedirect(route('mypage.want'));
        $this->assertSame(1, $a3->fresh()->priority);
        $this->assertSame(2, $a1->fresh()->priority);
        $this->assertSame(3, $a2->fresh()->priority);
    }
}
