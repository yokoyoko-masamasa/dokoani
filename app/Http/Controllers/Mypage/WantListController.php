<?php

namespace App\Http\Controllers\Mypage;

use App\Enums\ListStatus;
use App\Http\Controllers\Controller;
use App\Models\StreamingService;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WantListController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // 契約中のサービスを名前順に取る（絞り込みボタンの並び）
        $services = StreamingService::whereIn('id', $user->subscriptions()->select('streaming_service_id'))
            ->orderBy('name')
            ->get();

        // URL の services[] のうち契約中の ID だけ選ぶ。他の値は無視する
        $input = $request->query('services', []);
        $selectedIds = is_array($input)
            ? $services->pluck('id')->filter(fn ($id) => in_array((string) $id, $input, true))->values()->all()
            : [];

        // 自分の want だけを優先度の昇順で取る。ロゴまで1回で読む（N+1対策）
        $lists = $this->orderedWants($user)
            // 選んだサービスのどれか1つで見放題の作品だけに絞る
            ->when($selectedIds, fn ($query) => $query->whereHas('animeTitle.availabilities', fn ($q) => $q
                ->where('availability_status', 'flatrate')
                ->whereIn('streaming_service_id', $selectedIds)))
            ->with(['animeTitle.availabilities.streamingService'])
            ->get();

        // 順位は want 全体での位置。絞り込み中だけ全件の id を取る
        $rankIds = $selectedIds ? $this->orderedWants($user)->pluck('id') : $lists->pluck('id');
        // 行の id から順位（1から）を引ける表にする
        $ranks = $rankIds->flip()->map(fn ($index) => $index + 1);

        return view('mypage.want', [
            'lists' => $lists,
            'services' => $services,
            'selectedIds' => $selectedIds,
            'ranks' => $ranks,
        ]);
    }

    public function sort(Request $request): View
    {
        // 絞り込みは見ず、自分の want を全件読む。ロゴは読まない
        $lists = $this->orderedWants($request->user())->with('animeTitle')->get();

        return view('mypage.want-sort', ['lists' => $lists]);
    }

    public function reorder(Request $request): RedirectResponse
    {
        $order = $request->input('order');

        // 配列でない・空なら、何も変えずに見たいリストへ戻す
        if (! is_array($order) || $order === []) {
            return redirect()->route('mypage.want');
        }

        // 読み取りと振り直しを1つのトランザクションで行う
        DB::transaction(function () use ($request, $order) {
            // 自分の want だけを並び順で読み、終わるまで行をロックする
            $wants = $this->orderedWants($request->user())->lockForUpdate()->get();
            $byTitle = $wants->keyBy('anime_title_id');

            // 送られた順に、自分の want にある作品だけ使う（重複は最初の1つ）
            $sentIds = collect($order)
                ->filter(fn ($id) => is_int($id) || is_string($id))
                ->map(fn ($id) => (string) $id)
                ->unique()
                ->filter(fn ($id) => $byTitle->has($id))
                ->values();

            // 送られなかった want は、元の並び順のまま末尾に付ける
            $rows = $sentIds->map(fn ($id) => $byTitle[$id])
                ->concat($wants->reject(fn ($list) => $sentIds->contains((string) $list->anime_title_id)));

            // 1から振り直す。値が同じ行は save() が SQL を出さない
            $rows->values()->each(function ($list, $index) {
                $list->priority = $index + 1;
                $list->save();
            });
        });

        return redirect()->route('mypage.want');
    }

    // 自分の want を並び順（優先度の昇順、同じなら id の昇順）で取る
    private function orderedWants(User $user): HasMany
    {
        return $user->userAnimeLists()
            ->where('status', ListStatus::Want)
            ->orderBy('priority')
            ->orderBy('id');
    }
}
