<?php

namespace App\Http\Requests;

use App\Models\StreamingService;
use App\Support\SubscriptionPlans;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // 検証の前に、選んだプランから price を作る
    protected function prepareForValidation(): void
    {
        // 配列や桁あふれの数字で DB を探さないよう、整数だけ通す
        $id = filter_var($this->input('streaming_service_id'), FILTER_VALIDATE_INT);
        $service = $id === false ? null : StreamingService::find($id);

        // 画面の price は使わず、プランか「その他」の金額で上書きする
        $this->merge([
            'price' => SubscriptionPlans::priceFor($service, $this->input('plan'), $this->input('custom_price')),
        ]);
    }

    public function rules(): array
    {
        return [
            // 実在するサービスで、自分がまだ契約していないものだけ通す
            'streaming_service_id' => [
                'bail',
                'required',
                'integer',
                'exists:streaming_services,id',
                Rule::unique('user_subscriptions', 'streaming_service_id')->where('user_id', $this->user()->id),
            ],
            // 1円以上の整数。DB の INTEGER に収まる上限も設ける
            'price' => ['bail', 'required', 'integer', 'min:1', 'max:2147483647'],
        ];
    }

    public function messages(): array
    {
        return [
            'streaming_service_id.required' => ':attributeを選択してください',
            'streaming_service_id.integer' => ':attributeを選択してください',
            'streaming_service_id.exists' => '選択した:attributeは追加できません',
            'streaming_service_id.unique' => 'この:attributeはすでに登録されています',
            'price.required' => '料金プランを選ぶか、「その他」を選択し月額料金を入力してください',
            'price.integer' => ':attributeは整数で入力してください',
            'price.min' => ':attributeは1円以上で入力してください',
            'price.max' => ':attributeは2147483647円以下で入力してください',
        ];
    }
}
