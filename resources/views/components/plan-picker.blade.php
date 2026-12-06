{{-- 料金プランの選択 --}}
@props(['plans', 'selected' => null, 'customPrice' => null])

@php
    // 入力し直しのときは、前回の選択と金額を優先する
    $current = old('plan', $selected);
    $customValue = old('custom_price', $customPrice);
    // 細工した送信で配列が戻っても、500 にせず空欄にする
    $customValue = is_array($customValue) ? null : $customValue;
@endphp

<fieldset>
    <legend class="text-sm text-gray-700">料金プラン</legend>

    <div class="mt-1 space-y-2">
        @foreach ($plans as $key => $plan)
            <label class="flex items-center gap-3 min-h-11 px-3 py-2 border border-gray-300 rounded-md">
                {{-- 前回の選択か今の料金のプランを、選択済みにする --}}
                <input type="radio" name="plan" value="{{ $key }}" @checked($current === $key) class="rounded-full border-gray-300 text-primary-dark focus:ring-primary">
                <span>
                    <span class="block text-sm text-gray-800">{{ $plan['name'] }} {{ number_format($plan['price']) }}円/月</span>
                    {{-- 備考があるプランだけ、下に添える --}}
                    @isset($plan['note'])
                        <span class="block text-sm text-gray-600">{{ $plan['note'] }}</span>
                    @endisset
                </span>
            </label>
        @endforeach

        <label class="flex items-center gap-3 min-h-11 px-3 py-2 border border-gray-300 rounded-md">
            {{-- 「その他」が前回の選択か今の状態なら、選択済みにする --}}
            <input type="radio" name="plan" value="other" @checked($current === 'other') class="rounded-full border-gray-300 text-primary-dark focus:ring-primary">
            <span class="text-sm text-gray-800">その他（金額を入力）</span>
        </label>
    </div>

    <div class="mt-2">
        {{-- ラベルと入力欄の部品を読み込む。金額欄は常に出す --}}
        <x-input-label for="custom_price" value="その他の月額料金（円）" />
        <x-text-input id="custom_price" name="custom_price" type="number" min="1" inputmode="numeric" :value="$customValue" class="block mt-1 w-full min-h-11 text-base" />
        {{-- priceのエラーは、金額欄の下に出す --}}
        <x-input-error :messages="$errors->get('price')" class="mt-2" />
    </div>
</fieldset>
