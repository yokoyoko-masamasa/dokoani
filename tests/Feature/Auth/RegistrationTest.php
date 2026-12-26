<?php

namespace Tests\Feature\Auth;

use App\Models\AnimeTitle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_registration_does_not_send_notifications(): void
    {
        // 実際には送らず、送ろうとした通知だけを記録する
        Notification::fake();

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        Notification::assertNothingSent();
    }

    public function test_registered_user_can_open_mypage_and_see_list_buttons(): void
    {
        $animeTitle = AnimeTitle::factory()->create();

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        // 登録した人をDBから読み直し、メール確認の日時が空だと確かめる
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $this->assertNull($user->email_verified_at);

        $this->actingAs($user)->get(route('mypage.want'))->assertOk();

        // 「見たい」は説明文にも出るため、ボタンが送る値で確かめる
        $response = $this->actingAs($user)->get(route('anime.show', $animeTitle));
        $response->assertOk();
        $response->assertSee('value="want"', false);
        $response->assertSee('value="watched"', false);
    }
}
