<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_rejects_when_email_and_password_are_empty(): void
    {
        $response = $this->from(route('backend.login'))->post(route('backend.login'), []);

        $response->assertRedirect(route('backend.login'));
        $response->assertSessionHasErrors([
            'email' => 'Bidang isian email wajib diisi',
            'password' => 'Bidang isian password wajib diisi',
        ]);
        $this->assertGuest();
    }

    public function test_login_rejects_when_email_format_is_invalid_and_password_empty(): void
    {
        $response = $this->from(route('backend.login'))->post(route('backend.login'), [
            'email' => 'admin',
            'password' => '',
        ]);

        $response->assertRedirect(route('backend.login'));
        $response->assertSessionHasErrors([
            'email' => 'Isian email harus berupa alamat surel yang valid',
            'password' => 'Bidang isian password wajib diisi',
        ]);
        $this->assertGuest();
    }

    public function test_login_rejects_when_email_and_password_are_both_wrong(): void
    {
        $this->createUser();

        $response = $this->from(route('backend.login'))->post(route('backend.login'), [
            'email' => 'user@gmail.com',
            'password' => 'S@n41',
        ]);

        $response->assertRedirect(route('backend.login'));
        $response->assertSessionHas('error', 'Login Gagal');
        $this->assertGuest();
    }

    public function test_login_rejects_when_only_password_is_wrong(): void
    {
        $this->createUser([
            'email' => 'admin@gmail.com',
            'password' => bcrypt('P@55word'),
        ]);

        $response = $this->from(route('backend.login'))->post(route('backend.login'), [
            'email' => 'admin@gmail.com',
            'password' => 'S@n41',
        ]);

        $response->assertRedirect(route('backend.login'));
        $response->assertSessionHas('error', 'Login Gagal');
        $this->assertGuest();
    }

    public function test_login_rejects_when_user_status_is_not_active(): void
    {
        $this->createUser([
            'email' => 'sopian4ji@gmail.com',
            'status' => 0,
            'password' => bcrypt('P@55word'),
        ]);

        $response = $this->from(route('backend.login'))->post(route('backend.login'), [
            'email' => 'sopian4ji@gmail.com',
            'password' => 'P@55word',
        ]);

        $response->assertRedirect(route('backend.login'));
        $response->assertSessionHas('error', 'Status User tidak aktif');
        $this->assertGuest();
    }

    public function test_login_succeeds_when_credentials_valid_and_status_active(): void
    {
        $user = $this->createUser([
            'email' => 'admin@gmail.com',
            'status' => 1,
            'password' => bcrypt('P@55word'),
        ]);

        $response = $this->post(route('backend.login'), [
            'email' => 'admin@gmail.com',
            'password' => 'P@55word',
        ]);

        $response->assertRedirect(route('backend.beranda'));
        $this->assertAuthenticatedAs($user);
    }

    private function createUser(array $overrides = []): User
    {
        return User::create(array_merge([
            'nama' => 'Test User',
            'email' => 'test@example.com',
            'role' => '0',
            'status' => 1,
            'hp' => '0812345678901',
            'password' => bcrypt('P@55word'),
            'foto' => null,
        ], $overrides));
    }
}
