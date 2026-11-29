<?php

namespace App\Http\Controllers;

use App\Models\AnimeTitle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnimeTitleController extends Controller
{
    // 色名(green/orange/gray) → 完成したTailwindクラス名の対応表
    // Blade側で組み立てず、ここで完成した文字列にしておく
    private const BORDER_CLASSES = [
        'green' => 'border-green-700',
        'orange' => 'border-orange-700',
        'gray' => 'border-gray-500',
    ];

    // 区分（URL の filter の値）→ ボタンの表示名。ボタンの並びもこの順
    private const FILTER_LABELS = [
        'subscription' => 'サブスクリプション',
        'free' => '無料',
        'rental' => 'レンタル',
        'outside' => '契約外',
    ];

    // 区分 → 当てはまる配信形態。契約外は契約の有無で決める
    private const FILTER_STATUSES = [
        'subscription' => ['flatrate'],
        'free' => ['free', 'ads'],
        'rental' => ['rent', 'buy'],
    ];

    public function show(Request $request, AnimeTitle $animeTitle): View
    {
        // 配信情報とサービス情報を先にまとめて取得する（N+1対策）
        $animeTitle->load(['availabilities.streamingService']);

        // ログイン中ユーザーが契約しているサービスIDの一覧（未ログインなら空配列）
        $subscribed = $request->user()?->subscriptions->pluck('streaming_service_id')->all() ?? [];

        // 配信情報をサービスIDごとにまとめ、1サービス1件のデータに変換する
        $logos = $animeTitle->availabilities
            ->groupBy('streaming_service_id')
            ->map(function ($rows) use ($subscribed) {
                // このグループの代表として、先頭行からサービス情報を取り出す
                $service = $rows->first()->streamingService;

                // このサービスが持つ配信形態一覧（例: [flatrate, rent]）
                $statuses = $rows->pluck('availability_status');

                // 契約中のサービスか（F22 の「契約外」の判定にも使う）
                $isSubscribed = in_array($service->id, $subscribed, true);

                // 契約していなければ問答無用でグレー
                // 契約していれば、flatrateがあれば緑、無ければrent/buyでオレンジ、それも無ければグレー
                $color = ! $isSubscribed
                    ? 'gray'
                    : ($statuses->contains('flatrate')
                        ? 'green'
                        : ($statuses->intersect(['rent', 'buy'])->isNotEmpty()
                            ? 'orange'
                            : 'gray'));

                return [
                    'service' => $service,
                    'border_class' => self::BORDER_CLASSES[$color],
                    'subscribed' => $isSubscribed,
                    'statuses' => $statuses->all(),
                ];
            })
            ->values(); // グループ化で付いたキー(サービスID)を消し、0,1,2...の連番に戻す

        // 未ログインでは「契約外」のボタンを出さない
        $filterLabels = $request->user()
            ? self::FILTER_LABELS
            : array_diff_key(self::FILTER_LABELS, ['outside' => true]);

        // 一覧に無い値・配列・未ログインの outside は「すべて」(null)
        $filter = $request->query('filter');
        if (! is_string($filter) || ! array_key_exists($filter, $filterLabels)) {
            $filter = null;
        }

        // 色を決めた後のロゴを区分で絞る。色は変えない
        $shownLogos = match ($filter) {
            null => $logos,
            'outside' => $logos->reject(fn ($logo) => $logo['subscribed'])->values(),
            // そのサービスの配信形態のどれか1つでも区分に当てはまれば残す
            default => $logos->filter(
                fn ($logo) => array_intersect($logo['statuses'], self::FILTER_STATUSES[$filter]) !== []
            )->values(),
        };

        // この作品に対する自分のリスト状態（want/watched）。行なし・未ログインはnull
        $listStatus = $request->user()
            ?->userAnimeLists()
            ->where('anime_title_id', $animeTitle->id)
            ->first()
            ?->status;

        return view('anime.show', [
            'animeTitle' => $animeTitle,
            'logos' => $logos,
            'shownLogos' => $shownLogos,
            'filter' => $filter,
            'filterLabels' => $filterLabels,
            'listStatus' => $listStatus,
        ]);
    }
}
