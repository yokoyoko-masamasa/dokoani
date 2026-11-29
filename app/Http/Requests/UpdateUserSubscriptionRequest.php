<?php

namespace App\Http\Requests;

use App\Support\SubscriptionPlans;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // 自分の契約かどうかはルートの can で確認済みなので許可する
        return true;
    }

    // 検証の前に、選んだプランから price を作る
    protected function prepareForValidation(): void
    {
        // 料金表は、URL の契約が指すサービスのものを使う
        $service = $this->route('userSubscription')->streamingService;

        // 画面の price は使わず、プランか「その他」の金額で上書きする
        $this->merge([
            'price' => SubscriptionPlans::priceFor($service, $this->input('plan'), $this->input('custom_price')),
        ]);
    }

    public function rules(): array
    {
        return [
            // 1円以上の整数。DB の INTEGER に収まる上限も設ける
            'price' => ['bail', 'required', 'integer', 'min:1', 'max:2147483647'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.required' => '料金プランを選ぶか、「その他」を選択し月額料金を入力してください',
            'price.integer' => ':attributeは整数で入力してください',
            'price.min' => ':attributeは1円以上で入力してください',
            'price.max' => ':attributeは2147483647円以下で入力してください',
        ];
    }
}
