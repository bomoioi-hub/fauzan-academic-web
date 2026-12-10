<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Notifications\ResetPasswordNotification as ResetPassword;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_register_requires_privacy_consent(): void
    {
        $this->post('/register', ['name' => 'Budi', 'email' => 'budi@test.id', 'password' => 'Rahasia#123', 'password_confirmation' => 'Rahasia#123'])
            ->assertSessionHasErrors('privacy');
        $this->assertDatabaseMissing('users', ['email' => 'budi@test.id']);
    }

    public function test_public_registration_always_creates_member_even_if_role_is_injected(): void
    {
        Notification::fake();
        $adminRole = Role::idFor(Role::SUPER_ADMIN);
        $this->post('/register', ['name' => 'Budi', 'email' => 'budi@test.id', 'password' => 'Rahasia#123', 'password_confirmation' => 'Rahasia#123', 'privacy' => '1', 'role_id' => $adminRole])
            ->assertRedirect(route('verification.notice'));
        $user = User::where('email', 'budi@test.id')->first();
        $this->assertSame(Role::MEMBER, $user->role->code);
        $this->assertNull($user->email_verified_at);
        $this->assertNotSame('Rahasia#123', $user->password); // tersimpan sebagai hash
        $this->assertTrue(password_verify('Rahasia#123', $user->password));
    }

    public function test_weak_password_is_rejected(): void
    {
        $this->post('/register', ['name' => 'Budi', 'email' => 'budi@test.id', 'password' => 'abc', 'password_confirmation' => 'abc', 'privacy' => '1'])
            ->assertSessionHasErrors('password');
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->post('/register', ['name' => 'Bot', 'email' => 'bot@test.id', 'password' => 'Rahasia#123', 'password_confirmation' => 'Rahasia#123', 'privacy' => '1', 'website' => 'spam'])
            ->assertSessionHasErrors('website');
    }

    public function test_login_and_redirect_by_role(): void
    {
        $member = $this->member(['email' => 'a@test.id']);
        $this->post('/login', ['email' => 'a@test.id', 'password' => 'Secret#123'])->assertRedirect(route('member.dashboard'));
        $this->assertAuthenticatedAs($member);
        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.login', 'user_id' => $member->id]);
    }

    public function test_brute_force_lockout_after_five_failures(): void
    {
        $this->member(['email' => 'a@test.id']);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'a@test.id', 'password' => 'salah'])->assertSessionHasErrors('email');
        }
        // Percobaan ke-6 dengan password benar pun ditolak selama penguncian (pesan kunci atau HTTP 429 dari rate limiter).
        $res = $this->post('/login', ['email' => 'a@test.id', 'password' => 'Secret#123']);
        $this->assertTrue($res->status() === 429 || session()->has('errors'));
        $this->assertGuest();
        $this->assertSame(5, \App\Models\AuditLog::where('action', 'auth.failed')->count());
    }

    public function test_blocked_user_cannot_login_and_is_kicked_out(): void
    {
        $m = $this->member(['email' => 'b@test.id', 'status' => 'blocked']);
        $this->post('/login', ['email' => 'b@test.id', 'password' => 'Secret#123'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->actingAs($m)->get('/member')->assertRedirect(route('login'));
    }

    public function test_password_reset_flow(): void
    {
        Notification::fake();
        $m = $this->member(['email' => 'c@test.id']);
        $this->post('/forgot-password', ['email' => 'c@test.id'])->assertSessionHas('success');
        $token = null;
        Notification::assertSentTo($m, ResetPassword::class, function ($n) use (&$token) { $token = $n->token; return true; });
        $this->post('/reset-password', ['token' => $token, 'email' => 'c@test.id', 'password' => 'Baru#12345', 'password_confirmation' => 'Baru#12345'])->assertRedirect(route('login'));
        $this->assertTrue(password_verify('Baru#12345', $m->fresh()->password));
    }

    public function test_change_password_requires_current_password(): void
    {
        $m = $this->member();
        $this->actingAs($m)->put('/member/password', ['current_password' => 'salah', 'password' => 'Baru#12345', 'password_confirmation' => 'Baru#12345'])->assertSessionHasErrors('current_password');
        $this->actingAs($m)->put('/member/password', ['current_password' => 'Secret#123', 'password' => 'Baru#12345', 'password_confirmation' => 'Baru#12345'])->assertSessionHas('success');
    }

    public function test_member_cannot_access_admin(): void
    {
        $this->actingAs($this->member())->get('/admin')->assertForbidden();
        $this->actingAs($this->member())->get('/admin/books')->assertForbidden();
        $this->app['auth']->forgetGuards();
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_csrf_is_enforced(): void
    {
        // Lingkungan uji Laravel melewati CSRF; pastikan middleware anti-CSRF tetap terdaftar di grup web.
        $web = implode(',', app(\Illuminate\Contracts\Http\Kernel::class)->getMiddlewareGroups()['web']);
        $this->assertMatchesRegularExpression('/PreventRequestForgery|ValidateCsrfToken/', $web);
    }
}
