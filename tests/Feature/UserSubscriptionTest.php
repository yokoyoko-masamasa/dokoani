<?php

namespace Tests\Feature;

use App\Models\StreamingService;
use App\Models\User;
use Database\Seeders\StreamingServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_saves_config_price_when_plan_is_selected(): void
    {
        // シーダーの6社すべてに、料金プランがあることを確かめる
        $this->seed(StreamingServiceSeeder::class);
        $services = StreamingService::all();
        $this->assertCount(6, $services);
        foreach ($services as $service) {
            $this->assertNotEmpty(config("subscription_plans.services.{$service->tmdb_provider_id}.plans"));
        }

        // 送る前は契約が0件
        $user = User::factory()->create();
        $this->assertSame(0, $user->subscriptions()->count());

        // 余計な price・custom_price を一緒に送る
        $netflix = $services->firstWhere('tmdb_provider_id', 8);
        $response = $this->actingAs($user)->post(route('subscriptions.store'), [
            'streaming_service_id' => $netflix->id,
            'plan' => 'standard',
            'price' => 1,
            'custom_price' => 1,
        ]);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('mypage.settings'));

        // 保存されるのは、送った値ではなく config の金額
        $expected = config('subscription_plans.services.8.plans.standard.price');
        $price = $user->subscriptions()->sole()->price;
        $this->assertSame($expected, $price);
        $this->assertGreaterThanOrEqual(1, $price);
    }
}
