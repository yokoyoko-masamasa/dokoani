<x-app-layout>
    {{-- 変更画面（$userSubscription あり）か追加画面かで画面名を分ける --}}
    <x-slot:title>{{ isset($userSubscription) ? '料金を変更' : 'サブスクを追加' }}</x-slot:title>

    <section class="px-4 md:px-6 py-8">
        {{-- 設定画面へ戻るリンク --}}
        <a href="{{ route('mypage.settings') }}" class="inline-flex items-center min-h-6 text-sm text-gray-800">← 設定に戻る</a>

        <h1 class="mt-4 mb-2 text-2xl font-bold text-gray-800">{{ isset($userSubscription) ? '料金を変更' : 'サブスクを追加' }}</h1>

        {{-- 選択肢が無ければ、フォームの代わりに案内を出す --}}
        @if (! isset($userSubscription) && $services->isEmpty())
            <p class="text-center text-gray-800">追加できるサービスがありません</p>
        {{-- 追加でサービスが未選択なら、手順1の一覧を出す --}}
        @elseif (! isset($userSubscription) && $selectedService === null)
            <p class="text-base text-gray-800">追加するサービスを選んでください。</p>
            {{-- 登録済みになって戻ったときなどのエラーを出す --}}
            <x-input-error :messages="$errors->get('streaming_service_id')" class="mt-2" />

            <ul class="mt-6 space-y-2">
                @foreach ($services as $service)
                    <li>
                        {{-- サービスの ID を付けて、手順2へ進むリンク --}}
                        <a href="{{ route('subscriptions.create', ['service' => $service->id]) }}" class="flex items-center w-full min-h-11 px-3 py-2 rounded-md text-sm bg-white text-gray-800 border border-gray-300">{{ $service->name }}</a>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="mt-4 border border-gray-300 rounded-md px-3 py-3">
                {{-- ラベルの部品を読み込む --}}
                <x-input-label value="サービス" />
                {{-- 変更なら契約の、追加なら選んだサービス名を出す --}}
                <p class="mt-1 text-lg font-bold text-gray-800">{{ isset($userSubscription) ? $userSubscription->streamingService->name : $selectedService->name }}</p>
                {{-- 追加の手順2だけ、手順1へ戻るリンクを出す --}}
                @unless (isset($userSubscription))
                    <a href="{{ route('subscriptions.create') }}" class="inline-flex items-center min-h-6 mt-1 text-sm text-primary-dark underline">サービスを選び直す</a>
                @endunless
            </div>

            {{-- 変更なら注意の文、追加なら案内を出す --}}
            @isset($userSubscription)
                <p class="mt-4 text-base text-gray-800">月額料金だけ変更できます。サービスを変えるときは、削除して追加し直してください。</p>
            @else
                <p class="mt-4 text-base text-gray-800">料金プランを選んでください。</p>
            @endisset
            <p class="mt-2 text-base text-gray-800">「その他」を選んだときだけ、金額欄の月額料金が使われます。金額は1円以上の整数で入力してください（0円・小数点は入力できません）。</p>
            <p class="mt-2 text-base text-gray-800">年額プラン・アプリ内決済・セットプランの方は、月あたりの金額を「その他」に入力してください。</p>
            {{-- 料金を調べた日を、日本語の日付の形にして出す --}}
            <p class="mt-2 text-base text-gray-800">料金は調べた日（{{ \Illuminate\Support\Carbon::parse(config('subscription_plans.checked_at'))->format('Y年n月j日') }}）時点の目安で、実際の請求額と異なる場合があります。</p>

            {{-- 追加フォームはPOSTで送る。@csrf は不正な送信を防ぐ合言葉 --}}
            {{-- 送信先は、変更なら更新、追加なら保存のルートにする --}}
            {{-- 検証はサーバーだけ。プラン選択時に金額欄で止めないため --}}
            <form method="POST" action="{{ isset($userSubscription) ? route('subscriptions.update', $userSubscription) : route('subscriptions.store') }}" class="mt-6" novalidate>
                @csrf
                {{-- 変更のときは、PATCH として送る --}}
                @isset($userSubscription)
                    @method('PATCH')
                @else
                    {{-- 追加のときは、選んだサービスの ID を送る --}}
                    <input type="hidden" name="streaming_service_id" value="{{ $selectedService->id }}">
                @endisset

                {{-- 料金プランの部品。変更は今の料金を選択済みにする --}}
                <x-plan-picker :plans="$plans" :selected="$selectedPlan ?? null" :custom-price="$customPrice ?? null" />
                {{-- サービスのエラー（重複など）を出す --}}
                <x-input-error :messages="$errors->get('streaming_service_id')" class="mt-2" />

                <button type="submit" class="mt-6 block w-full min-h-11 px-3 py-2 rounded-md text-center text-sm bg-white text-gray-800 border border-gray-300">{{ isset($userSubscription) ? '変更する' : '追加する' }}</button>
            </form>
        @endif
    </section>
</x-app-layout>
