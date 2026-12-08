<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_redirects_guests_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_sign_in_and_sign_out_with_a_hashed_password(): void
    {
        Admin::create([
            'admin_name' => 'Quản trị cửa hàng',
            'admin_email' => 'admin@example.com',
            'admin_password' => Hash::make('A-long-test-password-2026'),
        ]);

        $this->post(route('admin.login.submit'), [
            'admin_email' => 'admin@example.com',
            'admin_password' => 'A-long-test-password-2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_invalid_admin_credentials_are_rejected(): void
    {
        Admin::create([
            'admin_name' => 'Quản trị cửa hàng',
            'admin_email' => 'admin@example.com',
            'admin_password' => Hash::make('A-long-test-password-2026'),
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.submit'), [
                'admin_email' => 'admin@example.com',
                'admin_password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('admin_email');
    }
}
