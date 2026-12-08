<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $name = trim((string) config('shop.admin_name'));
        $email = trim((string) config('shop.admin_email'));
        $password = (string) config('shop.admin_password');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            throw new RuntimeException(
                'Set ADMIN_NAME, a valid ADMIN_EMAIL, and an ADMIN_PASSWORD of at least 12 characters before seeding.'
            );
        }

        Admin::updateOrCreate(
            ['admin_email' => $email],
            [
                'admin_name' => $name,
                'admin_password' => Hash::make($password),
            ]
        );
    }
}
