<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserSubscriptionRequest;
use App\Http\Requests\UpdateUserSubscriptionRequest;
use App\Models\StreamingService;
use App\Models\UserSubscription;
use App\Support\SubscriptionPlans;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserSubscriptionController extends Controller
{
    public function create(Request $request): View
    {
        // 自分が契約していないサービスだけを名前順に取る
        $services = StreamingService::whereDoesntHave('subscriptions', function ($query) use ($request) {
            // 他人の契約で除外されないよう、自分の契約だけを見る
            $query->where('user_id', $request->user()->id);
        })->orderBy('name')->get();

        // ?service が未登録の ID なら手順2、それ以外は null で手順1
        $serviceId = $request->query('service');
        $selectedService = $services->first(fn (StreamingService $service) => (string) $service->id === $serviceId);

        return view('mypage.subscription-form', [
            'services' => $services,
            'selectedService' => $selectedService,
            // 手順2のときだけ、そのサービスのプランを渡す
            'plans' => $selectedService === null ? [] : SubscriptionPlans::plansFor($selectedService),
        ]);
    }

    public function store(StoreUserSubscriptionRequest $request): RedirectResponse
    {
        // ログイン中のユーザーの契約として保存する（user_id は自動で入る）
        $request->user()->subscriptions()->create($request->validated());

        return redirect()->route('mypage.settings');
    }

    public function edit(UserSubscription $userSubscription): View
    {
        // 自分の契約かどうかはルートの can で確認済み。サービス名は表示だけ
        $service = $userSubscription->streamingService;
        // 今の料金と同じ金額のプランを選ぶ。無ければ「その他」
        $selectedPlan = SubscriptionPlans::planFor($service, $userSubscription->price);

        return view('mypage.subscription-form', [
            'userSubscription' => $userSubscription,
            'plans' => SubscriptionPlans::plansFor($service),
            'selectedPlan' => $selectedPlan,
            // 「その他」のときだけ、今の料金を金額欄に入れる
            'customPrice' => $selectedPlan === 'other' ? $userSubscription->price : null,
        ]);
    }

    public function update(UpdateUserSubscriptionRequest $request, UserSubscription $userSubscription): RedirectResponse
    {
        // 月額料金だけを更新する。サービスは変えられない
        $userSubscription->update($request->validated());

        return redirect()->route('mypage.settings');
    }

    public function destroy(UserSubscription $userSubscription): RedirectResponse
    {
        // 契約を1件削除する。自分の契約かどうかはルートの can で確認済み
        $userSubscription->delete();

        return redirect()->route('mypage.settings');
    }
}
