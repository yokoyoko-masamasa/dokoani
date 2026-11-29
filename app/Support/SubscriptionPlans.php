<?php

namespace App\Support;

use App\Models\StreamingService;

/**
 * 料金プラン（config/subscription_plans.php）の読み出しと変換。
 */
class SubscriptionPlans
{
    // そのサービスのプラン一覧を返す。無ければ空の配列
    public static function plansFor(StreamingService $service): array
    {
        return config("subscription_plans.services.{$service->tmdb_provider_id}.plans", []);
    }

    // 選んだプランから、検証にかける月額料金を作る
    public static function priceFor(?StreamingService $service, mixed $plan, mixed $customPrice): mixed
    {
        // 「その他」は入力値をそのまま返し、Request の検証に任せる
        if ($plan === 'other') {
            return $customPrice;
        }

        // サービスが無い・プランが文字でないときは、料金なし
        if ($service === null || ! is_string($plan)) {
            return null;
        }

        // そのサービスに無いプランも、料金なしにする
        return self::plansFor($service)[$plan]['price'] ?? null;
    }

    // 金額が一致する最初のプランを返す。無ければ「その他」
    public static function planFor(StreamingService $service, int $price): string
    {
        foreach (self::plansFor($service) as $key => $plan) {
            // 金額が同じプランを、選択済みにする
            if ($plan['price'] === $price) {
                return $key;
            }
        }

        return 'other';
    }
}
